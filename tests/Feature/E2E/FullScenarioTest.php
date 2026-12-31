<?php

use App\Enums\CardType;
use App\Enums\FileDeletionStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Board;
use App\Models\Card;
use App\Models\CardStatusHistory;
use App\Models\Checklist;
use App\Models\ChecklistItem;
use App\Models\Comment;
use App\Models\CommentHistory;
use App\Models\File;
use App\Models\FileDeletionRequest;
use App\Models\Folder;
use App\Models\FolderPermission;
use App\Models\Project;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

test('full e2e scenario covers roles, project, board, cards, files, comments, archive and settings', function () {
    Storage::fake('local');

    $superAdmin = User::factory()->create([
        'role' => UserRole::SuperAdmin,
        'password' => 'password',
    ]);

    $createUser = function (User $actor, string $login, string $role): User {
        $this->actingAs($actor)
            ->from('/panel')
            ->post('/users', [
                'login' => $login,
                'password' => 'secret123',
                'role' => $role,
            ])
            ->assertRedirect('/panel')
            ->assertSessionHasNoErrors();

        return User::query()->where('login', $login)->firstOrFail();
    };

    $admin = $createUser($superAdmin, 'e2e-admin', UserRole::Admin->value);
    $manager = $createUser($admin, 'e2e-manager', UserRole::Manager->value);
    $employee = $createUser($manager, 'e2e-employee', UserRole::Employee->value);
    $observer = $createUser($manager, 'e2e-observer', UserRole::Observer->value);

    expect($admin->role)->toBe(UserRole::Admin);
    expect($manager->role)->toBe(UserRole::Manager);
    expect($employee->role)->toBe(UserRole::Employee);
    expect($observer->role)->toBe(UserRole::Observer);
    expect($admin->status)->toBe(UserStatus::Active);

    // Проект с участниками всех ролей и корневой папкой.
    $this->actingAs($superAdmin)
        ->post('/projects', ['name' => 'E2E проект', 'description' => 'Сквозной сценарий'])
        ->assertRedirect();

    $project = Project::query()->where('name', 'E2E проект')->firstOrFail();

    foreach ([$admin, $manager, $employee, $observer] as $participant) {
        $this->actingAs($superAdmin)
            ->post("/projects/{$project->id}/participants", ['user_id' => $participant->id])
            ->assertRedirect();
    }

    expect($project->users()->count())->toBe(4);

    $rootFolder = Folder::query()
        ->where('folderable_type', Project::class)
        ->where('folderable_id', $project->id)
        ->whereNull('parent_id')
        ->firstOrFail();

    expect($rootFolder->name)->toBe('E2E проект');

    // Доска со статусами, включая скрытые для разных ролей.
    $this->actingAs($manager)
        ->post("/projects/{$project->id}/boards", [
            'name' => 'E2E доска',
            'description' => 'Канбан',
        ])
        ->assertRedirect();

    $board = Board::query()->where('name', 'E2E доска')->firstOrFail();

    expect($board->statuses()->count())->toBe(2);

    $initial = $board->statuses()->where('is_initial', true)->firstOrFail();
    $final = $board->statuses()->where('is_final', true)->firstOrFail();

    $boardFolder = Folder::query()
        ->where('folderable_type', Board::class)
        ->where('folderable_id', $board->id)
        ->firstOrFail();

    expect($boardFolder->parent_id)->toBe($rootFolder->id);

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/statuses", [
            'name' => 'В работе',
            'color' => '#2563eb',
        ])
        ->assertRedirect();

    $inProgress = Status::query()->where('board_id', $board->id)->where('name', 'В работе')->firstOrFail();

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/statuses/{$inProgress->id}", [
            'name' => 'В работе',
            'color' => '#2563eb',
            'hidden_for' => [UserRole::Employee->value, UserRole::Observer->value],
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post("/boards/{$board->id}/statuses", [
            'name' => 'Скрытый для менеджера',
            'color' => '#9333ea',
        ])
        ->assertRedirect();

    $hiddenForManager = Status::query()
        ->where('board_id', $board->id)
        ->where('name', 'Скрытый для менеджера')
        ->firstOrFail();

    $this->actingAs($admin)
        ->put("/boards/{$board->id}/statuses/{$hiddenForManager->id}", [
            'name' => 'Скрытый для менеджера',
            'color' => '#9333ea',
            'hidden_for' => [UserRole::Manager->value],
        ])
        ->assertRedirect();

    $this->actingAs($employee)
        ->get("/boards/{$board->id}/statuses")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Statuses/Index')
            ->has('statuses', 3)
            ->where('statuses.2.id', $hiddenForManager->id)
        );

    $this->actingAs($manager)
        ->get("/boards/{$board->id}/statuses")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Statuses/Index')
            ->has('statuses', 3)
            ->where('statuses.2.id', $inProgress->id)
        );

    // Карточки task/note, drag&drop, история перемещений и сортировка.
    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Task->value,
            'title' => 'E2E задача',
            'description' => 'Описание задачи',
            'status_id' => $initial->id,
        ])
        ->assertRedirect();

    $task = Card::query()->where('title', 'E2E задача')->firstOrFail();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Note->value,
            'title' => 'E2E заметка',
            'description' => '',
            'status_id' => $initial->id,
        ])
        ->assertRedirect();

    $note = Card::query()->where('title', 'E2E заметка')->firstOrFail();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Note->value,
            'title' => 'E2E заметка 2',
            'description' => '',
            'status_id' => $initial->id,
        ])
        ->assertRedirect();

    $note2 = Card::query()->where('title', 'E2E заметка 2')->firstOrFail();

    $this->actingAs($manager)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('can_manage', true)
            ->has('statuses.0.cards', 3)
            ->where('statuses.0.cards.0.type', CardType::Task->value)
            ->where('statuses.0.cards.1.type', CardType::Note->value)
        );

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$task->id}/move", [
            'status_id' => $inProgress->id,
            'position' => 0,
        ])
        ->assertRedirect();

    $task->refresh();

    expect($task->status_id)->toBe($inProgress->id);
    expect($task->position)->toBe(0);

    $moveHistory = CardStatusHistory::query()
        ->where('card_id', $task->id)
        ->orderByDesc('id')
        ->first();

    expect($moveHistory)->not->toBeNull();
    expect($moveHistory->from_status_id)->toBe($initial->id);
    expect($moveHistory->to_status_id)->toBe($inProgress->id);
    expect($moveHistory->user_id)->toBe($manager->id);

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/reorder", [
            'status_id' => $initial->id,
            'order' => [$note2->id, $note->id],
        ])
        ->assertRedirect();

    expect($note2->fresh()->position)->toBe(0);
    expect($note->fresh()->position)->toBe(1);

    // Поля задачи, таймер и закрытие.
    $this->actingAs($manager)
        ->patch("/boards/{$board->id}/cards/{$task->id}/task", [
            'assignee_id' => $employee->id,
            'due_date' => '2026-12-31',
        ])
        ->assertRedirect();

    $task->refresh();
    expect($task->assignee_id)->toBe($employee->id);
    expect($task->due_date)->not->toBeNull();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$task->id}/task/start")
        ->assertRedirect();

    expect($task->fresh()->started_at)->not->toBeNull();

    $this->travel(30)->seconds();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$task->id}/task/close")
        ->assertRedirect();

    $task->refresh();
    expect($task->closed_at)->not->toBeNull();
    expect($task->spent_seconds)->toBe(30);
    $this->travelBack();

    // Чек-лист.
    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$task->id}/checklists", ['name' => 'E2E чек-лист'])
        ->assertRedirect();

    $checklist = Checklist::query()->where('name', 'E2E чек-лист')->firstOrFail();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards/{$task->id}/checklists/{$checklist->id}/items", [
            'text' => 'Пункт чек-листа',
        ])
        ->assertRedirect();

    $checklistItem = ChecklistItem::query()->where('checklist_id', $checklist->id)->firstOrFail();

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/cards/{$task->id}/checklists/{$checklist->id}/items/{$checklistItem->id}", [
            'is_done' => true,
        ])
        ->assertRedirect();

    expect($checklistItem->fresh()->completed_at)->not->toBeNull();
    expect($checklist->fresh()->closed_at)->not->toBeNull();

    $this->actingAs($manager)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('statuses.2.cards.0.id', $task->id)
            ->where('statuses.2.cards.0.checklists.0.progress', 100)
            ->whereType('statuses.2.cards.0.checklists.0.closed_at', 'string')
        );

    // Файлы в дереве папок проекта: подпапка, права, загрузка, коллизия имён.
    $this->actingAs($admin)
        ->post("/projects/{$project->id}/files/folders", [
            'name' => 'Документы',
            'parent_id' => $rootFolder->id,
        ])
        ->assertRedirect();

    $docsFolder = Folder::query()->where('name', 'Документы')->firstOrFail();

    $this->actingAs($admin)
        ->put("/projects/{$project->id}/files/folders/{$docsFolder->id}/permissions", [
            'permissions' => [
                UserRole::Employee->value => true,
                UserRole::Manager->value => true,
                UserRole::Observer->value => false,
            ],
        ])
        ->assertRedirect();

    expect(FolderPermission::query()->where('folder_id', $docsFolder->id)->count())->toBe(3);

    $this->actingAs($employee)
        ->post("/projects/{$project->id}/files/upload", [
            'folder_id' => $docsFolder->id,
            'file' => UploadedFile::fake()->create('e2e-doc.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect();

    $this->actingAs($employee)
        ->post("/projects/{$project->id}/files/upload", [
            'folder_id' => $docsFolder->id,
            'file' => UploadedFile::fake()->create('e2e-doc.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect();

    $firstFile = File::query()->orderBy('id')->firstOrFail();
    $duplicateFile = File::query()->orderBy('id')->skip(1)->firstOrFail();

    expect($firstFile->name)->toBe('e2e-doc.pdf');
    expect($duplicateFile->name)->toBe('e2e-doc_1.pdf');
    expect($firstFile->folder_id)->toBe($docsFolder->id);
    Storage::disk('local')->assertExists($firstFile->path);
    Storage::disk('local')->assertExists($duplicateFile->path);

    $this->actingAs($observer)
        ->get("/projects/{$project->id}/files")
        ->assertForbidden();

    $this->actingAs($observer)
        ->post("/projects/{$project->id}/files/upload", [
            'folder_id' => $docsFolder->id,
            'file' => UploadedFile::fake()->create('observer.pdf', 100, 'application/pdf'),
        ])
        ->assertForbidden();

    // Комментарий с вложением, ответ и правка с историей.
    $this->actingAs($employee)
        ->post('/comments', [
            'commentable_type' => 'card',
            'commentable_id' => $task->id,
            'body' => 'E2E комментарий с файлом',
            'file' => UploadedFile::fake()->create('comment-attach.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect();

    $comment = Comment::query()->where('body', 'E2E комментарий с файлом')->firstOrFail();
    $commentFile = File::query()->where('fileable_type', Comment::class)->firstOrFail();

    expect($commentFile->fileable_id)->toBe($comment->id);
    Storage::disk('local')->assertExists($commentFile->path);

    $commentFolder = Folder::query()->findOrFail($commentFile->folder_id);
    $cardFolder = Folder::query()->findOrFail($commentFolder->parent_id);
    $commentBoardFolder = Folder::query()->findOrFail($cardFolder->parent_id);
    $commentProjectFolder = Folder::query()->findOrFail($commentBoardFolder->parent_id);

    expect($commentFolder->name)->toBe('Комментарий #'.$comment->id);
    expect($cardFolder->name)->toBe('E2E задача #'.$task->id);
    expect($commentBoardFolder->name)->toBe('E2E доска');
    expect($commentProjectFolder->name)->toBe('E2E проект');

    $this->actingAs($manager)
        ->post('/comments', [
            'commentable_type' => 'card',
            'commentable_id' => $task->id,
            'body' => 'Ответ менеджера',
            'reply_to_id' => $comment->id,
        ])
        ->assertRedirect();

    $reply = Comment::query()->where('body', 'Ответ менеджера')->firstOrFail();
    expect($reply->reply_to_id)->toBe($comment->id);

    $this->actingAs($manager)
        ->put("/comments/{$comment->id}", ['body' => 'E2E комментарий (изменён)'])
        ->assertRedirect();

    $comment->refresh();
    expect($comment->body)->toBe('E2E комментарий (изменён)');
    expect($comment->is_edited)->toBeTrue();

    $history = CommentHistory::query()->where('comment_id', $comment->id)->firstOrFail();
    expect($history->old_body)->toBe('E2E комментарий с файлом');
    expect($history->new_body)->toBe('E2E комментарий (изменён)');

    // Заявка на удаление, решение руководителя, архив и восстановление администратором.
    $this->actingAs($employee)
        ->post("/projects/{$project->id}/files/{$firstFile->id}/deletion-request", [
            'reason' => 'Устарел',
        ])
        ->assertRedirect();

    $deletionRequest = FileDeletionRequest::query()->firstOrFail();
    expect($deletionRequest->status)->toBe(FileDeletionStatus::Pending);
    expect($deletionRequest->user_id)->toBe($employee->id);

    $this->actingAs($manager)
        ->get("/projects/{$project->id}/files")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Files/Index')
            ->has('deletion_requests', 1)
            ->where('deletion_requests.0.reason', 'Устарел')
        );

    $this->actingAs($manager)
        ->patch("/projects/{$project->id}/files/deletion-requests/{$deletionRequest->id}", [
            'status' => FileDeletionStatus::Approved->value,
        ])
        ->assertRedirect();

    $deletionRequest->refresh();
    expect($deletionRequest->status)->toBe(FileDeletionStatus::Approved);
    expect($deletionRequest->decided_by)->toBe($manager->id);
    expect($deletionRequest->decided_at)->not->toBeNull();

    $archivedFile = File::withTrashed()->findOrFail($firstFile->id);
    expect($archivedFile->is_archived)->toBeTrue();
    expect($archivedFile->deleted_at)->not->toBeNull();

    $this->actingAs($manager)
        ->get("/projects/{$project->id}/files")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Projects/Files/Index')->has('files', 2));

    $this->actingAs($manager)->get("/projects/{$project->id}/files/archive")->assertForbidden();
    $this->actingAs($employee)->get("/projects/{$project->id}/files/archive")->assertForbidden();
    $this->actingAs($observer)->get("/projects/{$project->id}/files/archive")->assertForbidden();

    $this->actingAs($admin)
        ->get("/projects/{$project->id}/files/archive")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Files/Archive')
            ->has('files', 1)
            ->where('files.0.id', $firstFile->id)
        );

    $this->actingAs($admin)
        ->patch("/projects/{$project->id}/files/archive/{$firstFile->id}/restore")
        ->assertRedirect();

    $restored = File::withTrashed()->findOrFail($firstFile->id);
    expect($restored->is_archived)->toBeFalse();
    expect($restored->deleted_at)->toBeNull();

    $this->actingAs($manager)
        ->get("/projects/{$project->id}/files")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Projects/Files/Index')->has('files', 3));

    // Настройка employees_can_manage_cards и права сотрудника/наблюдателя.
    $this->actingAs($employee)
        ->put("/boards/{$board->id}/settings", ['employees_can_manage_cards' => false])
        ->assertForbidden();

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/settings", ['employees_can_manage_cards' => false])
        ->assertRedirect();

    expect((bool) $board->fresh()->settings['employees_can_manage_cards'])->toBeFalse();

    $this->actingAs($employee)
        ->get("/boards/{$board->id}/cards")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Boards/Board')
            ->where('can_manage', false)
        );

    $this->actingAs($employee)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Note->value,
            'title' => 'Сотруднику нельзя',
            'status_id' => $initial->id,
        ])
        ->assertForbidden();

    $this->actingAs($employee)
        ->put("/boards/{$board->id}/cards/{$note->id}", [
            'type' => CardType::Note->value,
            'title' => 'Нельзя менять',
            'description' => '',
        ])
        ->assertForbidden();

    $this->actingAs($employee)
        ->delete("/boards/{$board->id}/cards/{$note->id}")
        ->assertForbidden();

    $this->actingAs($employee)
        ->post('/comments', [
            'commentable_type' => 'card',
            'commentable_id' => $task->id,
            'body' => 'Сотруднику нельзя комментировать',
        ])
        ->assertForbidden();

    $this->actingAs($employee)
        ->post('/files', [
            'fileable_type' => 'card',
            'fileable_id' => $task->id,
            'file' => UploadedFile::fake()->create('forbidden-card.pdf', 100, 'application/pdf'),
        ])
        ->assertForbidden();

    $this->actingAs($manager)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Note->value,
            'title' => 'Менеджер после запрета',
            'description' => '',
            'status_id' => $initial->id,
        ])
        ->assertRedirect();

    $managerNote = Card::query()->where('title', 'Менеджер после запрета')->firstOrFail();

    $this->actingAs($manager)
        ->put("/boards/{$board->id}/settings", ['employees_can_manage_cards' => true])
        ->assertRedirect();

    $this->actingAs($employee)
        ->post("/boards/{$board->id}/cards", [
            'type' => CardType::Note->value,
            'title' => 'Разрешено снова',
            'description' => '',
            'status_id' => $initial->id,
        ])
        ->assertRedirect();

    $employeeNote = Card::query()->where('title', 'Разрешено снова')->firstOrFail();

    expect($managerNote->status_id)->toBe($initial->id);
    expect($employeeNote->status_id)->toBe($initial->id);

    // Наблюдатель: read-only, файлы скрыты, комментарии видны без действий.
    $this->actingAs($observer)
        ->get("/projects/{$project->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Show')
            ->where('can_view_files', false)
            ->where('can_comment', false)
            ->has('files', 0)
            ->has('folders', 0)
        );

    $this->actingAs($observer)
        ->get("/projects/{$project->id}/boards/{$board->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Projects/Boards/Show')
            ->where('can_view_files', false)
            ->where('can_comment', false)
            ->has('files', 0)
            ->has('folders', 0)
        );

    $this->actingAs($observer)
        ->post("/boards/{$board->id}/statuses", ['name' => 'Нельзя', 'color' => '#111111'])
        ->assertForbidden();

    // Дашборд: сотрудник видит только свой проект и корректный счётчик видимых карточек.
    $this->actingAs($employee)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->has('projects', 1)
            ->where('projects.0.id', $project->id)
            ->where('projects.0.cards_count', 4)
        );

    $this->actingAs($observer)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->has('projects', 1)
            ->where('projects.0.id', $project->id)
        );
});
