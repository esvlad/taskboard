<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('dashboard for authenticated user renders Dashboard page with shared layout data', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('auth.user.login', $user->login)
            ->where('translations.common.dashboard_title', 'Панель управления')
            ->where('translations.common.nav_projects', 'Проекты')
            ->where('translations.common.logout', 'Выйти')
        );
});

test('login page returns Russian strings from lang/ru', function () {
    $this->get('/login')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Auth/Login')
            ->where('locale', 'ru')
            ->where('translations.auth.login_title', 'Вход в систему')
            ->where('translations.auth.submit', 'Войти')
            ->where('translations.auth.remember', 'Запомнить навсегда')
        );
});

test('validation messages are localized in Russian', function () {
    expect(trans('validation.required', ['attribute' => trans('validation.attributes.login')]))
        ->toBe('Поле «логин» обязательно для заполнения.');
});

test('base UI components exist', function () {
    foreach (['Button', 'Input', 'Textarea', 'Select', 'Modal', 'Badge', 'ProgressBar', 'Toast', 'Avatar', 'ColorPicker', 'Dot'] as $component) {
        expect(file_exists(resource_path("js/Components/{$component}.vue")))->toBeTrue("Компонент {$component} отсутствует");
    }

    expect(file_exists(resource_path('js/Layouts/AppLayout.vue')))->toBeTrue();
});
