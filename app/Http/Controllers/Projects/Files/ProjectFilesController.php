<?php

namespace App\Http\Controllers\Projects\Files;

use App\Enums\FileDeletionStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Projects\Files\StoreDeletionRequest;
use App\Http\Requests\Projects\Files\StoreFolderRequest;
use App\Http\Requests\Projects\Files\UpdateDeletionRequest;
use App\Http\Requests\Projects\Files\UpdateFolderPermissionsRequest;
use App\Http\Requests\Projects\Files\UpdateFolderRequest;
use App\Http\Requests\Projects\Files\UploadProjectFileRequest;
use App\Models\File;
use App\Models\FileDeletionRequest;
use App\Models\Folder;
use App\Models\FolderPermission;
use App\Models\Project;
use App\Models\User;
use App\Services\FileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ProjectFilesController extends Controller
{
    public function __construct(private readonly FileService $fileService) {}

    public function index(Request $request, Project $project): Response
    {
        Gate::authorize('viewAny', [Folder::class, $project]);

        $actor = $request->user();
        $folderRows = [];
        $root = $this->rootFolder($project);

        if ($root !== null) {
            $this->collectFolders($root, 0, $actor, $folderRows);
        }

        $folderNames = collect($folderRows)->pluck('name', 'id');
        $folderIds = array_column($folderRows, 'id');

        $files = File::query()
            ->with('uploader')
            ->whereIn('folder_id', $folderIds)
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
                'can_request_deletion' => Gate::forUser($actor)->allows('requestDeletion', [Folder::class, $file]),
                'can_delete' => Gate::forUser($actor)->allows('deleteFile', [Folder::class, $file]),
            ])
            ->all();

        $canManageRequests = Gate::forUser($actor)->allows('manageDeletionRequests', [Folder::class, $project]);
        $deletionRequests = [];

        if ($canManageRequests) {
            $deletionRequests = FileDeletionRequest::query()
                ->whereHas('file', fn ($query) => $query
                    ->withTrashed()
                    ->whereIn('folder_id', $folderIds === [] ? [0] : $folderIds))
                ->with(['user', 'file', 'decidedBy'])
                ->orderBy('id')
                ->get()
                ->map(fn (FileDeletionRequest $requestItem): array => [
                    'id' => $requestItem->id,
                    'file_id' => $requestItem->file_id,
                    'file_name' => $requestItem->file?->name ?? '',
                    'user_name' => $this->userName($requestItem->user),
                    'reason' => $requestItem->reason,
                    'status' => $requestItem->status->value,
                    'status_label' => __('files.deletion_status_'.$requestItem->status->value),
                    'decided_by_name' => $requestItem->decidedBy ? $this->userName($requestItem->decidedBy) : null,
                    'decided_at' => $requestItem->decided_at?->toISOString(),
                    'can_decide' => $requestItem->status === FileDeletionStatus::Pending,
                ])
                ->all();
        }

        $roles = collect(UserRole::cases())
            ->map(fn (UserRole $role): array => [
                'value' => $role->value,
                'label' => __('common.role_'.$role->value),
            ])
            ->all();

        return Inertia::render('Projects/Files/Index', [
            'project' => [
                'id' => $project->id,
                'name' => $project->name,
            ],
            'folders' => $folderRows,
            'files' => $files,
            'roles' => $roles,
            'deletion_requests' => $deletionRequests,
            'can_manage_folders' => Gate::forUser($actor)->allows('create', [Folder::class, $project]),
            'can_manage_requests' => $canManageRequests,
            'can_view_archive' => Gate::forUser($actor)->allows('viewArchive', File::class),
        ]);
    }

    public function storeFolder(StoreFolderRequest $request, Project $project): RedirectResponse
    {
        Gate::authorize('create', [Folder::class, $project]);

        $validated = $request->validated();
        $root = $this->rootFolder($project);

        abort_if($root === null, 404);

        $parent = $root;

        if (! empty($validated['parent_id'])) {
            $parent = Folder::query()->findOrFail((int) $validated['parent_id']);
            abort_unless($this->folderBelongsToProject($parent, $project), 404);
        }

        Folder::query()->create([
            'folderable_type' => Project::class,
            'folderable_id' => $project->id,
            'parent_id' => $parent->id,
            'name' => $validated['name'],
        ]);

        return back()->with('success', __('files.folder_created'));
    }

    public function updateFolder(UpdateFolderRequest $request, Project $project, Folder $folder): RedirectResponse
    {
        abort_unless($this->folderBelongsToProject($folder, $project), 404);

        Gate::authorize('update', $folder);

        $folder->forceFill(['name' => $request->validated('name')])->save();

        return back()->with('success', __('files.folder_renamed'));
    }

    public function updateFolderPermissions(
        UpdateFolderPermissionsRequest $request,
        Project $project,
        Folder $folder,
    ): RedirectResponse {
        abort_unless($this->folderBelongsToProject($folder, $project), 404);

        Gate::authorize('managePermissions', $folder);

        /** @var array<string, mixed> $permissions */
        $permissions = $request->validated('permissions');

        DB::transaction(function () use ($folder, $permissions): void {
            FolderPermission::query()->where('folder_id', $folder->id)->delete();

            foreach ($permissions as $roleValue => $canUpload) {
                $role = UserRole::tryFrom((string) $roleValue);

                if ($role === null) {
                    continue;
                }

                FolderPermission::query()->create([
                    'folder_id' => $folder->id,
                    'role' => $role,
                    'can_upload' => (bool) $canUpload,
                ]);
            }
        });

        return back()->with('success', __('files.permissions_updated'));
    }

    public function upload(UploadProjectFileRequest $request, Project $project): RedirectResponse
    {
        $validated = $request->validated();
        $folder = Folder::query()->findOrFail((int) $validated['folder_id']);

        abort_unless($this->folderBelongsToProject($folder, $project), 404);

        Gate::authorize('upload', $folder);

        $this->fileService->attach($project, $request->file('file'), $folder);

        return back()->with('success', __('files.uploaded'));
    }

    public function storeDeletionRequest(
        StoreDeletionRequest $request,
        Project $project,
        File $file,
    ): RedirectResponse {
        abort_unless($this->fileBelongsToProject($file, $project), 404);

        Gate::authorize('requestDeletion', [Folder::class, $file]);

        FileDeletionRequest::query()->create([
            'file_id' => $file->id,
            'user_id' => $request->user()->id,
            'reason' => $request->validated('reason'),
            'status' => FileDeletionStatus::Pending,
        ]);

        return back()->with('success', __('files.deletion_requested'));
    }

    public function updateDeletionRequest(
        UpdateDeletionRequest $request,
        Project $project,
        FileDeletionRequest $deletionRequest,
    ): RedirectResponse {
        $file = $deletionRequest->file()->withTrashed()->first();

        abort_if($file === null || ! $this->fileBelongsToProject($file, $project), 404);

        Gate::authorize('manageDeletionRequests', [Folder::class, $project]);

        $status = FileDeletionStatus::from($request->validated('status'));

        $deletionRequest->forceFill([
            'status' => $status,
            'decided_by' => $request->user()->id,
            'decided_at' => now(),
        ])->save();

        if ($status === FileDeletionStatus::Approved) {
            $this->archiveFile($file);
        }

        return back()->with('success', __('files.deletion_processed'));
    }

    public function destroyFile(Request $request, Project $project, File $file): RedirectResponse
    {
        abort_unless($this->fileBelongsToProject($file, $project), 404);

        Gate::authorize('deleteFile', [Folder::class, $file]);

        $this->archiveFile($file);

        return back()->with('success', __('files.file_archived'));
    }

    /**
     * @param  array<int, array<string, mixed>>  $result
     */
    private function collectFolders(Folder $folder, int $depth, User $actor, array &$result): void
    {
        $storedPermissions = FolderPermission::query()
            ->where('folder_id', $folder->id)
            ->get()
            ->keyBy(fn (FolderPermission $permission): string => $permission->role->value);

        $permissions = collect(UserRole::cases())
            ->map(fn (UserRole $role): array => [
                'role' => $role->value,
                'role_label' => __('common.role_'.$role->value),
                'can_upload' => (bool) ($storedPermissions[$role->value]->can_upload ?? false),
            ])
            ->all();

        $result[] = [
            'id' => $folder->id,
            'name' => $folder->name,
            'parent_id' => $folder->parent_id,
            'depth' => $depth,
            'permissions' => $permissions,
            'can_upload' => Gate::forUser($actor)->allows('upload', $folder),
            'can_manage' => Gate::forUser($actor)->allows('update', $folder),
        ];

        $children = Folder::query()
            ->where('parent_id', $folder->id)
            ->orderBy('id')
            ->get();

        foreach ($children as $child) {
            $this->collectFolders($child, $depth + 1, $actor, $result);
        }
    }

    private function rootFolder(Project $project): ?Folder
    {
        return Folder::query()
            ->where('folderable_type', Project::class)
            ->where('folderable_id', $project->id)
            ->whereNull('parent_id')
            ->orderBy('id')
            ->first();
    }

    private function folderBelongsToProject(Folder $folder, Project $project): bool
    {
        $root = $this->rootFolder($project);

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

    private function fileBelongsToProject(File $file, Project $project): bool
    {
        if ($file->folder_id !== null) {
            $folder = Folder::query()->find($file->folder_id);

            if ($folder !== null) {
                return $this->folderBelongsToProject($folder, $project);
            }
        }

        return $file->fileable_type === Project::class && $file->fileable_id === $project->id;
    }

    private function archiveFile(File $file): void
    {
        $file->forceFill(['is_archived' => true])->save();

        if (! $file->trashed()) {
            $file->delete();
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
