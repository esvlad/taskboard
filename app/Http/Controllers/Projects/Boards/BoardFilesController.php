<?php

namespace App\Http\Controllers\Projects\Boards;

use App\Http\Controllers\Controller;
use App\Http\Requests\Projects\Boards\UploadBoardFileRequest;
use App\Models\Board;
use App\Models\File;
use App\Models\Folder;
use App\Models\Project;
use App\Models\User;
use App\Services\FileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class BoardFilesController extends Controller
{
    public function __construct(private readonly FileService $fileService) {}

    public function index(Request $request, Project $project, Board $board): Response
    {
        $this->ensureBoardBelongsToProject($board, $project);

        Gate::authorize('viewAny', [Folder::class, $board]);

        $actor = $request->user();
        $boardFolder = $this->boardFolder($board);
        $folderRows = [];

        if ($boardFolder !== null) {
            $this->collectFolders($boardFolder, 0, $actor, $folderRows);
        }

        $folderNames = collect($folderRows)->pluck('name', 'id');
        $folderIds = array_column($folderRows, 'id');

        $files = File::query()
            ->with('uploader')
            ->whereIn('folder_id', $folderIds === [] ? [0] : $folderIds)
            ->where('is_archived', false)
            ->orderBy('id')
            ->get()
            ->map(fn (File $file): array => [
                'id' => $file->id,
                'name' => $file->name,
                'original_name' => $file->original_name,
                'folder_id' => $file->folder_id,
                'folder_name' => $folderNames[$file->folder_id] ?? '',
                'uploaded_by_name' => $this->userName($file->uploader),
                'created_at' => $file->created_at?->toISOString(),
            ])
            ->all();

        return Inertia::render('Projects/Boards/Files/Index', [
            'project' => [
                'id' => $project->id,
                'name' => $project->name,
            ],
            'board' => [
                'id' => $board->id,
                'name' => $board->name,
            ],
            'folders' => $folderRows,
            'files' => $files,
        ]);
    }

    public function upload(UploadBoardFileRequest $request, Project $project, Board $board): RedirectResponse
    {
        $this->ensureBoardBelongsToProject($board, $project);

        $validated = $request->validated();
        $folder = Folder::query()->findOrFail((int) $validated['folder_id']);

        abort_unless($this->folderBelongsToBoard($folder, $board), 404);

        Gate::authorize('upload', $folder);

        $this->fileService->attach($board, $request->file('file'), $folder);

        return back()->with('success', __('files.uploaded'));
    }

    private function ensureBoardBelongsToProject(Board $board, Project $project): void
    {
        abort_unless($board->project_id === $project->id, 404);
    }

    private function boardFolder(Board $board): ?Folder
    {
        return Folder::query()
            ->where('folderable_type', Board::class)
            ->where('folderable_id', $board->id)
            ->orderBy('id')
            ->first();
    }

    private function folderBelongsToBoard(Folder $folder, Board $board): bool
    {
        $root = $this->boardFolder($board);

        if ($root === null) {
            return false;
        }

        $current = $folder;
        $steps = 0;

        while ($current !== null && $steps < 100) {
            if ($current->id === $root->id) {
                return true;
            }

            $current = $current->parent_id !== null
                ? Folder::query()->find($current->parent_id)
                : null;

            $steps++;
        }

        return false;
    }

    /**
     * @param  array<int, array<string, mixed>>  $result
     */
    private function collectFolders(Folder $folder, int $depth, User $actor, array &$result): void
    {
        $result[] = [
            'id' => $folder->id,
            'name' => $folder->name,
            'parent_id' => $folder->parent_id,
            'depth' => $depth,
            'can_upload' => Gate::forUser($actor)->allows('upload', $folder),
        ];

        foreach (Folder::query()->where('parent_id', $folder->id)->orderBy('id')->get() as $child) {
            $this->collectFolders($child, $depth + 1, $actor, $result);
        }
    }

    private function userName(?User $user): string
    {
        if ($user === null) {
            return '';
        }

        return trim($user->last_name.' '.$user->first_name.' '.$user->patronymic);
    }
}
