<?php

use App\Enums\FileDeletionStatus;
use App\Enums\UserRole;
use App\Models\File;
use App\Models\FileDeletionRequest;
use App\Models\Folder;
use App\Models\FolderPermission;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function makeProjectWithRootFolderForFiles(): array
{
    $project = Project::factory()->create(['name' => 'Проект файлов']);
    $root = Folder::query()->create([
        'folderable_type' => Project::class,
        'folderable_id' => $project->id,
        'parent_id' => null,
        'name' => $project->name,
    ]);

    return [$project, $root];
}

test('upload respects folder permissions and renames collisions', function () {
    Storage::fake('local');
    [$project, $root] = makeProjectWithRootFolderForFiles();
    $employee = User::factory()->create(['role' => UserRole::Employee]);

    FolderPermission::query()->create([
        'folder_id' => $root->id,
        'role' => UserRole::Employee,
        'can_upload' => true,
    ]);

    foreach (range(1, 3) as $ignored) {
        $this->actingAs($employee)
            ->post("/projects/{$project->id}/files/upload", [
                'folder_id' => $root->id,
                'file' => UploadedFile::fake()->create('report.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();
    }

    expect(File::query()->orderBy('id')->pluck('name')->all())
        ->toBe(['report.pdf', 'report_1.pdf', 'report_2.pdf']);

    $first = File::query()->orderBy('id')->first();
    Storage::disk('local')->assertExists($first->path);

    FolderPermission::query()->where('folder_id', $root->id)
        ->where('role', UserRole::Employee->value)
        ->update(['can_upload' => false]);

    $this->actingAs($employee)
        ->post("/projects/{$project->id}/files/upload", [
            'folder_id' => $root->id,
            'file' => UploadedFile::fake()->create('blocked.pdf', 100, 'application/pdf'),
        ])
        ->assertForbidden();

    expect(File::query()->count())->toBe(3);
});

test('observer cannot see files section or upload', function () {
    Storage::fake('local');
    [$project, $root] = makeProjectWithRootFolderForFiles();
    $observer = User::factory()->create(['role' => UserRole::Observer]);

    FolderPermission::query()->create([
        'folder_id' => $root->id,
        'role' => UserRole::Observer,
        'can_upload' => true,
    ]);

    $this->actingAs($observer)
        ->get("/projects/{$project->id}/files")
        ->assertForbidden();

    $this->actingAs($observer)
        ->get("/projects/{$project->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Show')
            ->where('can_view_files', false)
        );

    $this->actingAs($observer)
        ->post("/projects/{$project->id}/files/upload", [
            'folder_id' => $root->id,
            'file' => UploadedFile::fake()->create('report.pdf', 100, 'application/pdf'),
        ])
        ->assertForbidden();

    expect(File::query()->count())->toBe(0);
});

test('employee sees files section and menu available flag', function () {
    [$project] = makeProjectWithRootFolderForFiles();
    $employee = User::factory()->create(['role' => UserRole::Employee]);

    $this->actingAs($employee)
        ->get("/projects/{$project->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('can_view_files', true));

    $this->actingAs($employee)
        ->get("/projects/{$project->id}/files")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Projects/Files/Index'));
});

test('employee submits deletion request with reason and manager sees it', function () {
    [$project, $root] = makeProjectWithRootFolderForFiles();
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $manager = User::factory()->create(['role' => UserRole::Manager]);

    $file = File::factory()->create([
        'folder_id' => $root->id,
        'fileable_type' => Project::class,
        'fileable_id' => $project->id,
        'uploaded_by' => $employee->id,
    ]);

    $this->actingAs($employee)
        ->post("/projects/{$project->id}/files/{$file->id}/deletion-request", [
            'reason' => 'Устаревший документ',
        ])
        ->assertRedirect();

    $requestRow = FileDeletionRequest::query()->first();

    expect($requestRow)->not->toBeNull();
    expect($requestRow->file_id)->toBe($file->id);
    expect($requestRow->user_id)->toBe($employee->id);
    expect($requestRow->reason)->toBe('Устаревший документ');
    expect($requestRow->status)->toBe(FileDeletionStatus::Pending);

    $this->actingAs($manager)
        ->get("/projects/{$project->id}/files")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Files/Index')
            ->has('deletion_requests', 1)
            ->where('deletion_requests.0.reason', 'Устаревший документ')
            ->where('deletion_requests.0.status', FileDeletionStatus::Pending->value)
            ->where('deletion_requests.0.file_id', $file->id)
        );
});

test('approve and reject record decision and archive approved file', function () {
    [$project, $root] = makeProjectWithRootFolderForFiles();
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);

    $firstFile = File::factory()->create([
        'folder_id' => $root->id,
        'fileable_type' => Project::class,
        'fileable_id' => $project->id,
        'uploaded_by' => $employee->id,
    ]);
    $secondFile = File::factory()->create([
        'folder_id' => $root->id,
        'fileable_type' => Project::class,
        'fileable_id' => $project->id,
        'uploaded_by' => $employee->id,
    ]);

    $approveRequest = FileDeletionRequest::query()->create([
        'file_id' => $firstFile->id,
        'user_id' => $employee->id,
        'reason' => 'Удалить',
        'status' => FileDeletionStatus::Pending,
    ]);
    $rejectRequest = FileDeletionRequest::query()->create([
        'file_id' => $secondFile->id,
        'user_id' => $employee->id,
        'reason' => 'Не удалять',
        'status' => FileDeletionStatus::Pending,
    ]);

    $this->actingAs($manager)
        ->patch("/projects/{$project->id}/files/deletion-requests/{$approveRequest->id}", [
            'status' => FileDeletionStatus::Approved->value,
        ])
        ->assertRedirect();

    $approveRequest->refresh();

    expect($approveRequest->status)->toBe(FileDeletionStatus::Approved);
    expect($approveRequest->decided_by)->toBe($manager->id);
    expect($approveRequest->decided_at)->not->toBeNull();

    $archivedFile = File::withTrashed()->find($firstFile->id);

    expect($archivedFile)->not->toBeNull();
    expect($archivedFile->is_archived)->toBeTrue();
    expect($archivedFile->deleted_at)->not->toBeNull();

    $this->actingAs($manager)
        ->patch("/projects/{$project->id}/files/deletion-requests/{$rejectRequest->id}", [
            'status' => FileDeletionStatus::Rejected->value,
        ])
        ->assertRedirect();

    $rejectRequest->refresh();

    expect($rejectRequest->status)->toBe(FileDeletionStatus::Rejected);
    expect($rejectRequest->decided_by)->toBe($manager->id);
    expect($rejectRequest->decided_at)->not->toBeNull();

    $keptFile = File::withTrashed()->find($secondFile->id);

    expect($keptFile)->not->toBeNull();
    expect($keptFile->is_archived)->toBeFalse();
    expect($keptFile->deleted_at)->toBeNull();

    $employeeCannotDecide = FileDeletionRequest::query()->create([
        'file_id' => $secondFile->id,
        'user_id' => $employee->id,
        'reason' => 'Ещё заявка',
        'status' => FileDeletionStatus::Pending,
    ]);

    $this->actingAs($employee)
        ->patch("/projects/{$project->id}/files/deletion-requests/{$employeeCannotDecide->id}", [
            'status' => FileDeletionStatus::Approved->value,
        ])
        ->assertForbidden();
});

test('admin can create rename folders and manage permissions while employee cannot', function () {
    [$project, $root] = makeProjectWithRootFolderForFiles();
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);

    $this->actingAs($admin)
        ->post("/projects/{$project->id}/files/folders", [
            'name' => 'Документы',
            'parent_id' => $root->id,
        ])
        ->assertRedirect();

    $folder = Folder::query()->where('name', 'Документы')->first();

    expect($folder)->not->toBeNull();
    expect($folder->parent_id)->toBe($root->id);
    expect($folder->folderable_type)->toBe(Project::class);
    expect($folder->folderable_id)->toBe($project->id);

    $this->actingAs($admin)
        ->put("/projects/{$project->id}/files/folders/{$folder->id}", ['name' => 'Отчёты'])
        ->assertRedirect();

    expect($folder->fresh()->name)->toBe('Отчёты');

    $this->actingAs($admin)
        ->put("/projects/{$project->id}/files/folders/{$folder->id}/permissions", [
            'permissions' => [
                UserRole::Employee->value => true,
                UserRole::Observer->value => false,
            ],
        ])
        ->assertRedirect();

    $permissions = FolderPermission::query()->where('folder_id', $folder->id)->get();

    expect($permissions)->toHaveCount(2);
    expect($permissions->firstWhere('role', UserRole::Employee)->can_upload)->toBeTrue();
    expect($permissions->firstWhere('role', UserRole::Observer)->can_upload)->toBeFalse();

    $this->actingAs($employee)
        ->post("/projects/{$project->id}/files/folders", ['name' => 'Нельзя'])
        ->assertForbidden();

    $this->actingAs($employee)
        ->put("/projects/{$project->id}/files/folders/{$folder->id}/permissions", [
            'permissions' => [UserRole::Employee->value => true],
        ])
        ->assertForbidden();
});
