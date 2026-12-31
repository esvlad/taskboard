<?php

namespace App\Http\Controllers\Files;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Files\UploadFileRequest;
use App\Models\Board;
use App\Models\Card;
use App\Models\Comment;
use App\Models\Project;
use App\Services\FileService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class FileController extends Controller
{
    /**
     * @var array<string, class-string<Model>>
     */
    private const TYPES = [
        'project' => Project::class,
        'board' => Board::class,
        'card' => Card::class,
        'comment' => Comment::class,
    ];

    public function __construct(private readonly FileService $fileService) {}

    public function store(UploadFileRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $modelClass = self::TYPES[$validated['fileable_type']];

        /** @var Model $fileable */
        $fileable = $modelClass::query()->findOrFail((int) $validated['fileable_id']);

        abort_if(
            $request->user()->role === UserRole::Observer,
            403,
            'Наблюдателю загрузка файлов запрещена',
        );

        if ($fileable instanceof Card) {
            Gate::authorize('update', $fileable);
        } elseif ($fileable instanceof Comment && $fileable->commentable instanceof Card) {
            Gate::authorize('update', $fileable->commentable);
        }

        $file = $this->fileService->attach($fileable, $request->file('file'));

        if ($request->expectsJson()) {
            return response()->json([
                'file' => [
                    'id' => $file->id,
                    'name' => $file->name,
                    'original_name' => $file->original_name,
                    'path' => $file->path,
                    'folder_id' => $file->folder_id,
                ],
            ], 201);
        }

        return back()->with('success', 'Файл загружен');
    }
}
