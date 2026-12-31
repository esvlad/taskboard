<?php

namespace App\Http\Controllers\Cards;

use App\Enums\CardType;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cards\TaskUpdateRequest;
use App\Models\Board;
use App\Models\Card;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class TaskFieldsController extends Controller
{
    public function update(TaskUpdateRequest $request, Board $board, Card $card): RedirectResponse
    {
        $this->ensureCardBelongsToBoard($card, $board);
        $this->ensureTaskType($card);

        Gate::authorize('update', $card);

        $validated = $request->validated();

        if (array_key_exists('assignee_id', $validated)
            && ! in_array($request->user()->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true)) {
            abort(403, 'Назначать ответственного могут только руководители');
        }

        $data = [];

        if (array_key_exists('assignee_id', $validated)) {
            $data['assignee_id'] = $validated['assignee_id'];
        }

        if (array_key_exists('due_date', $validated)) {
            $data['due_date'] = $validated['due_date'] !== null
                ? Carbon::parse((string) $validated['due_date'])
                : null;
        }

        if ($data !== []) {
            $card->forceFill($data)->save();
        }

        return back()->with('success', __('tasks.updated'));
    }

    public function start(Request $request, Board $board, Card $card): RedirectResponse
    {
        $this->ensureCardBelongsToBoard($card, $board);
        $this->ensureTaskType($card);

        Gate::authorize('update', $card);

        if ($card->closed_at !== null) {
            throw ValidationException::withMessages([
                'status' => ['Задача уже закрыта'],
            ]);
        }

        if ($card->started_at === null) {
            $card->forceFill(['started_at' => now()])->save();
        }

        return back()->with('success', __('tasks.started'));
    }

    public function stop(Request $request, Board $board, Card $card): RedirectResponse
    {
        $this->ensureCardBelongsToBoard($card, $board);
        $this->ensureTaskType($card);

        Gate::authorize('update', $card);

        if ($card->started_at !== null && $card->closed_at === null) {
            $elapsed = $this->elapsedSeconds($card->started_at);

            $card->forceFill([
                'spent_seconds' => $card->spent_seconds + $elapsed,
                'started_at' => null,
            ])->save();
        }

        return back()->with('success', __('tasks.stopped'));
    }

    public function close(Request $request, Board $board, Card $card): RedirectResponse
    {
        $this->ensureCardBelongsToBoard($card, $board);
        $this->ensureTaskType($card);

        Gate::authorize('update', $card);

        if ($card->closed_at === null) {
            $data = ['closed_at' => now()];

            if ($card->started_at !== null) {
                $data['spent_seconds'] = $card->spent_seconds + $this->elapsedSeconds($card->started_at);
            }

            $card->forceFill($data)->save();
        }

        return back()->with('success', __('tasks.closed'));
    }

    private function elapsedSeconds(CarbonInterface $startedAt): int
    {
        return max(0, now()->getTimestamp() - $startedAt->getTimestamp());
    }

    private function ensureCardBelongsToBoard(Card $card, Board $board): void
    {
        abort_unless($card->board_id === $board->id, 404);
    }

    private function ensureTaskType(Card $card): void
    {
        if ($card->type !== CardType::Task) {
            throw ValidationException::withMessages([
                'type' => ['Поля задачи доступны только для карточек-задач'],
            ]);
        }
    }
}
