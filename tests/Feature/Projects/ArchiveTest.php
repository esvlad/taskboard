<?php

use App\Enums\FileDeletionStatus;
use App\Enums\UserRole;
use App\Models\File;
use App\Models\FileDeletionRequest;
use App\Models\Folder;
use App\Models\Project;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function makeProjectWithRootFolderForArchive(): array
{
    $project = Project::factory()->create(['name' => 'Проект архива']);
    $root = Folder::query()->create([
        'folderable_type' => Project::class,
        'folderable_id' => $project->id,
        'parent_id' => null,
        'name' => $project->name,
    ]);

    return [$project, $root];
}

test('manager deletes file and it appears in archive while hidden from general list', function () {
    [$project, $root] = makeProjectWithRootFolderForArchive();
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);

    $file = File::factory()->create([
        'folder_id' => $root->id,
        'fileable_type' => Project::class,
        'fileable_id' => $project->id,
        'uploaded_by' => $employee->id,
    ]);

    $this->actingAs($manager)
        ->delete("/projects/{$project->id}/files/{$file->id}")
        ->assertRedirect();

    $archived = File::withTrashed()->find($file->id);

    expect($archived)->not->toBeNull();
    expect($archived->is_archived)->toBeTrue();
    expect($archived->deleted_at)->not->toBeNull();

    $this->actingAs($manager)
        ->get("/projects/{$project->id}/files")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Files/Index')
            ->has('files', 0)
        );

    $this->actingAs($admin)
        ->get("/projects/{$project->id}/files/archive")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Files/Archive')
            ->has('files', 1)
            ->where('files.0.id', $file->id)
            ->where('files.0.is_archived', true)
            ->whereType('files.0.deleted_at', 'string')
        );
});

test('employee manager and observer cannot view archive', function () {
    [$project] = makeProjectWithRootFolderForArchive();

    foreach ([UserRole::Employee, UserRole::Manager, UserRole::Observer] as $role) {
        $user = User::factory()->create(['role' => $role]);

        $this->actingAs($user)
            ->get("/projects/{$project->id}/files/archive")
            ->assertForbidden();
    }
});

test('admin can restore archived file and it returns to general list', function () {
    [$project, $root] = makeProjectWithRootFolderForArchive();
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);

    $file = File::factory()->create([
        'folder_id' => $root->id,
        'fileable_type' => Project::class,
        'fileable_id' => $project->id,
        'uploaded_by' => $employee->id,
    ]);

    $this->actingAs($manager)
        ->delete("/projects/{$project->id}/files/{$file->id}")
        ->assertRedirect();

    $this->actingAs($manager)
        ->patch("/projects/{$project->id}/files/archive/{$file->id}/restore")
        ->assertForbidden();

    $this->actingAs($admin)
        ->patch("/projects/{$project->id}/files/archive/{$file->id}/restore")
        ->assertRedirect();

    $restored = File::withTrashed()->find($file->id);

    expect($restored)->not->toBeNull();
    expect($restored->is_archived)->toBeFalse();
    expect($restored->deleted_at)->toBeNull();

    $this->actingAs($employee)
        ->get("/projects/{$project->id}/files")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Files/Index')
            ->has('files', 1)
            ->where('files.0.id', $file->id)
        );

    $this->actingAs($admin)
        ->get("/projects/{$project->id}/files/archive")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Files/Archive')
            ->has('files', 0)
        );
});

test('archived file is not visible in regular lists for ordinary users', function () {
    [$project, $root] = makeProjectWithRootFolderForArchive();
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);

    $visible = File::factory()->create([
        'folder_id' => $root->id,
        'fileable_type' => Project::class,
        'fileable_id' => $project->id,
        'uploaded_by' => $employee->id,
        'name' => 'visible.txt',
        'original_name' => 'visible.txt',
    ]);
    $archivedFile = File::factory()->create([
        'folder_id' => $root->id,
        'fileable_type' => Project::class,
        'fileable_id' => $project->id,
        'uploaded_by' => $employee->id,
        'name' => 'archived.txt',
        'original_name' => 'archived.txt',
    ]);

    $this->actingAs($manager)
        ->delete("/projects/{$project->id}/files/{$archivedFile->id}")
        ->assertRedirect();

    $this->actingAs($employee)
        ->get("/projects/{$project->id}/files")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Files/Index')
            ->has('files', 1)
            ->where('files.0.id', $visible->id)
            ->where('files.0.name', 'visible.txt')
        );

    $this->actingAs($admin)
        ->get("/projects/{$project->id}/files")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Files/Index')
            ->has('files', 1)
            ->where('files.0.id', $visible->id)
            ->where('can_view_archive', true)
        );
});

test('approved deletion request sends file to archive', function () {
    [$project, $root] = makeProjectWithRootFolderForArchive();
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);

    $file = File::factory()->create([
        'folder_id' => $root->id,
        'fileable_type' => Project::class,
        'fileable_id' => $project->id,
        'uploaded_by' => $employee->id,
    ]);

    $requestRow = FileDeletionRequest::query()->create([
        'file_id' => $file->id,
        'user_id' => $employee->id,
        'reason' => 'Удалить',
        'status' => FileDeletionStatus::Pending,
    ]);

    $this->actingAs($manager)
        ->patch("/projects/{$project->id}/files/deletion-requests/{$requestRow->id}", [
            'status' => FileDeletionStatus::Approved->value,
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->get("/projects/{$project->id}/files/archive")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Files/Archive')
            ->has('files', 1)
            ->where('files.0.id', $file->id)
        );
});
