<?php

namespace App\Http\Controllers\Boards\Cards;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Boards\Cards\MoveCardRequest;
use App\Http\Requests\Boards\Cards\ReorderCardsRequest;
use App\Http\Requests\Boards\Cards\StoreCardRequest;
use App\Http\Requests\Boards\Cards\UpdateCardRequest;
use App\Models\Board;
use App\Models\Card;
use App\Models\CardStatusHistory;
use App\Models\Checklist;
use App\Models\ChecklistItem;
use App\Models\Comment;
use App\Models\File;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CardController extends Controller
{
    public function index(Request $request, Board $board): Response
    {
        Gate::authorize('viewAny', Card::class);

        $actor = $request->user();

        $statuses = Status::query()
            ->where('board_id', $board->id)
            ->visibleTo($actor)
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        $statusIds = $statuses->pluck('id')->all();

        $cardsByStatus = Card::query()
            ->with([
                'checklists.items',
                'assignee',
                'statusHistory.fromStatus',
                'statusHistory.toStatus',
                'statusHistory.user',
            ])
            ->where('board_id', $board->id)
            ->whereIn('status_id', $statusIds === [] ? [0] : $statusIds)
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->groupBy('status_id');

        $statusPayload = $statuses->map(fn (Status $status): array => [
            'id' => $status->id,
            'name' => $status->name,
            'color' => $status->color,
            'position' => $status->position,
            'is_initial' => $status->is_initial,
            'is_final' => $status->is_final,
            'cards' => collect($cardsByStatus->get($status->id, []))
                ->map(fn (Card $card): array => [
                    'id' => $card->id,
                    'type' => $card->type->value,
                    'title' => $card->title,
                    'description' => $card->description,
                    'status_id' => $card->status_id,
                    'position' => $card->position,
                    'assignee_id' => $card->assignee_id,
                    'assignee_name' => $card->assignee
                        ? trim($card->assignee->last_name.' '.$card->assignee->first_name.' '.$card->assignee->patronymic)
                        : '',
                    'due_date' => $card->due_date?->toISOString(),
                    'started_at' => $card->started_at?->toISOString(),
                    'closed_at' => $card->closed_at?->toISOString(),
                    'spent_seconds' => $card->spent_seconds,
                    'status_history' => $card->statusHistory
                        ->sortBy('id')
                        ->map(fn (CardStatusHistory $history): array => [
                            'id' => $history->id,
                            'from_status_id' => $history->from_status_id,
                            'from_status_name' => $history->fromStatus?->name,
                            'to_status_id' => $history->to_status_id,
                            'to_status_name' => $history->toStatus?->name,
                            'user_id' => $history->user_id,
                            'user_name' => $history->user
                                ? trim($history->user->last_name.' '.$history->user->first_name.' '.$history->user->patronymic)
                                : '',
                            'changed_at' => $history->changed_at?->toISOString(),
                        ])
                        ->values()
                        ->all(),
                    'checklists' => $card->checklists
                        ->sortBy('id')
                        ->map(fn (Checklist $checklist): array => [
                            'id' => $checklist->id,
                            'name' => $checklist->name,
                            'created_at' => $checklist->created_at?->toISOString(),
                            'closed_at' => $checklist->closed_at?->toISOString(),
                            'progress' => $checklist->items->count() > 0
                                ? (int) round($checklist->items->where('is_done', true)->count() / $checklist->items->count() * 100)
                                : 0,
                            'items' => $checklist->items
                                ->sortBy('id')
                                ->map(fn (ChecklistItem $item): array => [
                                    'id' => $item->id,
                                    'text' => $item->text,
                                    'is_done' => $item->is_done,
                                    'created_at' => $item->created_at?->toISOString(),
                                    'completed_at' => $item->completed_at?->toISOString(),
                                ])
                                ->values()
                                ->all(),
                        ])
                        ->values()
                        ->all(),
                    'comments' => $this->mapCardComments($card->id),
                    'files' => $actor->role === UserRole::Observer ? [] : $this->mapCardFiles($card->id),
                    'can_comment' => Gate::forUser($actor)->allows('update', $card),
                    'can_attach' => Gate::forUser($actor)->allows('update', $card),
                    'can_view_files' => $actor->role !== UserRole::Observer,
                ])
                ->all(),
        ])->all();

        $canAssign = in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true);

        $assignees = $canAssign
            ? User::query()
                ->orderBy('id')
                ->get()
                ->map(fn (User $user): array => [
                    'id' => $user->id,
                    'login' => $user->login,
                    'full_name' => trim($user->last_name.' '.$user->first_name.' '.$user->patronymic),
                    'role_label' => __('common.role_'.$user->role->value),
                ])
                ->all()
            : [];

        return Inertia::render('Boards/Board', [
            'board' => [
                'id' => $board->id,
                'name' => $board->name,
                'project_id' => $board->project_id,
                'settings' => [
                    'employees_can_manage_cards' => (bool) ($board->settings['employees_can_manage_cards'] ?? true),
                ],
            ],
            'statuses' => $statusPayload,
            'assignees' => $assignees,
            'can_assign' => $canAssign,
            'can_manage' => Gate::forUser($actor)->allows('manage', [Card::class, $board]),
        ]);
    }

    public function store(StoreCardRequest $request, Board $board): RedirectResponse
    {
        Gate::authorize('manage', [Card::class, $board]);

        $validated = $request->validated();
        $status = $this->resolveStatus($board, $validated['status_id'] ?? null);

        $position = $validated['position']
            ?? ((int) Card::query()->where('status_id', $status->id)->max('position') + 1);

        Card::query()->create([
            'board_id' => $board->id,
            'status_id' => $status->id,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? '',
            'assignee_id' => null,
            'spent_seconds' => 0,
            'created_by' => $request->user()->id,
            'position' => $position,
        ]);

        $card = Card::query()->where('board_id', $board->id)->latest('id')->firstOrFail();

        CardStatusHistory::query()->create([
            'card_id' => $card->id,
            'from_status_id' => null,
            'to_status_id' => $status->id,
            'user_id' => $request->user()->id,
            'changed_at' => now(),
        ]);

        return back()->with('success', __('cards.created'));
    }

    public function update(UpdateCardRequest $request, Board $board, Card $card): RedirectResponse
    {
        $this->ensureCardBelongsToBoard($card, $board);

        Gate::authorize('update', $card);

        $validated = $request->validated();

        $card->forceFill([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? '',
        ])->save();

        return back()->with('success', __('cards.updated'));
    }

    public function destroy(Request $request, Board $board, Card $card): RedirectResponse
    {
        $this->ensureCardBelongsToBoard($card, $board);

        Gate::authorize('delete', $card);

        $card->delete();

        return back()->with('success', __('cards.deleted'));
    }

    public function move(MoveCardRequest $request, Board $board, Card $card): RedirectResponse
    {
        $this->ensureCardBelongsToBoard($card, $board);

        Gate::authorize('update', $card);

        $validated = $request->validated();
        $targetStatus = $this->resolveStatus($board, $validated['status_id']);
        $oldStatusId = $card->status_id;

        $position = $validated['position']
            ?? ((int) Card::query()
                ->where('status_id', $targetStatus->id)
                ->where('id', '!=', $card->id)
                ->max('position') + 1);

        DB::transaction(function () use ($card, $targetStatus, $oldStatusId, $position, $request): void {
            $card->forceFill([
                'status_id' => $targetStatus->id,
                'position' => $position,
            ])->save();

            if ($oldStatusId !== $targetStatus->id) {
                CardStatusHistory::query()->create([
                    'card_id' => $card->id,
                    'from_status_id' => $oldStatusId,
                    'to_status_id' => $targetStatus->id,
                    'user_id' => $request->user()->id,
                    'changed_at' => now(),
                ]);
            }
        });

        return back()->with('success', __('cards.moved'));
    }

    public function reorder(ReorderCardsRequest $request, Board $board): RedirectResponse
    {
        Gate::authorize('manage', [Card::class, $board]);

        $validated = $request->validated();
        $status = $this->resolveStatus($board, $validated['status_id']);

        $ids = array_map('intval', $validated['order']);
        $uniqueIds = array_values(array_unique($ids));

        $cards = Card::query()
            ->where('board_id', $board->id)
            ->where('status_id', $status->id)
            ->whereIn('id', $uniqueIds)
            ->get()
            ->keyBy('id');

        if ($cards->count() !== count($uniqueIds)) {
            throw ValidationException::withMessages([
                'order' => ['Карточка не относится к указанному статусу'],
            ]);
        }

        DB::transaction(function () use ($ids, $cards): void {
            foreach ($ids as $index => $id) {
                $cards[$id]->forceFill(['position' => $index])->save();
            }
        });

        return back()->with('success', __('cards.reordered'));
    }

    private function ensureCardBelongsToBoard(Card $card, Board $board): void
    {
        abort_unless($card->board_id === $board->id, 404);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function mapCardComments(int $cardId): array
    {
        return Comment::query()
            ->with(['user', 'histories'])
            ->where('commentable_type', Card::class)
            ->where('commentable_id', $cardId)
            ->orderBy('id')
            ->get()
            ->map(fn (Comment $comment): array => [
                'id' => $comment->id,
                'body' => $comment->body,
                'user_id' => $comment->user_id,
                'user_name' => $comment->user
                    ? trim($comment->user->last_name.' '.$comment->user->first_name.' '.$comment->user->patronymic)
                    : '',
                'reply_to_id' => $comment->reply_to_id,
                'is_edited' => $comment->is_edited,
                'created_at' => $comment->created_at?->toISOString(),
                'updated_at' => $comment->updated_at?->toISOString(),
                'histories' => $comment->histories
                    ->sortBy('id')
                    ->map(fn ($history): array => [
                        'id' => $history->id,
                        'old_body' => $history->old_body,
                        'new_body' => $history->new_body,
                        'changed_at' => $history->changed_at?->toISOString(),
                    ])
                    ->values()
                    ->all(),
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function mapCardFiles(int $cardId): array
    {
        return File::query()
            ->with('uploader')
            ->where('fileable_type', Card::class)
            ->where('fileable_id', $cardId)
            ->where('is_archived', false)
            ->orderBy('id')
            ->get()
            ->map(fn (File $file): array => [
                'id' => $file->id,
                'name' => $file->name,
                'original_name' => $file->original_name,
                'folder_id' => $file->folder_id,
                'created_at' => $file->created_at?->toISOString(),
                'uploaded_by_name' => $file->uploader
                    ? trim($file->uploader->last_name.' '.$file->uploader->first_name.' '.$file->uploader->patronymic)
                    : '',
            ])
            ->all();
    }

    private function resolveStatus(Board $board, mixed $statusId): Status
    {
        if ($statusId !== null) {
            $status = Status::query()
                ->where('board_id', $board->id)
                ->where('id', (int) $statusId)
                ->first();

            if ($status === null) {
                throw ValidationException::withMessages([
                    'status_id' => ['Статус не относится к данной доске'],
                ]);
            }

            return $status;
        }

        $status = Status::query()
            ->where('board_id', $board->id)
            ->where('is_initial', true)
            ->first();

        if ($status === null) {
            throw ValidationException::withMessages([
                'status_id' => ['У доски нет начального статуса'],
            ]);
        }

        return $status;
    }
}
