<?php

namespace App\Http\Controllers\Projects\Boards;

use App\Http\Controllers\Controller;
use App\Http\Requests\Projects\Boards\StoreBoardRequest;
use App\Http\Requests\Projects\Boards\UpdateBoardRequest;
use App\Models\Board;
use App\Models\Folder;
use App\Models\Project;
use App\Models\Status;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class BoardController extends Controller
{
    public function index(Request $request, Project $project): Response
    {
        Gate::authorize('viewAny', Board::class);

        $actor = $request->user();

        $boards = $project->boards()
            ->orderBy('id')
            ->get()
            ->map(fn (Board $board): array => [
                'id' => $board->id,
                'name' => $board->name,
                'description' => $board->description,
                'can_edit' => $actor->can('update', $board),
                'can_delete' => $actor->can('delete', $board),
            ])
            ->all();

        return Inertia::render('Projects/Boards/Index', [
            'project' => [
                'id' => $project->id,
                'name' => $project->name,
            ],
            'boards' => $boards,
            'can_create' => $actor->can('create', Board::class),
        ]);
    }

    public function store(StoreBoardRequest $request, Project $project): RedirectResponse
    {
        Gate::authorize('create', Board::class);

        $validated = $request->validated();

        $settings = [
            'employees_can_manage_cards' => (bool) ($validated['settings']['employees_can_manage_cards'] ?? true),
        ];

        $board = DB::transaction(function () use ($project, $validated, $settings): Board {
            $board = Board::query()->create([
                'project_id' => $project->id,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? '',
                'settings' => $settings,
            ]);

            $root = $this->projectRootFolder($project);

            Folder::query()->create([
                'folderable_type' => Board::class,
                'folderable_id' => $board->id,
                'parent_id' => $root->id,
                'name' => $board->name,
            ]);

            Status::query()->create([
                'board_id' => $board->id,
                'name' => 'Новая',
                'color' => '#6b7280',
                'position' => 0,
                'is_initial' => true,
                'is_final' => false,
                'hidden_for' => [],
            ]);

            Status::query()->create([
                'board_id' => $board->id,
                'name' => 'Завершено',
                'color' => '#16a34a',
                'position' => 1,
                'is_initial' => false,
                'is_final' => true,
                'hidden_for' => [],
            ]);

            return $board;
        });

        return redirect()
            ->route('projects.boards.show', [$project, $board])
            ->with('success', __('boards.created'));
    }

    public function show(Request $request, Project $project, Board $board): Response
    {
        $this->ensureBoardBelongsToProject($board, $project);

        Gate::authorize('view', $board);

        $actor = $request->user();

        $statuses = Status::query()
            ->where('board_id', $board->id)
            ->visibleTo($actor)
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn (Status $status): array => [
                'id' => $status->id,
                'name' => $status->name,
                'color' => $status->color,
                'position' => $status->position,
                'is_initial' => $status->is_initial,
                'is_final' => $status->is_final,
                'hidden_for' => $status->hidden_for ?? [],
            ])
            ->all();

        return Inertia::render('Projects/Boards/Show', [
            'project' => [
                'id' => $project->id,
                'name' => $project->name,
            ],
            'board' => [
                'id' => $board->id,
                'name' => $board->name,
                'description' => $board->description,
                'settings' => [
                    'employees_can_manage_cards' => (bool) ($board->settings['employees_can_manage_cards'] ?? true),
                ],
            ],
            'statuses' => $statuses,
            'can_edit' => $actor->can('update', $board),
            'can_delete' => $actor->can('delete', $board),
            'can_view_files' => Gate::forUser($actor)->allows('viewAny', [Folder::class, $board]),
            'can_manage_statuses' => Gate::forUser($actor)->allows('create', Status::class),
        ]);
    }

    public function update(UpdateBoardRequest $request, Project $project, Board $board): RedirectResponse
    {
        $this->ensureBoardBelongsToProject($board, $project);

        Gate::authorize('update', $board);

        $validated = $request->validated();
        $settings = is_array($board->settings) ? $board->settings : [];

        if (isset($validated['settings']) && array_key_exists('employees_can_manage_cards', $validated['settings'])) {
            $settings['employees_can_manage_cards'] = (bool) $validated['settings']['employees_can_manage_cards'];
        } elseif (! array_key_exists('employees_can_manage_cards', $settings)) {
            $settings['employees_can_manage_cards'] = true;
        }

        $board->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
            'settings' => $settings,
        ]);

        Folder::query()
            ->where('folderable_type', Board::class)
            ->where('folderable_id', $board->id)
            ->update(['name' => $board->name]);

        return back()->with('success', __('boards.updated'));
    }

    public function destroy(Request $request, Project $project, Board $board): RedirectResponse
    {
        $this->ensureBoardBelongsToProject($board, $project);

        Gate::authorize('delete', $board);

        $board->delete();

        return redirect()
            ->route('projects.boards.index', $project)
            ->with('success', __('boards.deleted'));
    }

    private function ensureBoardBelongsToProject(Board $board, Project $project): void
    {
        abort_unless($board->project_id === $project->id, 404);
    }

    private function projectRootFolder(Project $project): Folder
    {
        $root = Folder::query()
            ->where('folderable_type', Project::class)
            ->where('folderable_id', $project->id)
            ->whereNull('parent_id')
            ->orderBy('id')
            ->first();

        if ($root !== null) {
            return $root;
        }

        return Folder::query()->create([
            'folderable_type' => Project::class,
            'folderable_id' => $project->id,
            'parent_id' => null,
            'name' => $project->name,
        ]);
    }
}
