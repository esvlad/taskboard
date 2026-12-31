<?php

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

test('admin creates user and new user can log in', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Admin,
        'password' => Hash::make('password'),
    ]);

    $this->actingAs($admin)
        ->from('/panel')
        ->post('/users', [
            'login' => 'new-employee',
            'password' => 'secret123',
            'role' => UserRole::Employee->value,
        ])
        ->assertRedirect('/panel')
        ->assertSessionHasNoErrors();

    $newUser = User::query()->where('login', 'new-employee')->first();

    expect($newUser)->not->toBeNull();
    expect($newUser->role)->toBe(UserRole::Employee);
    expect($newUser->status)->toBe(UserStatus::Active);

    Auth::logout();
    $this->flushSession();
    $this->assertGuest();

    $this->post('/login', [
        'login' => 'new-employee',
        'password' => 'secret123',
    ])->assertRedirect('/panel');

    $this->assertAuthenticatedAs($newUser);
});

test('blocked user is redirected to login on next action', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $employee = User::factory()->create(['role' => UserRole::Employee]);

    $this->actingAs($admin)
        ->patch("/users/{$employee->id}/status", ['status' => UserStatus::Blocked->value])
        ->assertRedirect();

    expect($employee->fresh()->status)->toBe(UserStatus::Blocked);

    $this->actingAs($employee->fresh())
        ->get('/dashboard')
        ->assertRedirect('/login');

    $this->assertGuest();
});

test('online badge reflects last_seen_at freshness', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    User::factory()->create([
        'role' => UserRole::Employee,
        'last_seen_at' => now()->subMinutes(10),
    ]);
    User::factory()->create([
        'role' => UserRole::Employee,
        'last_seen_at' => now(),
    ]);

    $this->actingAs($admin)
        ->get('/users')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Users/Index')
            ->has('users', 3)
            ->where('users.0.is_online', true)
            ->where('users.1.is_online', false)
            ->where('users.2.is_online', true)
        );
});

test('update last seen middleware refreshes stale last_seen_at', function () {
    $user = User::factory()->create([
        'role' => UserRole::Employee,
        'last_seen_at' => now()->subMinutes(15),
    ]);

    $this->actingAs($user)->get('/dashboard')->assertOk();

    expect($user->fresh()->last_seen_at->gte(now()->subMinute()))->toBeTrue();
});

test('employee and observer cannot access users section', function () {
    foreach ([UserRole::Employee, UserRole::Observer] as $role) {
        $user = User::factory()->create(['role' => $role]);

        $this->actingAs($user)->get('/users')->assertForbidden();
        $this->actingAs($user)->post('/users', [
            'login' => 'forbidden-user',
            'password' => 'secret123',
            'role' => UserRole::Employee->value,
        ])->assertForbidden();
    }

    expect(User::query()->where('login', 'forbidden-user')->exists())->toBeFalse();
});

test('nobody can edit super admin', function () {
    $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin]);
    $anotherSuperAdmin = User::factory()->create(['role' => UserRole::SuperAdmin]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);

    $this->actingAs($admin)
        ->patch("/users/{$superAdmin->id}/status", ['status' => UserStatus::Blocked->value])
        ->assertForbidden();

    $this->actingAs($superAdmin)
        ->patch("/users/{$anotherSuperAdmin->id}/status", ['status' => UserStatus::Blocked->value])
        ->assertForbidden();

    expect($superAdmin->fresh()->status)->toBe(UserStatus::Active);
    expect($anotherSuperAdmin->fresh()->status)->toBe(UserStatus::Active);
});
