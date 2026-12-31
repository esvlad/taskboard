<?php

namespace App\Http\Controllers\Projects\Files;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Folder;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ArchiveController extends Controller
{
    public function index(Request $request, Project $project): Response
    {
        Gate::authorize('viewArchive', File::class);

        $folderIds = $this->projectFolderIds($project);
        $folderNames = $folderIds === []
            ? collect()
            : Folder::query()->whereIn('id', $folderIds)->pluck('name', 'id');

        $files = File::query()
            ->withTrashed()
            ->with('uploader')
            ->whereIn('folder_id', $folderIds === [] ? [0] : $folderIds)
            ->where('is_archived', true)
            ->orderByDesc('deleted_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (File $file): array => [
                'id' => $file->id,
                'name' => $file->name,
                'original_name' => $file->original_name,
                'is_archived' => $file->is_archived,
                'folder_id' => $file->folder_id,
                'folder_name' => $folderNames[$file->folder_id] ?? '',
                'uploaded_by_name' => $this->userName($file->uploader),
                'created_at' => $file->created_at?->toISOString(),
                'deleted_at' => $file->deleted_at?->toISOString(),
            ])
            ->all();

        return Inertia::render('Projects/Files/Archive', [
            'project' => [
                'id' => $project->id,
                'name' => $project->name,
            ],
            'files' => $files,
        ]);
    }

    public function restore(Request $request, Project $project, int $file): RedirectResponse
    {
        $fileModel = File::query()->withTrashed()->findOrFail($file);

        $folderIds = $this->projectFolderIds($project);

        abort_unless(
            $fileModel->folder_id !== null && in_array($fileModel->folder_id, $folderIds, true),
            404,
        );

        Gate::authorize('restore', $fileModel);

        $fileModel->forceFill(['is_archived' => false])->save();

        if ($fileModel->trashed()) {
            $fileModel->restore();
        }

        return back()->with('success', __('files.archive_restored'));
    }

    /**
     * @return array<int, int>
     */
    private function projectFolderIds(Project $project): array
    {
        $root = Folder::query()
            ->where('folderable_type', Project::class)
            ->where('folderable_id', $project->id)
            ->whereNull('parent_id')
            ->orderBy('id')
            ->first();

        if ($root === null) {
            return [];
        }

        $ids = [];
        $stack = [$root->id];

        while ($stack !== []) {
            $current = (int) array_pop($stack);
            $ids[] = $current;

            $children = Folder::query()
                ->where('parent_id', $current)
                ->pluck('id');

            foreach ($children as $childId) {
                $stack[] = (int) $childId;
            }
        }

        return $ids;
    }

    private function userName(?User $user): string
    {
        if ($user === null) {
            return '';
        }

        return trim($user->last_name.' '.$user->first_name.' '.$user->patronymic);
    }
}
