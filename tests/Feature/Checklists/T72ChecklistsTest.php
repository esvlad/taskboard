<?php

use App\Enums\UserRole;
use App\Models\Board;
use App\Models\Card;
use App\Models\Checklist;
use App\Models\ChecklistItem;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function checklistFixture(array $settings = ['employees_can_manage_cards' => true]): array
{
    $board = Board::factory()->create(['settings' => $settings]);
    $initial = $board->statuses()->where('is_initial', true)->firstOrFail();
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $card = Card::factory()->for($board)->create([
        'status_id' => $initial->id,
        'created_by' => $manager->id,
        'position' => 0,
    ]);

    return [$board, $card, $manager];
}

test('creating checklist and items, marking item writes completed_at', function () {
    [$board, $card, $manager] = checklistFixture();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/checklists", ['name' => 'План работ'])
        ->assertRedirect();

    $checklist = Checklist::query()->where('card_id', $card->id)->first();

    expect($checklist)->not->toBeNull();
    expect($checklist->name)->toBe('План работ');
    expect($checklist->created_at)->not->toBeNull();
    expect($checklist->closed_at)->toBeNull();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items", [
            'text' => 'Первый пункт',
        ])
        ->assertRedirect();

    $item = ChecklistItem::query()->where('checklist_id', $checklist->id)->first();

    expect($item)->not->toBeNull();
    expect($item->text)->toBe('Первый пункт');
    expect($item->is_done)->toBeFalse();
    expect($item->created_at)->not->toBeNull();
    expect($item->completed_at)->toBeNull();

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items/{$item->id}", [
            'is_done' => true,
        ])
        ->assertRedirect();

    $item->refresh();

    expect($item->is_done)->toBeTrue();
    expect($item->completed_at)->not->toBeNull();
});

test('checklist closed_at is set when all items done and reset when one unchecked', function () {
    [$board, $card, $manager] = checklistFixture();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/checklists", ['name' => 'Список'])
        ->assertRedirect();

    $checklist = Checklist::query()->where('card_id', $card->id)->firstOrFail();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items", ['text' => 'A'])
        ->assertRedirect();
    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items", ['text' => 'B'])
        ->assertRedirect();

    $items = ChecklistItem::query()->where('checklist_id', $checklist->id)->orderBy('id')->get();
    $first = $items[0];
    $second = $items[1];

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items/{$first->id}", ['is_done' => true])
        ->assertRedirect();

    expect($checklist->fresh()->closed_at)->toBeNull();

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items/{$second->id}", ['is_done' => true])
        ->assertRedirect();

    expect($checklist->fresh()->closed_at)->not->toBeNull();

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items/{$second->id}", ['is_done' => false])
        ->assertRedirect();

    expect($checklist->fresh()->closed_at)->toBeNull();
    expect($second->fresh()->completed_at)->toBeNull();
});

test('progress reflects share of completed items', function () {
    [$board, $card, $manager] = checklistFixture();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/checklists", ['name' => 'Прогресс'])
        ->assertRedirect();

    $checklist = Checklist::query()->where('card_id', $card->id)->firstOrFail();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items", [
            'text' => 'Пункт 1',
            'is_done' => true,
        ])
        ->assertRedirect();
    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items", [
            'text' => 'Пункт 2',
            'is_done' => false,
        ])
        ->assertRedirect();

    $this->actingAs($manager)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('statuses.0.cards.0.checklists.0.progress', 50)
            ->has('statuses.0.cards.0.checklists.0.items', 2)
        );

    $second = ChecklistItem::query()->where('text', 'Пункт 2')->firstOrFail();

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items/{$second->id}", ['is_done' => true])
        ->assertRedirect();

    $this->actingAs($manager)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('statuses.0.cards.0.checklists.0.progress', 100)
            ->whereType('statuses.0.cards.0.checklists.0.closed_at', 'string')
        );

    foreach (['ChecklistSection', 'ChecklistCard', 'ChecklistProgress'] as $component) {
        expect(file_exists(resource_path("js/Components/{$component}.vue")))->toBeTrue();
    }
});

test('deleting items and checklists works and observer is forbidden', function () {
    [$board, $card, $manager] = checklistFixture();
    $observer = User::factory()->create(['role' => UserRole::Observer]);

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/checklists", ['name' => 'Удаление'])
        ->assertRedirect();

    $checklist = Checklist::query()->where('card_id', $card->id)->firstOrFail();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items", ['text' => 'Удалить меня'])
        ->assertRedirect();

    $item = ChecklistItem::query()->where('checklist_id', $checklist->id)->firstOrFail();

    $this->actingAs($observer)
        ->post("/boards/{$board->id}/cards/{$card->id}/checklists", ['name' => 'Нельзя'])
        ->assertForbidden();

    $this->actingAs($observer)
        ->put("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items/{$item->id}", ['is_done' => true])
        ->assertForbidden();

    $this->actingAs($observer)
        ->delete("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items/{$item->id}")
        ->assertForbidden();

    $this->actingAs($observer)
        ->delete("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}")
        ->assertForbidden();

    expect(Checklist::query()->find($checklist->id))->not->toBeNull();
    expect(ChecklistItem::query()->find($item->id))->not->toBeNull();

    $this->actingAs($manager)
        ->delete("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}/items/{$item->id}")
        ->assertRedirect();

    expect(ChecklistItem::query()->find($item->id))->toBeNull();

    $this->actingAs($manager)
        ->delete("/boards/{$board->id}/cards/{$card->id}/checklists/{$checklist->id}")
        ->assertRedirect();

    expect(Checklist::query()->find($checklist->id))->toBeNull();
    expect(ChecklistItem::query()->where('checklist_id', $checklist->id)->count())->toBe(0);
});

test('employee cannot change checklists when employees_can_manage_cards is false', function () {
    [$board, $card] = checklistFixture(['employees_can_manage_cards' => false]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);

    $this->actingAs($employee)
        ->post("/boards/{$board->id}/cards/{$card->id}/checklists", ['name' => 'Нельзя'])
        ->assertForbidden();

    expect(Checklist::query()->count())->toBe(0);
});
