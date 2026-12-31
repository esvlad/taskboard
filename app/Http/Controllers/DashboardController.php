<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Board;
use App\Models\Card;
use App\Models\CardStatusHistory;
use App\Models\Project;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $actor = $request->user();

        $projects = Project::query()
            ->orderBy('id')
            ->get();

        $projectIds = $projects->pluck('id')->all();

        $boardsByProject = Board::query()
            ->whereIn('project_id', $projectIds === [] ? [0] : $projectIds)
            ->orderBy('id')
            ->get()
            ->groupBy('project_id');

        $allBoardIds = $boardsByProject->flatten()->pluck('id')->all();

        $projectPayload = $projects->map(function (Project $project) use ($boardsByProject, $actor): array {
            $boards = $boardsByProject->get($project->id, collect());
            $boardIds = $boards->pluck('id')->all();

            $statuses = Status::query()
                ->whereIn('board_id', $boardIds === [] ? [0] : $boardIds)
                ->visibleTo($actor)
                ->orderBy('position')
                ->orderBy('id')
                ->get();

            $statusIds = $statuses->pluck('id')->all();

            $cardsByStatus = Card::query()
                ->whereIn('board_id', $boardIds === [] ? [0] : $boardIds)
                ->whereIn('status_id', $statusIds === [] ? [0] : $statusIds)
                ->get()
                ->groupBy('status_id');

            $statusPayload = $statuses->map(fn (Status $status): array => [
                'id' => $status->id,
                'name' => $status->name,
                'color' => $status->color,
                'cards_count' => count($cardsByStatus->get($status->id, [])),
            ])->values()->all();

            return [
                'id' => $project->id,
                'name' => $project->name,
                'description' => $project->description,
                'url' => route('projects.show', $project),
                'boards_count' => $boards->count(),
                'boards' => $boards->map(fn (Board $board): array => [
                    'id' => $board->id,
                    'name' => $board->name,
                    'url' => route('projects.boards.show', [$project, $board]),
                ])->values()->all(),
                'statuses' => $statusPayload,
                'cards_count' => array_sum(array_column($statusPayload, 'cards_count')),
            ];
        })->all();

        $visibleStatuses = Status::query()
            ->whereIn('board_id', $allBoardIds === [] ? [0] : $allBoardIds)
            ->visibleTo($actor)
            ->get()
            ->keyBy('id');

        $finalStatusIds = $visibleStatuses->where('is_final', true)->pluck('id')->all();

        $recentCards = Card::query()
            ->with(['board.project', 'assignee'])
            ->whereIn('board_id', $allBoardIds === [] ? [0] : $allBoardIds)
            ->whereIn('status_id', $visibleStatuses->keys()->all() === [] ? [0] : $visibleStatuses->keys()->all())
            ->whereNull('closed_at')
            ->whereNotIn('status_id', $finalStatusIds === [] ? [0] : $finalStatusIds)
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->map(fn (Card $card): array => [
                'id' => $card->id,
                'title' => $card->title,
                'type' => $card->type->value,
                'status_id' => $card->status_id,
                'status_name' => $visibleStatuses->get($card->status_id)?->name ?? '',
                'status_color' => $visibleStatuses->get($card->status_id)?->color ?? '#6b7280',
                'board_id' => $card->board_id,
                'board_name' => $card->board?->name ?? '',
                'project_id' => $card->board?->project_id,
                'project_name' => $card->board?->project?->name ?? '',
                'assignee_name' => $card->assignee
                    ? trim($card->assignee->last_name.' '.$card->assignee->first_name.' '.$card->assignee->patronymic)
                    : '',
                'due_date' => $card->due_date?->toISOString(),
                'url' => route('boards.cards.index', $card->board_id),
            ])
            ->all();

        $activity = CardStatusHistory::query()
            ->with(['card', 'fromStatus', 'toStatus', 'user'])
            ->whereHas('card', fn ($query) => $query->whereIn('board_id', $allBoardIds === [] ? [0] : $allBoardIds))
            ->orderByDesc('changed_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->map(fn (CardStatusHistory $history): array => [
                'id' => $history->id,
                'card_id' => $history->card_id,
                'card_title' => $history->card?->title ?? '',
                'from_status_name' => $history->fromStatus?->name,
                'to_status_name' => $history->toStatus?->name ?? '',
                'user_name' => $history->user
                    ? $this->userName($history->user)
                    : '',
                'changed_at' => $history->changed_at?->toISOString(),
                'url' => $history->card
                    ? route('boards.cards.index', $history->card->board_id)
                    : route('dashboard'),
            ])
            ->all();

        $canManageUsers = in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin], true);

        $usersPayload = [];
        $roleOptions = [];
        $roleValues = [];

        if ($canManageUsers) {
            $usersPayload = User::query()
                ->withoutGlobalScope('not_deleted')
                ->orderBy('id')
                ->get()
                ->map(function (User $user) use ($actor): array {
                    $isDeleted = $user->status === UserStatus::Deleted;

                    return [
                        'id' => $user->id,
                        'login' => $user->login,
                        'email' => $user->email ?? '',
                        'last_name' => $user->last_name,
                        'first_name' => $user->first_name,
                        'patronymic' => $user->patronymic,
                        'full_name' => $this->userName($user),
                        'role' => $user->role->value,
                        'role_label' => __('common.role_'.$user->role->value),
                        'status' => $user->status->value,
                        'status_label' => __('common.status_'.$user->status->value),
                        'is_deleted' => $isDeleted,
                        'registered_at' => $user->registered_at?->toISOString(),
                        'last_login_at' => $user->last_login_at?->toISOString(),
                        'can_update' => ! $isDeleted && Gate::forUser($actor)->allows('update', $user),
                        'can_delete' => ! $isDeleted && Gate::forUser($actor)->allows('delete', $user),
                    ];
                })
                ->all();

            $roleOptions = array_map(fn (UserRole $role): array => [
                'value' => $role->value,
                'label' => __('common.role_'.$role->value),
            ], $actor->role->managedRoles());

            $roleValues = array_column($roleOptions, 'value');
        }

        return Inertia::render('Dashboard', [
            'projects' => $projectPayload,
            'recent_cards' => $recentCards,
            'activity' => $activity,
            'can_create_project' => Gate::forUser($actor)->allows('create', Project::class),
            'projects_index_url' => route('projects.index'),
            'users' => $usersPayload,
            'user_roles' => $roleOptions,
            'roles' => $roleValues,
            'can_manage_users' => $canManageUsers,
        ]);
    }

    private function userName(User $user): string
    {
        return trim($user->last_name.' '.$user->first_name.' '.$user->patronymic);
    }
}
