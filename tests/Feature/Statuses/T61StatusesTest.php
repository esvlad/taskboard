<?php

use App\Enums\UserRole;
use App\Models\Board;
use App\Models\Card;
use App\Models\CardStatusHistory;
use App\Models\Status;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function statusBoardFixture(): array
{
    $board = Board::factory()->create();
    $initial = $board->statuses()->where('is_initial', true)->firstOrFail();
    $final = $board->statuses()->where('is_final', true)->firstOrFail();

    return [$board, $initial, $final];
}

test('manager can create update and delete statuses while employee gets 403', function () {
    [$board] = statusBoardFixture();
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/statuses", [
            'name' => 'В работе',
            'color' => '#2563eb',
        ])
        ->assertRedirect();

    $status = Status::query()->where('board_id', $board->id)->where('name', 'В работе')->first();

    expect($status)->not->toBeNull();
    expect($status->color)->toBe('#2563eb');
    expect($status->is_initial)->toBeFalse();
    expect($status->is_final)->toBeFalse();
    expect($status->position)->toBeGreaterThan(1);

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/statuses/{$status->id}", [
            'name' => 'В проверке',
            'color' => '#9333ea',
            'hidden_for' => [UserRole::Observer->value],
        ])
        ->assertRedirect();

    $status->refresh();

    expect($status->name)->toBe('В проверке');
    expect($status->color)->toBe('#9333ea');
    expect($status->hidden_for)->toBe(['observer']);

    $this->actingAs($employee)
        ->post("/boards/{$board->id}/statuses", ['name' => 'Нельзя', 'color' => '#111111'])
        ->assertForbidden();

    $this->actingAs($employee)
        ->put("/boards/{$board->id}/statuses/{$status->id}", ['name' => 'Нельзя', 'color' => '#111111'])
        ->assertForbidden();

    $this->actingAs($employee)
        ->delete("/boards/{$board->id}/statuses/{$status->id}")
        ->assertForbidden();

    $this->actingAs($manager)
        ->delete("/boards/{$board->id}/statuses/{$status->id}")
        ->assertRedirect();

    expect(Status::query()->find($status->id))->toBeNull();
});

test('invalid hex color is rejected', function () {
    [$board] = statusBoardFixture();
    $manager = User::factory()->create(['role' => UserRole::Manager]);

    $this->actingAs($manager)
        ->from("/boards/{$board->id}/statuses")
        ->post("/boards/{$board->id}/statuses", [
            'name' => 'Цвет',
            'color' => 'blue',
        ])
        ->assertRedirect("/boards/{$board->id}/statuses")
        ->assertSessionHasErrors('color');
});

test('drag sorting saves positions', function () {
    [$board, $initial, $final] = statusBoardFixture();
    $manager = User::factory()->create(['role' => UserRole::Manager]);

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/statuses/reorder", [
            'order' => [$final->id, $initial->id],
        ])
        ->assertRedirect();

    expect($final->fresh()->position)->toBe(0);
    expect($initial->fresh()->position)->toBe(1);
});

test('hidden status is filtered out for hidden roles but visible to manager', function () {
    [$board, $initial, $final] = statusBoardFixture();
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $observer = User::factory()->create(['role' => UserRole::Observer]);

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/statuses/{$initial->id}", [
            'name' => $initial->name,
            'color' => $initial->color,
            'hidden_for' => [UserRole::Employee->value, UserRole::Observer->value],
        ])
        ->assertRedirect();

    $this->actingAs($manager)
        ->get("/boards/{$board->id}/statuses")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Statuses/Index')
            ->has('statuses', 2)
            ->where('statuses.0.id', $initial->id)
            ->where('statuses.0.hidden_for', ['employee', 'observer'])
        );

    foreach ([$employee, $observer] as $actor) {
        $this->actingAs($actor)
            ->get("/boards/{$board->id}/statuses")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Boards/Statuses/Index')
                ->has('statuses', 1)
                ->where('statuses.0.id', $final->id)
            );

        $this->actingAs($actor)
            ->get("/projects/{$board->project_id}/boards/{$board->id}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Boards/Show')
                ->has('statuses', 1)
                ->where('statuses.0.id', $final->id)
            );
    }
});

test('administrator hides status for managers', function () {
    [$board, $initial, $final] = statusBoardFixture();
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $manager = User::factory()->create(['role' => UserRole::Manager]);

    $this->actingAs($admin)
        ->put("/boards/{$board->id}/statuses/{$final->id}", [
            'name' => $final->name,
            'color' => $final->color,
            'hidden_for' => [UserRole::Manager->value],
        ])
        ->assertRedirect();

    $this->actingAs($manager)
        ->get("/boards/{$board->id}/statuses")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Statuses/Index')
            ->has('statuses', 1)
            ->where('statuses.0.id', $initial->id)
        );

    $this->actingAs($admin)
        ->get("/boards/{$board->id}/statuses")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Statuses/Index')
            ->has('statuses', 2)
        );
});

test('initial and final statuses cannot be deleted', function () {
    [$board, $initial, $final] = statusBoardFixture();
    $manager = User::factory()->create(['role' => UserRole::Manager]);

    $this->actingAs($manager)
        ->deleteJson("/boards/{$board->id}/statuses/{$initial->id}")
        ->assertStatus(422);

    $this->actingAs($manager)
        ->deleteJson("/boards/{$board->id}/statuses/{$final->id}")
        ->assertStatus(422);

    expect(Status::query()->find($initial->id))->not->toBeNull();
    expect(Status::query()->find($final->id))->not->toBeNull();
});

test('deleting status with cards requires replacement status', function () {
    [$board, $initial] = statusBoardFixture();
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);

    $custom = Status::factory()->for($board)->create([
        'name' => 'В работе',
        'color' => '#2563eb',
        'position' => 2,
    ]);
    $card = Card::factory()->for($board)->create([
        'status_id' => $custom->id,
        'created_by' => $employee->id,
    ]);

    $this->actingAs($manager)
        ->deleteJson("/boards/{$board->id}/statuses/{$custom->id}")
        ->assertStatus(422);

    expect(Status::query()->find($custom->id))->not->toBeNull();
    expect($card->fresh()->status_id)->toBe($custom->id);

    $this->actingAs($manager)
        ->delete("/boards/{$board->id}/statuses/{$custom->id}", [
            'replacement_status_id' => $initial->id,
        ])
        ->assertRedirect();

    expect(Status::query()->find($custom->id))->toBeNull();
    expect($card->fresh()->status_id)->toBe($initial->id);

    $history = CardStatusHistory::query()->where('card_id', $card->id)->first();

    expect($history)->not->toBeNull();
    expect($history->to_status_id)->toBe($initial->id);
    expect($history->user_id)->toBe($manager->id);
});
