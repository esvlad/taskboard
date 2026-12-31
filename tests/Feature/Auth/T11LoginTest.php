<?php

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

test('user logs in with login and password and is redirected to dashboard', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass'),
    ]);

    $response = $this->post('/login', [
        'login' => $user->login,
        'password' => 'secret-pass',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($user);
});

test('wrong password returns validation error for login field', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass'),
    ]);

    $response = $this->from('/login')->post('/login', [
        'login' => $user->login,
        'password' => 'wrong-pass',
    ]);

    $response->assertRedirect('/login');
    $response->assertSessionHasErrors(['login' => 'Неверный логин или пароль']);
    $this->assertGuest();
});

test('blocked user cannot log in and sees block message', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass'),
        'status' => UserStatus::Blocked,
    ]);

    $response = $this->from('/login')->post('/login', [
        'login' => $user->login,
        'password' => 'secret-pass',
    ]);

    $response->assertRedirect('/login');
    $response->assertSessionHasErrors(['login' => 'Аккаунт заблокирован администратором']);
    $this->assertGuest();
});

test('login updates last_login_at', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass'),
        'last_login_at' => null,
    ]);

    $this->post('/login', [
        'login' => $user->login,
        'password' => 'secret-pass',
    ])->assertRedirect('/dashboard');

    expect($user->fresh()->last_login_at)->not->toBeNull();
});

test('remember me restores user after session expires', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass'),
    ]);

    $response = $this->post('/login', [
        'login' => $user->login,
        'password' => 'secret-pass',
        'remember' => true,
    ]);

    $response->assertRedirect('/dashboard');

    $rememberCookie = collect($response->headers->getCookies())
        ->first(fn ($cookie) => str_starts_with($cookie->getName(), 'remember_web_'));

    expect($rememberCookie)->not->toBeNull();

    // Эмулируем истечение сессии: очищаем сессию и сбрасываем загруженного пользователя.
    $this->flushSession();
    Auth::forgetGuards();

    $this->withUnencryptedCookies([
        $rememberCookie->getName() => $rememberCookie->getValue(),
    ])->get('/dashboard')->assertOk();

    $this->assertAuthenticatedAs($user);
});

test('failed attempts are rate limited', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass'),
    ]);

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->post('/login', [
            'login' => $user->login,
            'password' => 'wrong-pass',
        ])->assertStatus(302);
    }

    $this->post('/login', [
        'login' => $user->login,
        'password' => 'wrong-pass',
    ])->assertStatus(429);
});
