<?php

use App\Enums\CardType;
use App\Enums\UserRole;
use App\Models\Board;
use App\Models\Card;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function settingsBoardFixture(): array
{
    $board = Board::factory()->create(['settings' => ['employees_can_manage_cards' => true]]);
    $initial = $board->statuses()->where('is_initial', true)->firstOrFail();

    return [$board, $initial];
}

test('manager admin and super admin can toggle board setting while employee and observer get 403', function () {
    [$board] = settingsBoardFixture();

    foreach ([UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager] as $role) {
        $actor = User::factory()->create(['role' => $role]);

        $this->actingAs($actor)
            ->get("/boards/{$board->id}/settings")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Boards/Settings')
                ->where('can_edit', true)
                ->where('settings.employees_can_manage_cards', true)
            );

        $this->actingAs($actor)
            ->put("/boards/{$board->id}/settings", ['employees_can_manage_cards' => false])
            ->assertRedirect();

        expect((bool) $board->fresh()->settings['employees_can_manage_cards'])->toBeFalse();

        $this->actingAs($actor)
            ->put("/boards/{$board->id}/settings", ['employees_can_manage_cards' => true])
            ->assertRedirect();

        expect((bool) $board->fresh()->settings['employees_can_manage_cards'])->toBeTrue();
    }

    foreach ([UserRole::Employee, UserRole::Observer] as $role) {
        $actor = User::factory()->create(['role' => $role]);

        $this->actingAs($actor)
            ->get("/boards/{$board->id}/settings")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Boards/Settings')
                ->where('can_edit', false)
                ->where('settings.employees_can_manage_cards', true)
            );

        $this->actingAs($actor)
            ->put("/boards/{$board->id}/settings", ['employees_can_manage_cards' => false])
            ->assertForbidden();
    }

    expect((bool) $board->fresh()->settings['employees_can_manage_cards'])->toBeTrue();
});

test('when employees_can_manage_cards is false employee cannot create update delete or move cards but sees kanban', function () {
    [$board, $initial] = settingsBoardFixture();
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $card = Card::factory()->for($board)->create([
        'type' => CardType::Task,
        'status_id' => $initial->id,
        'created_by' => $manager->id,
    ]);

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/settings", ['employees_can_manage_cards' => false])
        ->assertRedirect();

    $this->actingAs($employee)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('can_manage', false)
            ->has('statuses.0.cards', 1)
        );

    $this->actingAs($employee)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Task->value,
            'title' => 'Нельзя создать',
            'status_id' => $initial->id,
        ])
        ->assertForbidden();

    $this->actingAs($employee)
        ->put("/boards/{$board->id}/cards/{$card->id}", [
            'type' => CardType::Task->value,
            'title' => 'Нельзя изменить',
        ])
        ->assertForbidden();

    $this->actingAs($employee)
        ->delete("/boards/{$board->id}/cards/{$card->id}")
        ->assertForbidden();

    $this->actingAs($employee)
        ->post("/boards/{$board->id}/cards/{$card->id}/move", [
            'status_id' => $initial->id,
            'position' => 0,
        ])
        ->assertForbidden();

    $this->actingAs($employee)
        ->get("/projects/{$board->project_id}/boards/{$board->id}")
        ->assertOk();

    expect(Card::query()->where('title', 'Нельзя создать')->exists())->toBeFalse();
    expect($card->fresh()->title)->not->toBe('Нельзя изменить');
    expect(Card::query()->find($card->id))->not->toBeNull();
});

test('when employees_can_manage_cards is true employee manages cards like before', function () {
    [$board, $initial] = settingsBoardFixture();
    $employee = User::factory()->create(['role' => UserRole::Employee]);

    $this->actingAs($employee)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('can_manage', true)
        );

    $this->actingAs($employee)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Note->value,
            'title' => 'Сотрудник создаёт',
            'description' => '',
            'status_id' => $initial->id,
        ])
        ->assertRedirect();

    $card = Card::query()->where('title', 'Сотрудник создаёт')->first();

    expect($card)->not->toBeNull();

    $this->actingAs($employee)
        ->put("/boards/{$board->id}/cards/{$card->id}", [
            'type' => CardType::Note->value,
            'title' => 'Сотрудник меняет',
            'description' => '',
        ])
        ->assertRedirect();

    expect($card->fresh()->title)->toBe('Сотрудник меняет');

    $this->actingAs($employee)
        ->delete("/boards/{$board->id}/cards/{$card->id}")
        ->assertRedirect();

    expect(Card::query()->find($card->id))->toBeNull();
});

test('invalid setting value is rejected', function () {
    [$board] = settingsBoardFixture();
    $manager = User::factory()->create(['role' => UserRole::Manager]);

    $this->actingAs($manager)
        ->from("/boards/{$board->id}/settings")
        ->put("/boards/{$board->id}/settings", ['employees_can_manage_cards' => 'maybe'])
        ->assertRedirect("/boards/{$board->id}/settings")
        ->assertSessionHasErrors('employees_can_manage_cards');
});
