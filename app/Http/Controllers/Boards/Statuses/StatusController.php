<?php

namespace App\Http\Controllers\Boards\Statuses;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Boards\Statuses\DeleteStatusRequest;
use App\Http\Requests\Boards\Statuses\ReorderStatusesRequest;
use App\Http\Requests\Boards\Statuses\StoreStatusRequest;
use App\Http\Requests\Boards\Statuses\UpdateStatusRequest;
use App\Models\Board;
use App\Models\Card;
use App\Models\CardStatusHistory;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class StatusController extends Controller
{
    public function index(Request $request, Board $board): Response
    {
        Gate::authorize('viewAny', Status::class);

        $actor = $request->user();

        $statuses = $this->boardStatusesQuery($board)
            ->visibleTo($actor)
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn (Status $status): array => $this->serialize($status, $actor))
            ->all();

        $roles = collect(UserRole::cases())
            ->map(fn (UserRole $role): array => [
                'value' => $role->value,
                'label' => __('common.role_'.$role->value),
            ])
            ->all();

        return Inertia::render('Boards/Statuses/Index', [
            'board' => [
                'id' => $board->id,
                'name' => $board->name,
                'project_id' => $board->project_id,
            ],
            'statuses' => $statuses,
            'roles' => $roles,
            'can_manage' => $actor->can('create', Status::class),
        ]);
    }

    public function store(StoreStatusRequest $request, Board $board): RedirectResponse
    {
        Gate::authorize('create', Status::class);

        $validated = $request->validated();

        $position = $validated['position'] ?? ((int) Status::query()->where('board_id', $board->id)->max('position') + 1);

        Status::query()->create([
            'board_id' => $board->id,
            'name' => $validated['name'],
            'color' => $validated['color'],
            'position' => $position,
            'is_initial' => false,
            'is_final' => false,
            'hidden_for' => $validated['hidden_for'] ?? [],
        ]);

        return back()->with('success', __('statuses.created'));
    }

    public function update(UpdateStatusRequest $request, Board $board, Status $status): RedirectResponse
    {
        $this->ensureStatusBelongsToBoard($status, $board);

        Gate::authorize('update', $status);

        $validated = $request->validated();

        $data = [
            'name' => $validated['name'],
            'color' => $validated['color'],
        ];

        if (array_key_exists('hidden_for', $validated)) {
            $data['hidden_for'] = $validated['hidden_for'] ?? [];
        }

        if (array_key_exists('position', $validated) && $validated['position'] !== null) {
            $data['position'] = $validated['position'];
        }

        $status->forceFill($data)->save();

        return back()->with('success', __('statuses.updated'));
    }

    public function reorder(ReorderStatusesRequest $request, Board $board): RedirectResponse
    {
        Gate::authorize('reorder', Status::class);

        $ids = array_map('intval', $request->validated('order'));
        $uniqueIds = array_values(array_unique($ids));

        $statuses = Status::query()
            ->where('board_id', $board->id)
            ->whereIn('id', $uniqueIds)
            ->get()
            ->keyBy('id');

        if ($statuses->count() !== count($uniqueIds)) {
            throw ValidationException::withMessages([
                'order' => ['Статус не относится к данной доске'],
            ]);
        }

        DB::transaction(function () use ($ids, $statuses): void {
            foreach ($ids as $index => $id) {
                $statuses[$id]->forceFill(['position' => $index])->save();
            }
        });

        return back()->with('success', __('statuses.reordered'));
    }

    public function destroy(DeleteStatusRequest $request, Board $board, Status $status): RedirectResponse
    {
        $this->ensureStatusBelongsToBoard($status, $board);

        Gate::authorize('delete', $status);

        if ($status->is_initial || $status->is_final) {
            throw ValidationException::withMessages([
                'status' => ['Начальный и завершающий статусы нельзя удалить'],
            ]);
        }

        $validated = $request->validated();
        $replacementId = $validated['replacement_status_id'] ?? $validated['status_id'] ?? null;
        $cardsCount = Card::query()->where('status_id', $status->id)->count();

        if ($cardsCount > 0) {
            if ($replacementId === null) {
                throw ValidationException::withMessages([
                    'replacement_status_id' => ['Укажите статус для переноса карточек'],
                ]);
            }

            $replacement = Status::query()
                ->where('board_id', $board->id)
                ->where('id', (int) $replacementId)
                ->first();

            if ($replacement === null || $replacement->id === $status->id) {
                throw ValidationException::withMessages([
                    'replacement_status_id' => ['Укажите корректный статус для переноса карточек'],
                ]);
            }

            DB::transaction(function () use ($status, $replacement, $request): void {
                $cards = Card::query()->where('status_id', $status->id)->get();

                foreach ($cards as $card) {
                    $card->forceFill(['status_id' => $replacement->id])->save();

                    CardStatusHistory::query()->create([
                        'card_id' => $card->id,
                        'from_status_id' => $status->id,
                        'to_status_id' => $replacement->id,
                        'user_id' => $request->user()->id,
                        'changed_at' => now(),
                    ]);
                }

                $status->delete();
            });

            return back()->with('success', __('statuses.deleted'));
        }

        $status->delete();

        return back()->with('success', __('statuses.deleted'));
    }

    private function ensureStatusBelongsToBoard(Status $status, Board $board): void
    {
        abort_unless($status->board_id === $board->id, 404);
    }

    /**
     * @return Builder<Status>
     */
    private function boardStatusesQuery(Board $board): Builder
    {
        return Status::query()->where('board_id', $board->id);
    }

    /**
     * @return array<string, mixed>
     */
    private function serialize(Status $status, User $actor): array
    {
        return [
            'id' => $status->id,
            'name' => $status->name,
            'color' => $status->color,
            'position' => $status->position,
            'is_initial' => $status->is_initial,
            'is_final' => $status->is_final,
            'hidden_for' => $status->hidden_for ?? [],
            'cards_count' => Card::query()->where('status_id', $status->id)->count(),
            'can_edit' => $actor->can('update', $status),
            'can_delete' => $actor->can('delete', $status),
        ];
    }
}
