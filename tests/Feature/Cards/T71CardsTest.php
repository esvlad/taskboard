<?php

use App\Enums\CardType;
use App\Enums\UserRole;
use App\Models\Board;
use App\Models\Card;
use App\Models\CardStatusHistory;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function cardBoardFixture(array $settings = ['employees_can_manage_cards' => true]): array
{
    $board = Board::factory()->create(['settings' => $settings]);
    $initial = $board->statuses()->where('is_initial', true)->firstOrFail();
    $final = $board->statuses()->where('is_final', true)->firstOrFail();

    return [$board, $initial, $final];
}

test('manager creates task and note cards visible on kanban with different types', function () {
    [$board, $initial] = cardBoardFixture();
    $manager = User::factory()->create(['role' => UserRole::Manager]);

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Task->value,
            'title' => 'Задача 1',
            'description' => 'Описание задачи',
            'status_id' => $initial->id,
        ])
        ->assertRedirect();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Note->value,
            'title' => 'Заметка 1',
            'description' => 'Описание заметки',
            'status_id' => $initial->id,
        ])
        ->assertRedirect();

    $task = Card::query()->where('title', 'Задача 1')->first();
    $note = Card::query()->where('title', 'Заметка 1')->first();

    expect($task)->not->toBeNull();
    expect($note)->not->toBeNull();
    expect($task->type)->toBe(CardType::Task);
    expect($note->type)->toBe(CardType::Note);
    expect($task->status_id)->toBe($initial->id);
    expect($note->status_id)->toBe($initial->id);

    $history = CardStatusHistory::query()->where('card_id', $task->id)->first();
    expect($history)->not->toBeNull();
    expect($history->from_status_id)->toBeNull();
    expect($history->to_status_id)->toBe($initial->id);

    $this->actingAs($manager)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('can_manage', true)
            ->has('statuses.0.cards', 2)
            ->where('statuses.0.cards.0.type', CardType::Task->value)
            ->where('statuses.0.cards.1.type', CardType::Note->value)
        );

    $this->actingAs(User::factory()->create(['role' => UserRole::Employee]))
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('can_manage', true)
            ->has('statuses.0.cards', 2)
        );
});

test('moving card between statuses updates status position and writes history', function () {
    [$board, $initial, $final] = cardBoardFixture();
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $card = Card::factory()->for($board)->create([
        'status_id' => $initial->id,
        'position' => 0,
        'title' => 'Перемещаемая',
        'created_by' => $manager->id,
    ]);

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/move", [
            'status_id' => $final->id,
            'position' => 0,
        ])
        ->assertRedirect();

    $card->refresh();

    expect($card->status_id)->toBe($final->id);
    expect($card->position)->toBe(0);

    $history = CardStatusHistory::query()->where('card_id', $card->id)->latest('id')->first();

    expect($history)->not->toBeNull();
    expect($history->from_status_id)->toBe($initial->id);
    expect($history->to_status_id)->toBe($final->id);
    expect($history->user_id)->toBe($manager->id);
});

test('sorting within column saves card order', function () {
    [$board, $initial] = cardBoardFixture();
    $manager = User::factory()->create(['role' => UserRole::Manager]);

    $first = Card::factory()->for($board)->create(['status_id' => $initial->id, 'position' => 0, 'created_by' => $manager->id]);
    $second = Card::factory()->for($board)->create(['status_id' => $initial->id, 'position' => 1, 'created_by' => $manager->id]);
    $third = Card::factory()->for($board)->create(['status_id' => $initial->id, 'position' => 2, 'created_by' => $manager->id]);

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/reorder", [
            'status_id' => $initial->id,
            'order' => [$third->id, $first->id, $second->id],
        ])
        ->assertRedirect();

    expect($third->fresh()->position)->toBe(0);
    expect($first->fresh()->position)->toBe(1);
    expect($second->fresh()->position)->toBe(2);

    $this->actingAs($manager)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('statuses.0.cards.0.id', $third->id)
            ->where('statuses.0.cards.1.id', $first->id)
            ->where('statuses.0.cards.2.id', $second->id)
        );
});

test('observer sees board but cannot create edit delete or move cards', function () {
    [$board, $initial, $final] = cardBoardFixture();
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $observer = User::factory()->create(['role' => UserRole::Observer]);
    $card = Card::factory()->for($board)->create(['status_id' => $initial->id, 'created_by' => $manager->id]);

    $this->actingAs($observer)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('can_manage', false)
            ->has('statuses.0.cards', 1)
        );

    $this->actingAs($observer)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Task->value,
            'title' => 'Нельзя',
            'status_id' => $initial->id,
        ])
        ->assertForbidden();

    $this->actingAs($observer)
        ->put("/boards/{$board->id}/cards/{$card->id}", [
            'type' => CardType::Task->value,
            'title' => 'Нельзя',
        ])
        ->assertForbidden();

    $this->actingAs($observer)
        ->delete("/boards/{$board->id}/cards/{$card->id}")
        ->assertForbidden();

    $this->actingAs($observer)
        ->post("/boards/{$board->id}/cards/{$card->id}/move", [
            'status_id' => $final->id,
            'position' => 0,
        ])
        ->assertForbidden();

    expect(Card::query()->where('title', 'Нельзя')->exists())->toBeFalse();
    expect($card->fresh()->status_id)->toBe($initial->id);
});

test('employee cannot manage cards when employees_can_manage_cards is false', function () {
    [$board, $initial, $final] = cardBoardFixture(['employees_can_manage_cards' => false]);
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $card = Card::factory()->for($board)->create(['status_id' => $initial->id, 'created_by' => $manager->id]);

    $this->actingAs($employee)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('can_manage', false)
        );

    $this->actingAs($employee)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Task->value,
            'title' => 'Нельзя',
            'status_id' => $initial->id,
        ])
        ->assertForbidden();

    $this->actingAs($employee)
        ->put("/boards/{$board->id}/cards/{$card->id}", [
            'type' => CardType::Task->value,
            'title' => 'Нельзя',
        ])
        ->assertForbidden();

    $this->actingAs($employee)
        ->delete("/boards/{$board->id}/cards/{$card->id}")
        ->assertForbidden();

    $this->actingAs($employee)
        ->post("/boards/{$board->id}/cards/{$card->id}/move", [
            'status_id' => $final->id,
            'position' => 0,
        ])
        ->assertForbidden();

    $this->actingAs($employee)
        ->post("/boards/{$board->id}/cards/reorder", [
            'status_id' => $initial->id,
            'order' => [$card->id],
        ])
        ->assertForbidden();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Task->value,
            'title' => 'Менеджер может',
            'status_id' => $initial->id,
        ])
        ->assertRedirect();

    expect(Card::query()->where('title', 'Менеджер может')->exists())->toBeTrue();
});

test('employee can manage cards when employees_can_manage_cards is true', function () {
    [$board, $initial] = cardBoardFixture(['employees_can_manage_cards' => true]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);

    $this->actingAs($employee)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Note->value,
            'title' => 'Заметка сотрудника',
            'description' => '',
            'status_id' => $initial->id,
        ])
        ->assertRedirect();

    $card = Card::query()->where('title', 'Заметка сотрудника')->first();

    expect($card)->not->toBeNull();

    $this->actingAs($employee)
        ->put("/boards/{$board->id}/cards/{$card->id}", [
            'type' => CardType::Task->value,
            'title' => 'Изменённая задача',
            'description' => 'Новое описание',
        ])
        ->assertRedirect();

    expect($card->fresh()->title)->toBe('Изменённая задача');
    expect($card->fresh()->type)->toBe(CardType::Task);

    $this->actingAs($employee)
        ->delete("/boards/{$board->id}/cards/{$card->id}")
        ->assertRedirect();

    expect(Card::query()->find($card->id))->toBeNull();
});

test('card creation validates type and status belonging to board', function () {
    [$board] = cardBoardFixture();
    $otherBoard = Board::factory()->create();
    $foreignStatus = $otherBoard->statuses()->where('is_initial', true)->firstOrFail();
    $manager = User::factory()->create(['role' => UserRole::Manager]);

    $this->actingAs($manager)
        ->from("/boards/{$board->id}/cards")
        ->post("/boards/{$board->id}/cards", [
            'type' => 'unknown',
            'title' => 'Неверный тип',
        ])
        ->assertRedirect("/boards/{$board->id}/cards")
        ->assertSessionHasErrors('type');

    $this->actingAs($manager)
        ->from("/boards/{$board->id}/cards")
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Task->value,
            'title' => 'Чужой статус',
            'status_id' => $foreignStatus->id,
        ])
        ->assertRedirect("/boards/{$board->id}/cards")
        ->assertSessionHasErrors('status_id');

    expect(Card::query()->count())->toBe(0);
});
