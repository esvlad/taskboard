<?php

use App\Enums\UserRole;
use App\Models\Folder;
use App\Models\Project;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('super admin and admin can create and edit projects with root folder', function () {
    foreach ([UserRole::SuperAdmin, UserRole::Admin] as $role) {
        $actor = User::factory()->create(['role' => $role]);

        $this->actingAs($actor)
            ->post('/projects', [
                'name' => 'Проект '.$role->value,
                'description' => 'Описание проекта',
            ])
            ->assertRedirect();

        $project = Project::query()->where('name', 'Проект '.$role->value)->first();

        expect($project)->not->toBeNull();
        expect($project->created_by)->toBe($actor->id);

        $folder = Folder::query()
            ->where('folderable_type', Project::class)
            ->where('folderable_id', $project->id)
            ->first();

        expect($folder)->not->toBeNull();
        expect($folder->parent_id)->toBeNull();
        expect($folder->name)->toBe('Проект '.$role->value);

        $this->actingAs($actor)
            ->put("/projects/{$project->id}", [
                'name' => 'Обновлённый проект '.$role->value,
                'description' => 'Новое описание',
            ])
            ->assertRedirect();

        expect($project->fresh()->name)->toBe('Обновлённый проект '.$role->value);
        expect($project->fresh()->description)->toBe('Новое описание');
    }
});

test('manager employee observer cannot create edit or delete projects', function () {
    $project = Project::factory()->create();

    foreach ([UserRole::Manager, UserRole::Employee, UserRole::Observer] as $role) {
        $actor = User::factory()->create(['role' => $role]);

        $this->actingAs($actor)
            ->post('/projects', ['name' => 'Запрещено', 'description' => ''])
            ->assertForbidden();

        $this->actingAs($actor)
            ->put("/projects/{$project->id}", ['name' => 'Нельзя', 'description' => ''])
            ->assertForbidden();

        $this->actingAs($actor)
            ->delete("/projects/{$project->id}")
            ->assertForbidden();
    }

    expect(Project::query()->where('name', 'Запрещено')->exists())->toBeFalse();
    expect($project->fresh()->name)->toBe($project->name);
});

test('project page is available for all roles with tabs data', function () {
    $project = Project::factory()->create();

    foreach (UserRole::cases() as $role) {
        $actor = User::factory()->create(['role' => $role]);

        $this->actingAs($actor)
            ->get("/projects/{$project->id}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Show')
                ->where('project.id', $project->id)
                ->has('project.participants')
            );
    }
});

test('manager can add only employee and observer participants', function () {
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $observer = User::factory()->create(['role' => UserRole::Observer]);
    $otherManager = User::factory()->create(['role' => UserRole::Manager]);
    $project = Project::factory()->create();

    $this->actingAs($manager)
        ->post("/projects/{$project->id}/participants", ['user_id' => $employee->id])
        ->assertRedirect();
    expect($project->users()->whereKey($employee->id)->exists())->toBeTrue();

    $this->actingAs($manager)
        ->post("/projects/{$project->id}/participants", ['user_id' => $observer->id])
        ->assertRedirect();
    expect($project->users()->whereKey($observer->id)->exists())->toBeTrue();

    $this->actingAs($manager)
        ->post("/projects/{$project->id}/participants", ['user_id' => $otherManager->id])
        ->assertForbidden();
    expect($project->users()->whereKey($otherManager->id)->exists())->toBeFalse();
});

test('admin can add manager while manager cannot', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $anotherManager = User::factory()->create(['role' => UserRole::Manager]);
    $project = Project::factory()->create();

    $this->actingAs($admin)
        ->post("/projects/{$project->id}/participants", ['user_id' => $manager->id])
        ->assertRedirect();
    expect($project->users()->whereKey($manager->id)->exists())->toBeTrue();

    $this->actingAs($manager)
        ->post("/projects/{$project->id}/participants", ['user_id' => $anotherManager->id])
        ->assertForbidden();
    expect($project->users()->whereKey($anotherManager->id)->exists())->toBeFalse();
});

test('super admin can add admin participant', function () {
    $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $project = Project::factory()->create();

    $this->actingAs($superAdmin)
        ->post("/projects/{$project->id}/participants", ['user_id' => $admin->id])
        ->assertRedirect();

    expect($project->users()->whereKey($admin->id)->exists())->toBeTrue();
});

test('participant removal follows the same hierarchy as addition', function () {
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $otherManager = User::factory()->create(['role' => UserRole::Manager]);
    $project = Project::factory()->create();
    $project->users()->attach([$employee->id, $admin->id, $otherManager->id]);

    $this->actingAs($manager)
        ->delete("/projects/{$project->id}/participants/{$employee->id}")
        ->assertRedirect();
    expect($project->users()->whereKey($employee->id)->exists())->toBeFalse();

    $this->actingAs($manager)
        ->delete("/projects/{$project->id}/participants/{$otherManager->id}")
        ->assertForbidden();
    expect($project->users()->whereKey($otherManager->id)->exists())->toBeTrue();

    $this->actingAs($admin)
        ->delete("/projects/{$project->id}/participants/{$manager->id}")
        ->assertRedirect();
    expect($project->users()->whereKey($manager->id)->exists())->toBeFalse();

    $this->actingAs($manager)
        ->delete("/projects/{$project->id}/participants/{$admin->id}")
        ->assertForbidden();
    expect($project->users()->whereKey($admin->id)->exists())->toBeTrue();
});
