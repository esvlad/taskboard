<?php

use App\Enums\CardType;
use App\Enums\UserRole;
use App\Models\Board;
use App\Models\Card;
use App\Models\Project;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('panel returns all projects to any user', function () {
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $other = User::factory()->create(['role' => UserRole::Manager]);

    $ownProject = Project::factory()->create(['name' => 'Свой проект']);
    $foreignProject = Project::factory()->create(['name' => 'Чужой проект']);

    $ownProject->users()->attach($employee->id);
    $foreignProject->users()->attach($other->id);

    $this->actingAs($employee)
        ->get('/panel')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->has('projects', 2)
            ->where('projects.0.id', $ownProject->id)
            ->where('projects.0.name', 'Свой проект')
            ->where('projects.1.id', $foreignProject->id)
            ->has('sidebarProjects', 2)
            ->where('sidebarProjects.0.id', $ownProject->id)
            ->where('sidebarProjects.1.id', $foreignProject->id)
        );
});

test('dashboard counters match fixture data', function () {
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $project = Project::factory()->create(['name' => 'Проект со счётчиками']);
    $project->users()->attach($employee->id);

    $board = Board::factory()->for($project)->create();
    $initial = $board->statuses()->where('is_initial', true)->firstOrFail();
    $final = $board->statuses()->where('is_final', true)->firstOrFail();

    Card::factory()->for($board)->create([
        'type' => CardType::Task,
        'status_id' => $initial->id,
        'created_by' => $employee->id,
        'position' => 0,
    ]);
    Card::factory()->for($board)->create([
        'type' => CardType::Note,
        'status_id' => $initial->id,
        'created_by' => $employee->id,
        'position' => 1,
    ]);
    Card::factory()->for($board)->create([
        'type' => CardType::Task,
        'status_id' => $final->id,
        'created_by' => $employee->id,
        'position' => 0,
    ]);

    $this->actingAs($employee)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('projects.0.boards_count', 1)
            ->where('projects.0.cards_count', 3)
            ->has('projects.0.statuses', 2)
            ->where('projects.0.statuses.0.id', $initial->id)
            ->where('projects.0.statuses.0.cards_count', 2)
            ->where('projects.0.statuses.1.id', $final->id)
            ->where('projects.0.statuses.1.cards_count', 1)
            ->has('recent_cards', 2)
        );
});

test('dashboard links point to existing routes', function () {
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $project = Project::factory()->create();
    $project->users()->attach($employee->id);
    $board = Board::factory()->for($project)->create();
    $initial = $board->statuses()->where('is_initial', true)->firstOrFail();
    $card = Card::factory()->for($board)->create([
        'type' => CardType::Task,
        'title' => 'Активная карточка',
        'status_id' => $initial->id,
        'created_by' => $employee->id,
    ]);

    $this->actingAs($employee)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('projects_index_url', route('projects.index'))
            ->where('projects.0.url', route('projects.show', $project))
            ->where('projects.0.boards.0.url', route('projects.boards.show', [$project, $board]))
            ->where('recent_cards.0.id', $card->id)
            ->where('recent_cards.0.url', route('boards.cards.index', $board))
        );

    $this->actingAs($employee)->get("/projects/{$project->id}")->assertOk();
    $this->actingAs($employee)->get("/projects/{$project->id}/boards/{$board->id}")->assertOk();
    $this->actingAs($employee)->get("/boards/{$board->id}/cards")->assertOk();
    $this->actingAs($employee)->get('/projects')->assertOk();
});

test('empty panel state when there are no projects', function () {
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);

    $this->actingAs($employee)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->has('projects', 0)
            ->has('recent_cards', 0)
            ->has('activity', 0)
            ->where('can_create_project', false)
            ->where('projects_index_url', route('projects.index'))
        );

    $this->actingAs($admin)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->has('projects', 0)
            ->where('can_create_project', true)
        );
});
