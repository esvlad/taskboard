<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

test('profile page is available for employee and observer with read-only dates', function () {
    foreach ([UserRole::Employee, UserRole::Observer] as $role) {
        $user = User::factory()->create([
            'role' => $role,
            'registered_at' => now()->subDays(3),
            'last_login_at' => now()->subMinutes(10),
        ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Profile/Edit')
                ->where('user.login', $user->login)
                ->where('user.role', $role->value)
                ->whereType('user.registered_at', 'string')
                ->whereType('user.last_login_at', 'string')
            );

        $this->actingAs($user)
            ->put('/profile', [
                'last_name' => 'Новая',
                'first_name' => 'Фамилия',
                'patronymic' => 'Тестович',
                'contact' => 'test@example.ru',
            ])
            ->assertRedirect('/profile')
            ->assertSessionHasNoErrors();

        expect($user->fresh()->last_name)->toBe('Новая');
    }
});

test('profile update saves names and contact', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put('/profile', [
            'last_name' => 'Иванов',
            'first_name' => 'Иван',
            'patronymic' => 'Иванович',
            'contact' => '+79990001122',
        ])
        ->assertRedirect('/profile')
        ->assertSessionHasNoErrors();

    $fresh = $user->fresh();

    expect($fresh->last_name)->toBe('Иванов');
    expect($fresh->first_name)->toBe('Иван');
    expect($fresh->patronymic)->toBe('Иванович');
    expect($fresh->contact)->toBe('+79990001122');
});

test('profile update allows empty contact and patronymic', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put('/profile', [
            'last_name' => 'Иванов',
            'first_name' => 'Иван',
            'patronymic' => '',
            'contact' => '',
        ])
        ->assertRedirect('/profile')
        ->assertSessionHasNoErrors();

    expect($user->fresh()->contact)->toBe('');
});

test('changing login to one used by another user fails with unique error', function () {
    $user = User::factory()->create(['password' => Hash::make('password')]);
    $other = User::factory()->create();

    $this->actingAs($user)
        ->from('/profile')
        ->put('/profile/login', [
            'login' => $other->login,
            'current_password' => 'password',
        ])
        ->assertRedirect('/profile')
        ->assertSessionHasErrors('login');

    expect($user->fresh()->login)->toBe($user->login);
});

test('changing login to own current login succeeds without error', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put('/profile/login', [
            'login' => $user->login,
        ])
        ->assertRedirect('/profile')
        ->assertSessionHasNoErrors();

    expect($user->fresh()->login)->toBe($user->login);
});

test('changing login with correct current password updates login', function () {
    $user = User::factory()->create(['password' => Hash::make('password')]);

    $this->actingAs($user)
        ->put('/profile/login', [
            'login' => 'new-login',
            'current_password' => 'password',
        ])
        ->assertRedirect('/profile')
        ->assertSessionHasNoErrors();

    expect($user->fresh()->login)->toBe('new-login');
});

test('password change with wrong current password fails with 422', function () {
    $user = User::factory()->create(['password' => Hash::make('old-password')]);

    $this->actingAs($user)
        ->from('/profile')
        ->put('/profile/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])
        ->assertRedirect('/profile')
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('old-password', $user->fresh()->password))->toBeTrue();
});

test('password change with correct current password updates password and keeps session', function () {
    $user = User::factory()->create(['password' => Hash::make('old-password')]);

    $this->actingAs($user)
        ->put('/profile/password', [
            'current_password' => 'old-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])
        ->assertRedirect('/profile')
        ->assertSessionHasNoErrors();

    expect(Hash::check('new-password-123', $user->fresh()->password))->toBeTrue();
    $this->assertAuthenticatedAs($user);
});

test('password change requires confirmation matching', function () {
    $user = User::factory()->create(['password' => Hash::make('old-password')]);

    $this->actingAs($user)
        ->from('/profile')
        ->put('/profile/password', [
            'current_password' => 'old-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'different-123',
        ])
        ->assertRedirect('/profile')
        ->assertSessionHasErrors('password');

    expect(Hash::check('old-password', $user->fresh()->password))->toBeTrue();
});
