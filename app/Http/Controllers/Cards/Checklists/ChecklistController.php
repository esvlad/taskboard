<?php

namespace App\Http\Controllers\Cards\Checklists;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cards\Checklists\StoreChecklistItemRequest;
use App\Http\Requests\Cards\Checklists\StoreChecklistRequest;
use App\Http\Requests\Cards\Checklists\UpdateChecklistItemRequest;
use App\Http\Requests\Cards\Checklists\UpdateChecklistRequest;
use App\Models\Board;
use App\Models\Card;
use App\Models\Checklist;
use App\Models\ChecklistItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ChecklistController extends Controller
{
    public function store(StoreChecklistRequest $request, Board $board, Card $card): RedirectResponse
    {
        $this->ensureCardBelongsToBoard($card, $board);

        Gate::authorize('update', $card);

        Checklist::query()->create([
            'card_id' => $card->id,
            'name' => $request->validated('name'),
            'created_at' => now(),
            'closed_at' => null,
        ]);

        return back()->with('success', __('checklists.created'));
    }

    public function update(UpdateChecklistRequest $request, Board $board, Card $card, Checklist $checklist): RedirectResponse
    {
        $this->ensureCardBelongsToBoard($card, $board);
        $this->ensureChecklistBelongsToCard($checklist, $card);

        Gate::authorize('update', $card);

        $checklist->forceFill(['name' => $request->validated('name')])->save();

        return back()->with('success', __('checklists.updated'));
    }

    public function destroy(Board $board, Card $card, Checklist $checklist): RedirectResponse
    {
        $this->ensureCardBelongsToBoard($card, $board);
        $this->ensureChecklistBelongsToCard($checklist, $card);

        Gate::authorize('update', $card);

        ChecklistItem::query()->where('checklist_id', $checklist->id)->delete();
        $checklist->delete();

        return back()->with('success', __('checklists.deleted'));
    }

    public function storeItem(
        StoreChecklistItemRequest $request,
        Board $board,
        Card $card,
        Checklist $checklist,
    ): RedirectResponse {
        $this->ensureCardBelongsToBoard($card, $board);
        $this->ensureChecklistBelongsToCard($checklist, $card);

        Gate::authorize('update', $card);

        $validated = $request->validated();
        $isDone = (bool) ($validated['is_done'] ?? false);

        ChecklistItem::query()->create([
            'checklist_id' => $checklist->id,
            'text' => $validated['text'],
            'is_done' => $isDone,
            'created_at' => now(),
            'completed_at' => $isDone ? now() : null,
        ]);

        $this->recalculateChecklist($checklist);

        return back()->with('success', __('checklists.item_created'));
    }

    public function updateItem(
        UpdateChecklistItemRequest $request,
        Board $board,
        Card $card,
        Checklist $checklist,
        ChecklistItem $item,
    ): RedirectResponse {
        $this->ensureCardBelongsToBoard($card, $board);
        $this->ensureChecklistBelongsToCard($checklist, $card);
        $this->ensureItemBelongsToChecklist($item, $checklist);

        Gate::authorize('update', $card);

        $validated = $request->validated();
        $wasDone = $item->is_done;
        $isDone = array_key_exists('is_done', $validated) ? (bool) $validated['is_done'] : $wasDone;

        $data = [
            'is_done' => $isDone,
        ];

        if (array_key_exists('text', $validated)) {
            $data['text'] = $validated['text'];
        }

        if ($isDone) {
            if (! $wasDone || $item->completed_at === null) {
                $data['completed_at'] = now();
            }
        } else {
            $data['completed_at'] = null;
        }

        $item->forceFill($data)->save();

        $this->recalculateChecklist($checklist);

        return back()->with('success', __('checklists.item_updated'));
    }

    public function destroyItem(
        Board $board,
        Card $card,
        Checklist $checklist,
        ChecklistItem $item,
    ): RedirectResponse {
        $this->ensureCardBelongsToBoard($card, $board);
        $this->ensureChecklistBelongsToCard($checklist, $card);
        $this->ensureItemBelongsToChecklist($item, $checklist);

        Gate::authorize('update', $card);

        $item->delete();

        $this->recalculateChecklist($checklist);

        return back()->with('success', __('checklists.item_deleted'));
    }

    private function recalculateChecklist(Checklist $checklist): void
    {
        $items = ChecklistItem::query()->where('checklist_id', $checklist->id)->get();
        $total = $items->count();
        $done = $items->where('is_done', true)->count();

        if ($total > 0 && $done === $total) {
            if ($checklist->closed_at === null) {
                $checklist->forceFill(['closed_at' => now()])->save();
            }
        } elseif ($checklist->closed_at !== null) {
            $checklist->forceFill(['closed_at' => null])->save();
        }
    }

    private function ensureCardBelongsToBoard(Card $card, Board $board): void
    {
        abort_unless($card->board_id === $board->id, 404);
    }

    private function ensureChecklistBelongsToCard(Checklist $checklist, Card $card): void
    {
        abort_unless($checklist->card_id === $card->id, 404);
    }

    private function ensureItemBelongsToChecklist(ChecklistItem $item, Checklist $checklist): void
    {
        abort_unless($item->checklist_id === $checklist->id, 404);
    }
}
