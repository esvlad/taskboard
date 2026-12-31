<?php

use App\Enums\UserRole;
use App\Models\Board;
use App\Models\Card;
use App\Models\Comment;
use App\Models\File;
use App\Models\Folder;
use App\Models\Project;
use App\Models\User;
use App\Services\FileService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('uploading to project creates file record and stores file on disk in correct path', function () {
    Storage::fake('local');
    $user = User::factory()->create();
    $this->actingAs($user);

    $project = Project::factory()->create(['name' => 'Проект Альфа']);
    $uploaded = UploadedFile::fake()->create('report.pdf', 100, 'application/pdf');

    $file = app(FileService::class)->attach($project, $uploaded);

    expect($file->name)->toBe('report.pdf');
    expect($file->original_name)->toBe('report.pdf');
    expect($file->fileable_type)->toBe(Project::class);
    expect($file->fileable_id)->toBe($project->id);
    expect($file->uploaded_by)->toBe($user->id);

    $folder = Folder::query()->findOrFail($file->folder_id);
    expect($folder->folderable_type)->toBe(Project::class);
    expect($folder->folderable_id)->toBe($project->id);
    expect($folder->parent_id)->toBeNull();
    expect($folder->name)->toBe('Проект Альфа');

    expect($file->path)->toBe("files/{$folder->id}/report.pdf");
    Storage::disk('local')->assertExists($file->path);
});

test('uploading to card creates project board card folder tree', function () {
    Storage::fake('local');
    $user = User::factory()->create();
    $this->actingAs($user);

    $project = Project::factory()->create(['name' => 'Проект']);
    $board = Board::factory()->for($project)->create(['name' => 'Доска']);
    $card = Card::factory()->for($board)->create(['title' => 'Задача']);

    $file = app(FileService::class)->attach(
        $card,
        UploadedFile::fake()->create('spec.txt', 10, 'text/plain'),
    );

    $cardFolder = Folder::query()->findOrFail($file->folder_id);
    $boardFolder = Folder::query()->findOrFail($cardFolder->parent_id);
    $projectFolder = Folder::query()->findOrFail($boardFolder->parent_id);

    expect($projectFolder->folderable_type)->toBe(Project::class);
    expect($projectFolder->folderable_id)->toBe($project->id);
    expect($projectFolder->parent_id)->toBeNull();

    expect($boardFolder->folderable_type)->toBe(Board::class);
    expect($boardFolder->folderable_id)->toBe($board->id);
    expect($boardFolder->parent_id)->toBe($projectFolder->id);
    expect($boardFolder->name)->toBe('Доска');

    expect($cardFolder->parent_id)->toBe($boardFolder->id);
    expect($cardFolder->name)->toBe('Задача #'.$card->id);

    expect(Folder::query()->where('folderable_type', Project::class)->count())->toBe(1);
    expect(Folder::query()->where('parent_id', $projectFolder->id)->count())->toBe(1);
    expect(Folder::query()->where('parent_id', $boardFolder->id)->count())->toBe(1);
});

test('uploading to comment creates project board card comment folder tree', function () {
    Storage::fake('local');
    $user = User::factory()->create();
    $this->actingAs($user);

    $card = Card::factory()->create();
    $comment = Comment::factory()->for($card, 'commentable')->create();

    $file = app(FileService::class)->attach(
        $comment,
        UploadedFile::fake()->create('note.png', 10, 'image/png'),
    );

    $commentFolder = Folder::query()->findOrFail($file->folder_id);
    $cardFolder = Folder::query()->findOrFail($commentFolder->parent_id);
    $boardFolder = Folder::query()->findOrFail($cardFolder->parent_id);
    $projectFolder = Folder::query()->findOrFail($boardFolder->parent_id);

    expect($commentFolder->name)->toBe('Комментарий #'.$comment->id);
    expect($commentFolder->folderable_type)->toBe(Board::class);
    expect($cardFolder->parent_id)->toBe($boardFolder->id);
    expect($boardFolder->parent_id)->toBe($projectFolder->id);
    expect($projectFolder->parent_id)->toBeNull();
});

test('uploading same name twice produces report_1 and report_2', function () {
    Storage::fake('local');
    $user = User::factory()->create();
    $this->actingAs($user);

    $project = Project::factory()->create();
    $service = app(FileService::class);

    $first = $service->attach($project, UploadedFile::fake()->create('report.pdf', 100, 'application/pdf'));
    $second = $service->attach($project, UploadedFile::fake()->create('report.pdf', 100, 'application/pdf'));
    $third = $service->attach($project, UploadedFile::fake()->create('report.pdf', 100, 'application/pdf'));

    expect($first->name)->toBe('report.pdf');
    expect($second->name)->toBe('report_1.pdf');
    expect($third->name)->toBe('report_2.pdf');
    expect($first->original_name)->toBe('report.pdf');

    Storage::disk('local')->assertExists($first->path);
    Storage::disk('local')->assertExists($second->path);
    Storage::disk('local')->assertExists($third->path);

    expect(File::query()->count())->toBe(3);
});

test('uploading to non-existent fileable returns 404', function () {
    Storage::fake('local');
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/files', [
            'fileable_type' => 'project',
            'fileable_id' => 999999,
            'file' => UploadedFile::fake()->create('report.pdf', 100, 'application/pdf'),
        ])
        ->assertNotFound();

    expect(File::query()->count())->toBe(0);
});

test('observer cannot upload files', function () {
    Storage::fake('local');
    $observer = User::factory()->create(['role' => UserRole::Observer]);
    $project = Project::factory()->create();

    $this->actingAs($observer)
        ->post('/files', [
            'fileable_type' => 'project',
            'fileable_id' => $project->id,
            'file' => UploadedFile::fake()->create('report.pdf', 100, 'application/pdf'),
        ])
        ->assertForbidden();

    expect(File::query()->count())->toBe(0);
});

test('controller stores uploaded file for allowed user', function () {
    Storage::fake('local');
    $user = User::factory()->create(['role' => UserRole::Employee]);
    $project = Project::factory()->create();

    $this->actingAs($user)
        ->post('/files', [
            'fileable_type' => 'project',
            'fileable_id' => $project->id,
            'file' => UploadedFile::fake()->create('report.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect();

    $file = File::query()->first();
    expect($file)->not->toBeNull();
    expect($file->name)->toBe('report.pdf');
    Storage::disk('local')->assertExists($file->path);
});
