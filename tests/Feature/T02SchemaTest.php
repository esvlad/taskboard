<?php

use App\Enums\CardType;
use App\Enums\FileDeletionStatus;
use App\Enums\UserRole;
use App\Models\Board;
use App\Models\Card;
use App\Models\Checklist;
use App\Models\Comment;
use App\Models\CommentHistory;
use App\Models\File;
use App\Models\Project;
use App\Models\Status;
use Illuminate\Support\Facades\Schema;

test('all contract tables and key columns exist', function () {
    $schema = [
        'users' => ['id', 'login', 'password', 'last_name', 'first_name', 'patronymic', 'contact', 'role', 'status', 'registered_at', 'last_login_at', 'last_seen_at'],
        'projects' => ['id', 'name', 'description', 'created_by'],
        'project_user' => ['project_id', 'user_id'],
        'folders' => ['id', 'folderable_type', 'folderable_id', 'parent_id', 'name'],
        'folder_permissions' => ['id', 'folder_id', 'role', 'can_upload'],
        'files' => ['id', 'name', 'original_name', 'path', 'fileable_type', 'fileable_id', 'folder_id', 'uploaded_by', 'is_archived', 'deleted_at', 'created_at'],
        'file_deletion_requests' => ['id', 'file_id', 'user_id', 'reason', 'status', 'decided_by', 'decided_at'],
        'boards' => ['id', 'project_id', 'name', 'description', 'settings'],
        'statuses' => ['id', 'board_id', 'name', 'color', 'position', 'is_initial', 'is_final', 'hidden_for'],
        'cards' => ['id', 'board_id', 'status_id', 'type', 'title', 'description', 'assignee_id', 'due_date', 'started_at', 'closed_at', 'spent_seconds', 'created_by', 'position'],
        'card_status_history' => ['id', 'card_id', 'from_status_id', 'to_status_id', 'user_id', 'changed_at'],
        'checklists' => ['id', 'card_id', 'name', 'created_at', 'closed_at'],
        'checklist_items' => ['id', 'checklist_id', 'text', 'is_done', 'created_at', 'completed_at'],
        'comments' => ['id', 'user_id', 'reply_to_id', 'commentable_type', 'commentable_id', 'body', 'is_edited', 'created_at', 'updated_at'],
        'comment_histories' => ['id', 'comment_id', 'old_body', 'new_body', 'changed_at'],
    ];

    foreach ($schema as $table => $columns) {
        expect(Schema::hasTable($table))->toBeTrue("Таблица {$table} отсутствует");

        foreach ($columns as $column) {
            expect(Schema::hasColumn($table, $column))->toBeTrue("Колонка {$table}.{$column} отсутствует");
        }
    }
});

test('project has boards', function () {
    $project = Project::factory()->create();
    Board::factory()->count(2)->for($project)->create();

    expect($project->boards()->count())->toBe(2);
});

test('board has statuses ordered by position', function () {
    $board = Board::factory()->create();
    Status::factory()->for($board)->create(['name' => 'В работе', 'position' => 5]);

    expect($board->statuses()->count())->toBe(3);
    expect($board->statuses()->pluck('position')->all())->toBe([0, 1, 5]);
});

test('card has checklists with items', function () {
    $card = Card::factory()->create();
    $checklist = Checklist::factory()->for($card)->create();
    $checklist->items()->createMany([
        ['text' => 'Пункт 1', 'is_done' => false, 'created_at' => now()],
        ['text' => 'Пункт 2', 'is_done' => true, 'created_at' => now(), 'completed_at' => now()],
    ]);

    expect($card->checklists()->count())->toBe(1);
    expect($card->checklists()->first()->items()->count())->toBe(2);
});

test('comment has histories', function () {
    $comment = Comment::factory()->create();
    CommentHistory::factory()->count(2)->for($comment)->create();

    expect($comment->histories()->count())->toBe(2);
});

test('files attach polymorphically to project board card and comment', function () {
    $project = Project::factory()->create();
    $board = Board::factory()->create();
    $card = Card::factory()->create();
    $comment = Comment::factory()->create();

    $files = [
        File::factory()->for($project, 'fileable')->create(),
        File::factory()->for($board, 'fileable')->create(),
        File::factory()->for($card, 'fileable')->create(),
        File::factory()->for($comment, 'fileable')->create(),
    ];

    expect($files[0]->fileable)->toBeInstanceOf(Project::class);
    expect($files[1]->fileable)->toBeInstanceOf(Board::class);
    expect($files[2]->fileable)->toBeInstanceOf(Card::class);
    expect($files[3]->fileable)->toBeInstanceOf(Comment::class);
});

test('board factory creates exactly one initial and one final status', function () {
    $board = Board::factory()->create();

    expect($board->statuses()->where('is_initial', true)->count())->toBe(1);
    expect($board->statuses()->where('is_final', true)->count())->toBe(1);
    expect($board->statuses()->count())->toBe(2);
});

test('enum casts and json fields work', function () {
    $board = Board::factory()->create();
    $status = $board->statuses()->where('is_initial', true)->first();
    $status->update(['hidden_for' => [UserRole::Observer->value]]);
    $card = Card::factory()->for($board)->create(['type' => CardType::Note]);

    expect($board->fresh()->settings)->toHaveKey('employees_can_manage_cards');
    expect($status->fresh()->hidden_for)->toBe(['observer']);
    expect($card->type)->toBe(CardType::Note);
    expect(FileDeletionStatus::Approved->value)->toBe('approved');
});
