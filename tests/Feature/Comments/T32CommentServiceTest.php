<?php

use App\Enums\UserRole;
use App\Models\Board;
use App\Models\Card;
use App\Models\Comment;
use App\Models\CommentHistory;
use App\Models\Project;
use App\Models\User;
use App\Services\CommentService;

test('comment service creates comments for card board and project', function () {
    $user = User::factory()->create();
    $service = app(CommentService::class);

    $project = Project::factory()->create();
    $board = Board::factory()->for($project)->create();
    $card = Card::factory()->for($board)->create();

    $projectComment = $service->create($project, $user, 'Комментарий к проекту');
    $boardComment = $service->create($board, $user, 'Комментарий к доске');
    $cardComment = $service->create($card, $user, 'Комментарий к карточке');

    expect($projectComment->commentable_type)->toBe(Project::class);
    expect($projectComment->commentable_id)->toBe($project->id);
    expect($boardComment->commentable_type)->toBe(Board::class);
    expect($boardComment->commentable_id)->toBe($board->id);
    expect($cardComment->commentable_type)->toBe(Card::class);
    expect($cardComment->commentable_id)->toBe($card->id);
    expect($cardComment->user_id)->toBe($user->id);
    expect($cardComment->is_edited)->toBeFalse();
    expect(Comment::query()->count())->toBe(3);
});

test('controller creates comment for card via http', function () {
    $user = User::factory()->create(['role' => UserRole::Employee]);
    $card = Card::factory()->create();

    $this->actingAs($user)
        ->post('/comments', [
            'commentable_type' => 'card',
            'commentable_id' => $card->id,
            'body' => 'HTTP-комментарий',
        ])
        ->assertRedirect();

    $comment = Comment::query()->first();

    expect($comment)->not->toBeNull();
    expect($comment->body)->toBe('HTTP-комментарий');
    expect($comment->commentable_type)->toBe(Card::class);
    expect($comment->commentable_id)->toBe($card->id);
    expect($comment->user_id)->toBe($user->id);
});

test('reply to comment persists reply_to_id', function () {
    $user = User::factory()->create(['role' => UserRole::Employee]);
    $card = Card::factory()->create();

    $parent = app(CommentService::class)->create($card, $user, 'Родительский комментарий');

    $this->actingAs($user)
        ->post('/comments', [
            'commentable_type' => 'card',
            'commentable_id' => $card->id,
            'body' => 'Ответ',
            'reply_to_id' => $parent->id,
        ])
        ->assertRedirect();

    $reply = Comment::query()->where('body', 'Ответ')->first();

    expect($reply)->not->toBeNull();
    expect($reply->reply_to_id)->toBe($parent->id);
});

test('reply to comment from another entity is rejected', function () {
    $user = User::factory()->create(['role' => UserRole::Employee]);
    $firstCard = Card::factory()->create();
    $secondCard = Card::factory()->create();

    $parent = app(CommentService::class)->create($firstCard, $user, 'Первый');

    $this->actingAs($user)
        ->from('/')
        ->post('/comments', [
            'commentable_type' => 'card',
            'commentable_id' => $secondCard->id,
            'body' => 'Чужой ответ',
            'reply_to_id' => $parent->id,
        ])
        ->assertRedirect('/')
        ->assertSessionHasErrors('reply_to_id');
});

test('comment update sets is_edited and writes history', function () {
    $user = User::factory()->create(['role' => UserRole::Employee]);
    $card = Card::factory()->create();
    $service = app(CommentService::class);

    $comment = $service->create($card, $user, 'Старый текст');
    $updated = $service->update($comment, 'Новый текст');

    expect($updated->body)->toBe('Новый текст');
    expect($updated->is_edited)->toBeTrue();

    $history = CommentHistory::query()->where('comment_id', $comment->id)->first();

    expect($history)->not->toBeNull();
    expect($history->old_body)->toBe('Старый текст');
    expect($history->new_body)->toBe('Новый текст');
    expect($history->changed_at)->not->toBeNull();
});

test('comment update via http writes history', function () {
    $user = User::factory()->create(['role' => UserRole::Employee]);
    $card = Card::factory()->create();

    $comment = app(CommentService::class)->create($card, $user, 'До правки');

    $this->actingAs($user)
        ->put("/comments/{$comment->id}", ['body' => 'После правки'])
        ->assertRedirect();

    expect($comment->fresh()->body)->toBe('После правки');
    expect($comment->fresh()->is_edited)->toBeTrue();
    expect(CommentHistory::query()->where('comment_id', $comment->id)->count())->toBe(1);
});

test('observer cannot create comment', function () {
    $observer = User::factory()->create(['role' => UserRole::Observer]);
    $card = Card::factory()->create();

    $this->actingAs($observer)
        ->post('/comments', [
            'commentable_type' => 'card',
            'commentable_id' => $card->id,
            'body' => 'Нельзя',
        ])
        ->assertForbidden();

    expect(Comment::query()->count())->toBe(0);
});

test('comment can be deleted by author or higher role but not by peer', function () {
    $author = User::factory()->create(['role' => UserRole::Employee]);
    $peer = User::factory()->create(['role' => UserRole::Employee]);
    $manager = User::factory()->create(['role' => UserRole::Manager]);
    $observer = User::factory()->create(['role' => UserRole::Observer]);
    $card = Card::factory()->create();
    $service = app(CommentService::class);

    $authorComment = $service->create($card, $author, 'Автор удаляет');
    $this->actingAs($author)
        ->delete("/comments/{$authorComment->id}")
        ->assertRedirect();
    expect(Comment::query()->find($authorComment->id))->toBeNull();

    $managedComment = $service->create($card, $author, 'Менеджер удаляет');
    $this->actingAs($manager)
        ->delete("/comments/{$managedComment->id}")
        ->assertRedirect();
    expect(Comment::query()->find($managedComment->id))->toBeNull();

    $protectedComment = $service->create($card, $author, 'Коллега не может');
    $this->actingAs($peer)
        ->delete("/comments/{$protectedComment->id}")
        ->assertForbidden();
    expect(Comment::query()->find($protectedComment->id))->not->toBeNull();

    $this->actingAs($observer)
        ->delete("/comments/{$protectedComment->id}")
        ->assertForbidden();
    expect(Comment::query()->find($protectedComment->id))->not->toBeNull();
});
