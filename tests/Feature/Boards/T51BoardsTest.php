<?php

use App\Enums\UserRole;
use App\Models\Board;
use App\Models\File;
use App\Models\Folder;
use App\Models\FolderPermission;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function makeProjectRootForBoards(): array
{
    $project = Project::factory()->create(['name' => 'Проект досок']);
    $root = Folder::query()->create([
        'folderable_type' => Project::class,
        'folderable_id' => $project->id,
        'parent_id' => null,
        'name' => $project->name,
    ]);

    return [$project, $root];
}

test('employee and observer can see boards but cannot create or edit them', function () {
    [$project, $root] = makeProjectRootForBoards();
    $board = Board::factory()->for($project)->create(['name' => 'Существующая доска']);
    Folder::query()->create([
        'folderable_type' => Board::class,
        'folderable_id' => $board->id,
        'parent_id' => $root->id,
        'name' => $board->name,
    ]);

    foreach ([UserRole::Employee, UserRole::Observer] as $role) {
        $actor = User::factory()->create(['role' => $role]);

        $this->actingAs($actor)
            ->get("/projects/{$project->id}/boards")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Boards/Index')
                ->has('boards', 1)
            );

        $this->actingAs($actor)
            ->get("/projects/{$project->id}/boards/{$board->id}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Boards/Show')
                ->where('board.id', $board->id)
            );

        $this->actingAs($actor)
            ->post("/projects/{$project->id}/boards", [
                'name' => 'Нельзя создать',
                'description' => '',
            ])
            ->assertForbidden();

        $this->actingAs($actor)
            ->put("/projects/{$project->id}/boards/{$board->id}", [
                'name' => 'Нельзя изменить',
                'description' => '',
            ])
            ->assertForbidden();
    }

    expect(Board::query()->where('name', 'Нельзя создать')->exists())->toBeFalse();
    expect($board->fresh()->name)->toBe('Существующая доска');
});

test('board deletion is forbidden for manager and allowed for admin', function () {
    [$project] = makeProjectRootForBoards();
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $board = Board::factory()->for($project)->create();

    $this->actingAs($manager)
        ->delete("/projects/{$project->id}/boards/{$board->id}")
        ->assertForbidden();

    expect(Board::query()->find($board->id))->not->toBeNull();

    $this->actingAs($admin)
        ->delete("/projects/{$project->id}/boards/{$board->id}")
        ->assertRedirect();

    expect(Board::query()->find($board->id))->toBeNull();
});

test('creating board creates auto folder inside project folder and defaults settings', function () {
    [$project, $root] = makeProjectRootForBoards();
    $manager = User::factory()->create(['role' => UserRole::Manager]);

    $this->actingAs($manager)
        ->post("/projects/{$project->id}/boards", [
            'name' => 'Канбан',
            'description' => 'Рабочая доска',
        ])
        ->assertRedirect();

    $board = Board::query()->where('project_id', $project->id)->where('name', 'Канбан')->first();

    expect($board)->not->toBeNull();
    expect($board->description)->toBe('Рабочая доска');
    expect($board->settings['employees_can_manage_cards'] ?? null)->toBeTrue();

    $boardFolder = Folder::query()
        ->where('folderable_type', Board::class)
        ->where('folderable_id', $board->id)
        ->first();

    expect($boardFolder)->not->toBeNull();
    expect($boardFolder->parent_id)->toBe($root->id);
    expect($boardFolder->name)->toBe('Канбан');

    $this->actingAs($manager)
        ->get("/projects/{$project->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Show')
            ->has('boards', 1)
            ->where('boards.0.name', 'Канбан')
        );
});

test('creating board without existing project root folder creates root and board folder', function () {
    $project = Project::factory()->create(['name' => 'Проект без папки']);
    $admin = User::factory()->create(['role' => UserRole::Admin]);

    $this->actingAs($admin)
        ->post("/projects/{$project->id}/boards", [
            'name' => 'Доска',
            'description' => '',
        ])
        ->assertRedirect();

    $board = Board::query()->where('project_id', $project->id)->first();

    expect($board)->not->toBeNull();

    $root = Folder::query()
        ->where('folderable_type', Project::class)
        ->where('folderable_id', $project->id)
        ->whereNull('parent_id')
        ->first();

    expect($root)->not->toBeNull();

    $boardFolder = Folder::query()
        ->where('folderable_type', Board::class)
        ->where('folderable_id', $board->id)
        ->first();

    expect($boardFolder)->not->toBeNull();
    expect($boardFolder->parent_id)->toBe($root->id);
});

test('board file upload goes into board folder with folder permissions', function () {
    Storage::fake('local');
    [$project, $root] = makeProjectRootForBoards();
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $observer = User::factory()->create(['role' => UserRole::Observer]);

    $this->actingAs($admin)
        ->post("/projects/{$project->id}/boards", [
            'name' => 'Файловая доска',
            'description' => '',
        ])
        ->assertRedirect();

    $board = Board::query()->where('name', 'Файловая доска')->firstOrFail();
    $boardFolder = Folder::query()
        ->where('folderable_type', Board::class)
        ->where('folderable_id', $board->id)
        ->firstOrFail();

    FolderPermission::query()->create([
        'folder_id' => $boardFolder->id,
        'role' => UserRole::Employee,
        'can_upload' => true,
    ]);

    $this->actingAs($employee)
        ->post("/projects/{$project->id}/boards/{$board->id}/files/upload", [
            'folder_id' => $boardFolder->id,
            'file' => UploadedFile::fake()->create('board-report.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect();

    $file = File::query()->first();

    expect($file)->not->toBeNull();
    expect($file->folder_id)->toBe($boardFolder->id);
    expect($file->fileable_type)->toBe(Board::class);
    expect($file->fileable_id)->toBe($board->id);
    expect($file->name)->toBe('board-report.pdf');
    Storage::disk('local')->assertExists($file->path);

    $this->actingAs($employee)
        ->get("/projects/{$project->id}/boards/{$board->id}/files")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Boards/Files/Index')
            ->has('files', 1)
            ->where('files.0.name', 'board-report.pdf')
        );

    FolderPermission::query()->where('folder_id', $boardFolder->id)
        ->where('role', UserRole::Employee->value)
        ->update(['can_upload' => false]);

    $this->actingAs($employee)
        ->post("/projects/{$project->id}/boards/{$board->id}/files/upload", [
            'folder_id' => $boardFolder->id,
            'file' => UploadedFile::fake()->create('forbidden.pdf', 100, 'application/pdf'),
        ])
        ->assertForbidden();

    $this->actingAs($observer)
        ->get("/projects/{$project->id}/boards/{$board->id}/files")
        ->assertForbidden();

    expect(File::query()->count())->toBe(1);
});
