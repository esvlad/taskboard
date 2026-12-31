<?php

namespace App\Http\Controllers\Profile;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateLoginRequest;
use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Profile/Edit', [
            'user' => [
                'id' => $user->id,
                'login' => $user->login,
                'last_name' => $user->last_name,
                'first_name' => $user->first_name,
                'patronymic' => $user->patronymic,
                'contact' => $user->contact,
                'role' => $user->role->value,
                'role_label' => $this->roleLabel($user->role),
                'status' => $user->status->value,
                'status_label' => $this->statusLabel($user->status),
                'registered_at' => $user->registered_at?->toISOString(),
                'last_login_at' => $user->last_login_at?->toISOString(),
            ],
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $user->forceFill([
            'last_name' => $validated['last_name'],
            'first_name' => $validated['first_name'],
            'patronymic' => $validated['patronymic'] ?? '',
            'contact' => $validated['contact'] ?? '',
        ])->save();

        return redirect()->route('profile.edit')->with('success', __('profile.profile_saved'));
    }

    public function updateLogin(UpdateLoginRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if ($validated['login'] !== $user->login) {
            $user->forceFill(['login' => $validated['login']])->save();
        }

        return redirect()->route('profile.edit')->with('success', __('profile.login_saved'));
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $user->forceFill(['password' => $validated['password']])->save();

        return redirect()->route('profile.edit')->with('success', __('profile.password_saved'));
    }

    private function roleLabel(UserRole $role): string
    {
        return __('common.role_'.$role->value);
    }

    private function statusLabel(UserStatus $status): string
    {
        return __('common.status_'.$status->value);
    }
}
