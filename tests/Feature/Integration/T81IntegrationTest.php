<?php

use App\Enums\CardType;
use App\Enums\UserRole;
use App\Models\Board;
use App\Models\Card;
use App\Models\Comment;
use App\Models\CommentHistory;
use App\Models\File;
use App\Models\Folder;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function t81IntegrationFixture(bool $employeesCanManageCards = true): array
{
    $project = Project::factory()->create(['name' => 'Интеграционный проект']);
    $board = Board::factory()->for($project)->create([
        'name' => 'Интеграционная доска',
        'settings' => ['employees_can_manage_cards' => $employeesCanManageCards],
    ]);
    $initial = $board->statuses()->where('is_initial', true)->firstOrFail();
    $final = $board->statuses()->where('is_final', true)->firstOrFail();
    $manager = User::factory()->create(['role' => UserRole::Manager, 'last_name' => 'Менеджер', 'first_name' => 'Тест', 'patronymic' => '']);
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $observer = User::factory()->create(['role' => UserRole::Observer]);
    $card = Card::factory()->for($board)->create([
        'type' => CardType::Task,
        'title' => 'Интеграционная карточка',
        'status_id' => $initial->id,
        'created_by' => $manager->id,
        'position' => 0,
    ]);

    return [$project, $board, $initial, $final, $card, $manager, $employee, $observer];
}

test('comments for card board and project appear in page props with replies and edit history', function () {
    [$project, $board, , , $card, $manager] = t81IntegrationFixture();

    $this->actingAs($manager);

    $this->post('/comments', [
        'commentable_type' => 'project',
        'commentable_id' => $project->id,
        'body' => 'Комментарий к проекту',
    ])->assertRedirect();

    $this->post('/comments', [
        'commentable_type' => 'board',
        'commentable_id' => $board->id,
        'body' => 'Комментарий к доске',
    ])->assertRedirect();

    $this->post('/comments', [
        'commentable_type' => 'card',
        'commentable_id' => $card->id,
        'body' => 'Комментарий к карточке',
    ])->assertRedirect();

    $cardComment = Comment::query()->where('body', 'Комментарий к карточке')->firstOrFail();
    $boardComment = Comment::query()->where('body', 'Комментарий к доске')->firstOrFail();

    $this->post('/comments', [
        'commentable_type' => 'card',
        'commentable_id' => $card->id,
        'body' => 'Ответ на комментарий',
        'reply_to_id' => $cardComment->id,
    ])->assertRedirect();

    $this->put("/comments/{$boardComment->id}", ['body' => 'Комментарий к доске (ред)'])
        ->assertRedirect();

    $this->get("/projects/{$project->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Show')
            ->where('can_comment', true)
            ->where('can_attach', true)
            ->has('comments', 1)
            ->where('comments.0.body', 'Комментарий к проекту')
            ->where('comments.0.user_id', $manager->id)
            ->where('comments.0.user_name', 'Менеджер Тест')
        );

    $editHistory = CommentHistory::query()->where('comment_id', $boardComment->id)->first();
    expect($editHistory)->not->toBeNull();

    $this->get("/projects/{$board->project_id}/boards/{$board->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Boards/Show')
            ->where('can_comment', true)
            ->has('comments', 1)
            ->where('comments.0.body', 'Комментарий к доске (ред)')
            ->where('comments.0.is_edited', true)
            ->has('comments.0.histories', 1)
            ->where('comments.0.histories.0.old_body', 'Комментарий к доске')
            ->where('comments.0.histories.0.new_body', 'Комментарий к доске (ред)')
        );

    $this->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('can_manage', true)
            ->has('statuses.0.cards.0.comments', 2)
            ->where('statuses.0.cards.0.comments.0.body', 'Комментарий к карточке')
            ->where('statuses.0.cards.0.comments.1.body', 'Ответ на комментарий')
            ->where('statuses.0.cards.0.comments.1.reply_to_id', $cardComment->id)
        );

    foreach (['Comments', 'Attachments'] as $component) {
        expect(file_exists(resource_path("js/Components/{$component}.vue")))->toBeTrue();
    }
});

test('file uploaded in comment lands in project board card comment folder tree', function () {
    Storage::fake('local');
    [$project, $board, , , $card, $manager] = t81IntegrationFixture();

    $this->actingAs($manager)
        ->post('/comments', [
            'commentable_type' => 'card',
            'commentable_id' => $card->id,
            'body' => 'Комментарий с файлом',
            'file' => UploadedFile::fake()->create('comment-doc.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect();

    $comment = Comment::query()->where('body', 'Комментарий с файлом')->first();
    $file = File::query()->first();

    expect($comment)->not->toBeNull();
    expect($file)->not->toBeNull();
    expect($file->fileable_type)->toBe(Comment::class);
    expect($file->fileable_id)->toBe($comment->id);
    expect($file->name)->toBe('comment-doc.pdf');
    Storage::disk('local')->assertExists($file->path);

    $commentFolder = Folder::query()->findOrFail($file->folder_id);
    $cardFolder = Folder::query()->findOrFail($commentFolder->parent_id);
    $boardFolder = Folder::query()->findOrFail($cardFolder->parent_id);
    $projectFolder = Folder::query()->findOrFail($boardFolder->parent_id);

    expect($commentFolder->name)->toBe('Комментарий #'.$comment->id);
    expect($commentFolder->folderable_type)->toBe(Board::class);
    expect($cardFolder->name)->toBe($card->title.' #'.$card->id);
    expect($boardFolder->name)->toBe($board->name);
    expect($boardFolder->folderable_type)->toBe(Board::class);
    expect($boardFolder->folderable_id)->toBe($board->id);
    expect($projectFolder->name)->toBe($project->name);
    expect($projectFolder->folderable_type)->toBe(Project::class);
    expect($projectFolder->folderable_id)->toBe($project->id);
    expect($projectFolder->parent_id)->toBeNull();
});

test('observer sees comment content without actions and does not see files', function () {
    Storage::fake('local');
    [$project, $board, , , $card, $manager, , $observer] = t81IntegrationFixture();

    $this->actingAs($manager);

    $this->post('/comments', [
        'commentable_type' => 'board',
        'commentable_id' => $board->id,
        'body' => 'Видимый комментарий доски',
    ])->assertRedirect();

    $this->post('/comments', [
        'commentable_type' => 'card',
        'commentable_id' => $card->id,
        'body' => 'Видимый комментарий карточки',
    ])->assertRedirect();

    $this->post('/files', [
        'fileable_type' => 'board',
        'fileable_id' => $board->id,
        'file' => UploadedFile::fake()->create('board-file.pdf', 100, 'application/pdf'),
    ])->assertRedirect();

    $this->post('/files', [
        'fileable_type' => 'card',
        'fileable_id' => $card->id,
        'file' => UploadedFile::fake()->create('card-file.pdf', 100, 'application/pdf'),
    ])->assertRedirect();

    $this->actingAs($observer)
        ->get("/projects/{$board->project_id}/boards/{$board->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Boards/Show')
            ->where('can_comment', false)
            ->where('can_view_files', false)
            ->where('can_attach', false)
            ->has('comments', 1)
            ->where('comments.0.body', 'Видимый комментарий доски')
            ->has('files', 0)
            ->has('folders', 0)
        );

    $this->actingAs($observer)
        ->get("/projects/{$project->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Show')
            ->where('can_comment', false)
            ->where('can_view_files', false)
            ->where('can_attach', false)
            ->has('comments', 0)
            ->has('files', 0)
            ->has('folders', 0)
        );

    $this->actingAs($observer)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('can_manage', false)
            ->where('statuses.0.cards.0.can_comment', false)
            ->where('statuses.0.cards.0.can_attach', false)
            ->where('statuses.0.cards.0.can_view_files', false)
            ->has('statuses.0.cards.0.comments', 1)
            ->where('statuses.0.cards.0.comments.0.body', 'Видимый комментарий карточки')
            ->has('statuses.0.cards.0.files', 0)
        );

    $this->actingAs($observer)
        ->post('/comments', [
            'commentable_type' => 'board',
            'commentable_id' => $board->id,
            'body' => 'Нельзя',
        ])
        ->assertForbidden();

    $this->actingAs($observer)
        ->post('/files', [
            'fileable_type' => 'board',
            'fileable_id' => $board->id,
            'file' => UploadedFile::fake()->create('forbidden.pdf', 100, 'application/pdf'),
        ])
        ->assertForbidden();
});

test('card permissions apply to its comments and files', function () {
    Storage::fake('local');
    [$project, $board, , , $card, $manager, $employee] = t81IntegrationFixture(true);

    $this->actingAs($employee)
        ->post('/comments', [
            'commentable_type' => 'card',
            'commentable_id' => $card->id,
            'body' => 'Комментарий сотрудника',
        ])
        ->assertRedirect();

    $employeeComment = Comment::query()->where('body', 'Комментарий сотрудника')->firstOrFail();

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/settings", ['employees_can_manage_cards' => false])
        ->assertRedirect();

    $this->actingAs($employee)
        ->put("/comments/{$employeeComment->id}", ['body' => 'Нельзя менять'])
        ->assertForbidden();

    $this->actingAs($employee)
        ->delete("/comments/{$employeeComment->id}")
        ->assertForbidden();

    $this->actingAs($employee)
        ->post('/comments', [
            'commentable_type' => 'card',
            'commentable_id' => $card->id,
            'body' => 'Нельзя добавлять',
        ])
        ->assertForbidden();

    $this->actingAs($employee)
        ->post('/files', [
            'fileable_type' => 'comment',
            'fileable_id' => $employeeComment->id,
            'file' => UploadedFile::fake()->create('employee-comment.pdf', 100, 'application/pdf'),
        ])
        ->assertForbidden();

    $this->actingAs($employee)
        ->post('/files', [
            'fileable_type' => 'card',
            'fileable_id' => $card->id,
            'file' => UploadedFile::fake()->create('employee-card.pdf', 100, 'application/pdf'),
        ])
        ->assertForbidden();

    $this->actingAs($manager)
        ->post('/comments', [
            'commentable_type' => 'card',
            'commentable_id' => $card->id,
            'body' => 'Комментарий менеджера',
        ])
        ->assertRedirect();

    $this->actingAs($manager)
        ->post('/files', [
            'fileable_type' => 'card',
            'fileable_id' => $card->id,
            'file' => UploadedFile::fake()->create('manager-card.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect();

    expect(File::query()->count())->toBe(1);
    expect(Comment::query()->where('commentable_type', Card::class)->count())->toBe(2);

    $this->actingAs($employee)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('can_manage', false)
            ->where('statuses.0.cards.0.can_comment', false)
            ->where('statuses.0.cards.0.can_attach', false)
            ->where('statuses.0.cards.0.can_view_files', true)
            ->has('statuses.0.cards.0.comments', 2)
        );
});
