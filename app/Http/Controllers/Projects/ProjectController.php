<?php

namespace App\Http\Controllers\Projects;

use App\Http\Controllers\Controller;
use App\Http\Requests\Projects\AddParticipantRequest;
use App\Http\Requests\Projects\StoreProjectRequest;
use App\Http\Requests\Projects\UpdateProjectRequest;
use App\Models\Board;
use App\Models\Folder;
use App\Models\Project;
use App\Models\User;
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

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $project = DB::transaction(function () use ($validated, $request): Project {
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
            'can_view_files' => Gate::forUser($actor)->allows('viewAny', [Folder::class, $project]),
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
}
