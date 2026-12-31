<?php

use App\Enums\CardType;
use App\Enums\UserRole;
use App\Models\Board;
use App\Models\Card;
use App\Models\CardStatusHistory;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function taskFieldsFixture(): array
{
    $board = Board::factory()->create(['settings' => ['employees_can_manage_cards' => true]]);
    $initial = $board->statuses()->where('is_initial', true)->firstOrFail();
    $final = $board->statuses()->where('is_final', true)->firstOrFail();
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $card = Card::factory()->for($board)->create([
        'type' => CardType::Task,
        'status_id' => $initial->id,
        'created_by' => $manager->id,
        'position' => 0,
    ]);

    return [$board, $initial, $final, $manager, $card];
}

test('manager assigns assignee and due date; employee cannot assign assignee', function () {
    [$board, , , $manager, $card] = taskFieldsFixture();
    $assignee = User::factory()->create(['role' => UserRole::Employee]);
    $anotherAssignee = User::factory()->create(['role' => UserRole::Employee]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);

    $this->actingAs($manager)
        ->patch("/boards/{$board->id}/cards/{$card->id}/task", [
            'assignee_id' => $assignee->id,
            'due_date' => '2026-12-31',
        ])
        ->assertRedirect();

    $card->refresh();

    expect($card->assignee_id)->toBe($assignee->id);
    expect($card->due_date)->not->toBeNull();
    expect($card->due_date->toDateString())->toBe('2026-12-31');

    $this->actingAs($employee)
        ->patch("/boards/{$board->id}/cards/{$card->id}/task", [
            'assignee_id' => $anotherAssignee->id,
        ])
        ->assertForbidden();

    expect($card->fresh()->assignee_id)->toBe($assignee->id);

    $this->actingAs($employee)
        ->patch("/boards/{$board->id}/cards/{$card->id}/task", [
            'due_date' => '2027-01-15',
        ])
        ->assertRedirect();

    expect($card->fresh()->due_date->toDateString())->toBe('2027-01-15');
    expect($card->fresh()->assignee_id)->toBe($assignee->id);
});

test('replacing assignee does not change other task state', function () {
    [$board, , , $manager, $card] = taskFieldsFixture();
    $assignee = User::factory()->create(['role' => UserRole::Employee]);
    $newAssignee = User::factory()->create(['role' => UserRole::Manager]);
    $startedAt = now()->subMinutes(10);
    $closedAt = now()->subMinutes(5);

    $card->forceFill([
        'assignee_id' => $assignee->id,
        'started_at' => $startedAt,
        'closed_at' => $closedAt,
        'spent_seconds' => 123,
        'due_date' => now()->addDay(),
    ])->save();

    $this->actingAs($manager)
        ->patch("/boards/{$board->id}/cards/{$card->id}/task", [
            'assignee_id' => $newAssignee->id,
        ])
        ->assertRedirect();

    $card->refresh();

    expect($card->assignee_id)->toBe($newAssignee->id);
    expect($card->spent_seconds)->toBe(123);
    expect($card->closed_at)->not->toBeNull();
    expect($card->due_date)->not->toBeNull();
    expect($card->started_at->getTimestamp())->toBe($startedAt->getTimestamp());
});

test('start fills started_at and close fills closed_at and accumulates spent', function () {
    [$board, , , $manager, $card] = taskFieldsFixture();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/task/start")
        ->assertRedirect();

    $card->refresh();

    expect($card->started_at)->not->toBeNull();
    expect($card->closed_at)->toBeNull();

    $this->travel(90)->seconds();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/task/close")
        ->assertRedirect();

    $card->refresh();

    expect($card->closed_at)->not->toBeNull();
    expect($card->spent_seconds)->toBe(90);

    $this->travelBack();
});

test('spent time is summed correctly across several starts', function () {
    [$board, , , $manager, $card] = taskFieldsFixture();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/task/start")
        ->assertRedirect();

    $this->travel(60)->seconds();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/task/stop")
        ->assertRedirect();

    $card->refresh();

    expect($card->spent_seconds)->toBe(60);
    expect($card->started_at)->toBeNull();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/task/start")
        ->assertRedirect();

    $this->travel(30)->seconds();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/task/stop")
        ->assertRedirect();

    $card->refresh();

    expect($card->spent_seconds)->toBe(90);
    expect($card->started_at)->toBeNull();

    $this->travelBack();
});

test('timeline in card corresponds to card_status_history', function () {
    [$board, $initial, $final, $manager] = taskFieldsFixture();
    $card = Card::factory()->for($board)->create([
        'type' => CardType::Task,
        'status_id' => $initial->id,
        'created_by' => $manager->id,
        'position' => 0,
    ]);

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$card->id}/move", [
            'status_id' => $final->id,
            'position' => 0,
        ])
        ->assertRedirect();

    $historyRows = CardStatusHistory::query()
        ->where('card_id', $card->id)
        ->orderBy('id')
        ->get();

    expect($historyRows)->toHaveCount(1);

    $this->actingAs($manager)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->has('statuses.1.cards', 1)
            ->where('statuses.1.cards.0.id', $card->id)
            ->has('statuses.1.cards.0.status_history', 1)
            ->where('statuses.1.cards.0.status_history.0.id', $historyRows->first()->id)
            ->where('statuses.1.cards.0.status_history.0.from_status_id', $initial->id)
            ->where('statuses.1.cards.0.status_history.0.from_status_name', $initial->name)
            ->where('statuses.1.cards.0.status_history.0.to_status_id', $final->id)
            ->where('statuses.1.cards.0.status_history.0.to_status_name', $final->name)
            ->where('statuses.1.cards.0.status_history.0.user_id', $manager->id)
            ->whereType('statuses.1.cards.0.status_history.0.changed_at', 'string')
        );
});

test('task fields endpoints reject note cards', function () {
    [$board, $initial, , $manager] = taskFieldsFixture();
    $note = Card::factory()->for($board)->create([
        'type' => CardType::Note,
        'status_id' => $initial->id,
        'created_by' => $manager->id,
        'position' => 0,
    ]);

    $this->actingAs($manager)
        ->from('/')
        ->post("/boards/{$board->id}/cards/{$note->id}/task/start")
        ->assertRedirect('/')
        ->assertSessionHasErrors('type');

    expect($note->fresh()->started_at)->toBeNull();
});
