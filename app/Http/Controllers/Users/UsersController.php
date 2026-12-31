<?php

namespace App\Http\Controllers\Users;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Users\CreateUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Http\Requests\Users\UpdateUserStatusRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class UsersController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', User::class);

        $actor = $request->user();

        $users = User::query()
            ->orderBy('id')
            ->get()
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'login' => $user->login,
                'email' => $user->email ?? '',
                'last_name' => $user->last_name,
                'first_name' => $user->first_name,
                'patronymic' => $user->patronymic,
                'full_name' => trim($user->last_name.' '.$user->first_name.' '.$user->patronymic),
                'contact' => $user->contact,
                'role' => $user->role->value,
                'role_label' => __('common.role_'.$user->role->value),
                'status' => $user->status->value,
                'status_label' => __('common.status_'.$user->status->value),
                'registered_at' => $user->registered_at?->toISOString(),
                'last_login_at' => $user->last_login_at?->toISOString(),
                'last_seen_at' => $user->last_seen_at?->toISOString(),
                'is_online' => $user->last_seen_at !== null && $user->last_seen_at->gte(now()->subMinutes(5)),
                'can_update' => $actor->can('update', $user),
            ])
            ->all();

        return Inertia::render('Users/Index', [
            'users' => $users,
            'roles' => $this->creatableRoles($actor),
            'can_create' => $actor->can('create', User::class),
        ]);
    }

    public function store(CreateUserRequest $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $validated = $request->validated();

        User::query()->create([
            'login' => $validated['login'],
            'email' => $validated['email'] ?? null,
            'password' => $validated['password'],
            'last_name' => $validated['last_name'] ?? '',
            'first_name' => $validated['first_name'] ?? '',
            'patronymic' => $validated['patronymic'] ?? '',
            'contact' => $validated['contact'] ?? '',
            'role' => UserRole::from($validated['role']),
            'status' => UserStatus::Active,
            'registered_at' => now(),
        ]);

        return back()->with('success', __('users.created'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $validated = $request->validated();

        $attributes = [
            'login' => $validated['login'],
            'email' => $validated['email'] ?? null,
            'role' => UserRole::from($validated['role']),
        ];

        if (! empty($validated['password'])) {
            $attributes['password'] = $validated['password'];
        }

        $user->forceFill($attributes)->save();

        return back()->with('success', __('users.updated'));
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        $user->forceFill([
            'status' => UserStatus::Deleted,
            'remember_token' => null,
        ])->save();

        return back()->with('success', __('users.deleted'));
    }

    public function updateStatus(UpdateUserStatusRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $status = UserStatus::from($request->validated('status'));

        $user->forceFill([
            'status' => $status,
            'remember_token' => $status === UserStatus::Blocked ? null : $user->remember_token,
        ])->save();

        return back()->with('success', __('users.status_updated'));
    }

    /**
     * @return array<int, string>
     */
    private function creatableRoles(User $actor): array
    {
        return array_map(
            fn (UserRole $role) => $role->value,
            $actor->role->managedRoles(),
        );
    }
}
