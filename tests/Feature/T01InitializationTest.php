<?php

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

test('guest is redirected from home to login', function () {
    $this->get('/')->assertRedirect('/login');
});

test('login page is available for guests', function () {
    $this->get('/login')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Auth/Login'));
});

test('protected dashboard redirects guests to login', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

test('authenticated user is redirected from home to dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/')->assertRedirect('/dashboard');
    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Dashboard'));
});

test('super admin seeder creates root user with super_admin role', function () {
    $_SERVER['SUPER_ADMIN_PASSWORD'] = 'seed-password';

    try {
        $this->seed(SuperAdminSeeder::class);
    } finally {
        unset($_SERVER['SUPER_ADMIN_PASSWORD']);
    }

    $user = User::query()->where('login', 'root')->first();

    expect($user)->not->toBeNull();
    expect($user->role)->toBe(UserRole::SuperAdmin);
    expect($user->status)->toBe(UserStatus::Active);
    expect(Hash::check('seed-password', $user->password))->toBeTrue();
});

test('registration is disabled', function () {
    $this->get('/register')->assertNotFound();
});
