<?php

namespace App\Http\Controllers\Comments;

use App\Http\Controllers\Controller;
use App\Http\Requests\Comments\StoreCommentRequest;
use App\Http\Requests\Comments\UpdateCommentRequest;
use App\Models\Board;
use App\Models\Card;
use App\Models\Comment;
use App\Models\Project;
use App\Models\User;
use App\Services\CommentService;
use App\Services\FileService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class CommentsController extends Controller
{
    /**
     * @var array<string, class-string<Model>>
     */
    private const TYPES = [
        'card' => Card::class,
        'board' => Board::class,
        'project' => Project::class,
    ];

    public function __construct(
        private readonly CommentService $commentService,
        private readonly FileService $fileService,
    ) {}

    public function store(StoreCommentRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $modelClass = self::TYPES[$validated['commentable_type']];

        /** @var Model $commentable */
        $commentable = $modelClass::query()->findOrFail((int) $validated['commentable_id']);

        Gate::authorize('create', Comment::class);

        if ($commentable instanceof Card) {
            Gate::authorize('update', $commentable);
        }

        $replyTo = isset($validated['reply_to_id']) ? (int) $validated['reply_to_id'] : null;

        if ($replyTo !== null) {
            $parent = Comment::query()->findOrFail($replyTo);

            if ($parent->commentable_type !== $commentable::class
                || $parent->commentable_id !== $commentable->getKey()) {
                throw ValidationException::withMessages([
                    'reply_to_id' => ['Комментарий для ответа относится к другой сущности'],
                ]);
            }
        }

        $comment = $this->commentService->create($commentable, $request->user(), $validated['body'], $replyTo);

        if ($request->hasFile('file')) {
            $this->fileService->attach($comment, $request->file('file'));
        }

        if ($request->expectsJson()) {
            return response()->json(['comment' => $this->serialize($comment)], 201);
        }

        return back()->with('success', 'Комментарий добавлен');
    }

    public function update(UpdateCommentRequest $request, Comment $comment): RedirectResponse|JsonResponse
    {
        Gate::authorize('update', $comment);

        abort_unless(
            $this->canModify($request->user(), $comment),
            403,
            'Нет прав на изменение комментария',
        );

        $this->authorizeCardRights($comment);

        $comment = $this->commentService->update($comment, $request->validated('body'));

        if ($request->expectsJson()) {
            return response()->json(['comment' => $this->serialize($comment)]);
        }

        return back()->with('success', 'Комментарий изменён');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse|JsonResponse
    {
        Gate::authorize('delete', $comment);

        abort_unless(
            $this->canModify($request->user(), $comment),
            403,
            'Нет прав на удаление комментария',
        );

        $this->authorizeCardRights($comment);

        $this->commentService->delete($comment);

        if ($request->expectsJson()) {
            return response()->json(['deleted' => true]);
        }

        return back()->with('success', 'Комментарий удалён');
    }

    private function authorizeCardRights(Comment $comment): void
    {
        $commentable = $comment->commentable;

        if ($commentable instanceof Card) {
            Gate::authorize('update', $commentable);
        }
    }

    /**
     * Автор или пользователь с вышестоящей ролью.
     */
    private function canModify(User $actor, Comment $comment): bool
    {
        if ($actor->id === $comment->user_id) {
            return true;
        }

        $author = $comment->user;

        return $author !== null && $actor->role->canManage($author->role);
    }

    /**
     * @return array<string, mixed>
     */
    private function serialize(Comment $comment): array
    {
        $author = $comment->user;

        return [
            'id' => $comment->id,
            'body' => $comment->body,
            'user_id' => $comment->user_id,
            'user_name' => $author
                ? trim($author->last_name.' '.$author->first_name.' '.$author->patronymic)
                : '',
            'reply_to_id' => $comment->reply_to_id,
            'commentable_type' => $comment->commentable_type,
            'commentable_id' => $comment->commentable_id,
            'is_edited' => $comment->is_edited,
            'created_at' => $comment->created_at?->toISOString(),
            'updated_at' => $comment->updated_at?->toISOString(),
        ];
    }
}
