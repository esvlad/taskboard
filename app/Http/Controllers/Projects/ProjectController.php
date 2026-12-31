<?php

namespace App\Http\Controllers\Projects;

use App\Http\Controllers\Controller;
use App\Http\Requests\Projects\AddParticipantRequest;
use App\Http\Requests\Projects\StoreProjectRequest;
use App\Http\Requests\Projects\UpdateProjectRequest;
use App\Models\Board;
use App\Models\Comment;
use App\Models\File;
use App\Models\Folder;
use App\Models\Project;
use App\Models\User;
use App\Services\FileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Project::class);

        $actor = $request->user();

        $projects = Project::query()
            ->with('creator')
            ->orderBy('id')
            ->get()
            ->map(fn (Project $project): array => [
                'id' => $project->id,
                'name' => $project->name,
                'description' => $project->description,
                'created_by_name' => $project->creator
                    ? trim($project->creator->last_name.' '.$project->creator->first_name.' '.$project->creator->patronymic)
                    : '',
                'can_edit' => $actor->can('update', $project),
            ])
            ->all();

        return Inertia::render('Projects/Index', [
            'projects' => $projects,
            'can_create' => $actor->can('create', Project::class),
        ]);
    }

    public function store(StoreProjectRequest $request, FileService $fileService): RedirectResponse
    {
        $validated = $request->validated();
        $uploadedFiles = $request->file('files') ?? [];

        if (! is_array($uploadedFiles)) {
            $uploadedFiles = [$uploadedFiles];
        }

        $project = DB::transaction(function () use ($validated, $request, $uploadedFiles, $fileService): Project {
            $project = Project::query()->create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? '',
                'created_by' => $request->user()->id,
            ]);

            Folder::query()->create([
                'folderable_type' => Project::class,
                'folderable_id' => $project->id,
                'parent_id' => null,
                'name' => $project->name,
            ]);

            foreach ($uploadedFiles as $file) {
                $fileService->attach($project, $file);
            }

            return $project;
        });

        return redirect()
            ->route('projects.show', $project)
            ->with('success', __('projects.created'));
    }

    public function show(Request $request, Project $project): Response
    {
        Gate::authorize('view', $project);

        $actor = $request->user();
        $project->load('creator');

        $participants = $project->users()
            ->orderBy('users.id')
            ->get()
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'login' => $user->login,
                'full_name' => trim($user->last_name.' '.$user->first_name.' '.$user->patronymic),
                'role' => $user->role->value,
                'role_label' => __('common.role_'.$user->role->value),
                'can_remove' => Gate::forUser($actor)->allows('removeParticipant', [$project, $user]),
            ])
            ->all();

        $availableUsers = [];

        if (Gate::forUser($actor)->allows('manageParticipants', $project)) {
            $participantIds = $project->users()->pluck('users.id')->all();

            $availableUsers = User::query()
                ->orderBy('id')
                ->get()
                ->filter(fn (User $user): bool => ! in_array($user->id, $participantIds, true)
                    && Gate::forUser($actor)->allows('addParticipant', [$project, $user]))
                ->map(fn (User $user): array => [
                    'id' => $user->id,
                    'login' => $user->login,
                    'full_name' => trim($user->last_name.' '.$user->first_name.' '.$user->patronymic),
                    'role' => $user->role->value,
                    'role_label' => __('common.role_'.$user->role->value),
                ])
                ->values()
                ->all();
        }

        $canViewFiles = Gate::forUser($actor)->allows('viewAny', [Folder::class, $project]);

        $files = [];
        $folders = [];

        if ($canViewFiles) {
            $files = File::query()
                ->with('uploader')
                ->where('fileable_type', Project::class)
                ->where('fileable_id', $project->id)
                ->where('is_archived', false)
                ->orderBy('id')
                ->get()
                ->map(fn (File $file): array => [
                    'id' => $file->id,
                    'name' => $file->name,
                    'original_name' => $file->original_name,
                    'folder_id' => $file->folder_id,
                    'created_at' => $file->created_at?->toISOString(),
                    'uploaded_by_name' => $file->uploader
                        ? trim($file->uploader->last_name.' '.$file->uploader->first_name.' '.$file->uploader->patronymic)
                        : '',
                ])
                ->all();

            $rootFolder = Folder::query()
                ->where('folderable_type', Project::class)
                ->where('folderable_id', $project->id)
                ->whereNull('parent_id')
                ->orderBy('id')
                ->first();

            if ($rootFolder !== null) {
                $this->collectFoldersFlat($rootFolder, 0, $folders);
            }
        }

        return Inertia::render('Projects/Show', [
            'project' => [
                'id' => $project->id,
                'name' => $project->name,
                'description' => $project->description,
                'created_by_name' => $project->creator
                    ? trim($project->creator->last_name.' '.$project->creator->first_name.' '.$project->creator->patronymic)
                    : '',
                'participants' => $participants,
            ],
            'available_users' => $availableUsers,
            'can_edit' => $actor->can('update', $project),
            'can_manage_participants' => Gate::forUser($actor)->allows('manageParticipants', $project),
            'can_view_files' => $canViewFiles,
            'can_comment' => Gate::forUser($actor)->allows('create', Comment::class),
            'can_attach' => $canViewFiles,
            'comments' => $this->mapComments($project->id),
            'files' => $files,
            'folders' => $folders,
            'boards' => $project->boards()
                ->orderBy('id')
                ->get()
                ->map(fn (Board $board): array => [
                    'id' => $board->id,
                    'name' => $board->name,
                    'description' => $board->description,
                ])
                ->all(),
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $validated = $request->validated();

        $project->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', __('projects.updated'));
    }

    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', __('projects.deleted'));
    }

    public function addParticipant(AddParticipantRequest $request, Project $project): RedirectResponse
    {
        $target = User::query()->findOrFail((int) $request->validated('user_id'));

        Gate::authorize('addParticipant', [$project, $target]);

        $project->users()->syncWithoutDetaching([$target->id]);

        return back()->with('success', __('projects.participant_added'));
    }

    public function removeParticipant(Project $project, User $user): RedirectResponse
    {
        Gate::authorize('removeParticipant', [$project, $user]);

        $project->users()->detach($user->id);

        return back()->with('success', __('projects.participant_removed'));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function mapComments(int $projectId): array
    {
        return Comment::query()
            ->with(['user', 'histories'])
            ->where('commentable_type', Project::class)
            ->where('commentable_id', $projectId)
            ->orderBy('id')
            ->get()
            ->map(fn (Comment $comment): array => [
                'id' => $comment->id,
                'body' => $comment->body,
                'user_id' => $comment->user_id,
                'user_name' => $comment->user
                    ? trim($comment->user->last_name.' '.$comment->user->first_name.' '.$comment->user->patronymic)
                    : '',
                'reply_to_id' => $comment->reply_to_id,
                'is_edited' => $comment->is_edited,
                'created_at' => $comment->created_at?->toISOString(),
                'updated_at' => $comment->updated_at?->toISOString(),
                'histories' => $comment->histories
                    ->sortBy('id')
                    ->map(fn ($history): array => [
                        'id' => $history->id,
                        'old_body' => $history->old_body,
                        'new_body' => $history->new_body,
                        'changed_at' => $history->changed_at?->toISOString(),
                    ])
                    ->values()
                    ->all(),
            ])
            ->all();
    }

    /**
     * @param  array<int, array<string, mixed>>  $result
     */
    private function collectFoldersFlat(Folder $folder, int $depth, array &$result): void
    {
        $result[] = [
            'id' => $folder->id,
            'name' => $folder->name,
            'depth' => $depth,
        ];

        foreach (Folder::query()->where('parent_id', $folder->id)->orderBy('id')->get() as $child) {
            $this->collectFoldersFlat($child, $depth + 1, $result);
        }
    }
}
