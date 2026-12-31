<?php

namespace App\Services;

use App\Models\Comment;
use App\Models\CommentHistory;
use Illuminate\Database\Eloquent\Model;

class CommentService
{
    /**
     * Создаёт полиморфный комментарий (card/board/project) с возможным ответом.
     */
    public function create(Model $commentable, $user, string $body, ?int $replyTo = null): Comment
    {
        return Comment::query()->create([
            'user_id' => $user->getKey(),
            'reply_to_id' => $replyTo,
            'commentable_type' => $commentable::class,
            'commentable_id' => $commentable->getKey(),
            'body' => $body,
            'is_edited' => false,
        ]);
    }

    /**
     * Обновляет текст комментария и пишет запись в историю правок.
     */
    public function update(Comment $comment, string $body): Comment
    {
        $oldBody = $comment->body;

        $comment->forceFill([
            'body' => $body,
            'is_edited' => true,
        ])->save();

        CommentHistory::query()->create([
            'comment_id' => $comment->id,
            'old_body' => $oldBody,
            'new_body' => $body,
            'changed_at' => now(),
        ]);

        return $comment->refresh();
    }

    public function delete(Comment $comment): void
    {
        $comment->delete();
    }
}
