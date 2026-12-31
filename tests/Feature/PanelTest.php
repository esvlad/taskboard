<?php

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Board;
use App\Models\File;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

test('panel shows projects with accessible boards to all roles', function () {
    $employee = User::factory()->create(['role' => UserRole::Employee]);
    $project = Project::factory()->create(['name' => 'Проект панели']);
    $project->users()->attach($employee->id);
    $board = Board::factory()->for($project)->create(['name' => 'Доска панели']);

    $this->actingAs($employee)
        ->get('/panel')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->has('projects', 1)
            ->where('projects.0.name', 'Проект панели')
            ->where('projects.0.boards.0.name', 'Доска панели')
            ->where('projects.0.boards.0.url', route('projects.boards.show', [$project, $board]))
            ->where('can_manage_users', false)
            ->has('users', 0)
        );
});

test('panel shows users table data only to super admin and admin without super admin role option', function () {
    $superAdmin = User::factory()->create([
        'role' => UserRole::SuperAdmin,
        'login' => 'panel-root',
        'email' => 'root@example.com',
    ]);
    $admin = User::factory()->create([
        'role' => UserRole::Admin,
        'login' => 'panel-admin',
        'email' => 'admin@example.com',
    ]);
    User::factory()->create(['role' => UserRole::Manager, 'login' => 'panel-manager']);

    foreach ([$superAdmin, $admin] as $actor) {
        $this->actingAs($actor)
            ->get('/panel')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('can_manage_users', true)
                ->has('users', 3)
                ->where('users.0.login', 'panel-root')
                ->where('users.0.email', 'root@example.com')
                ->where('user_roles', fn ($roles) => collect($roles)
                    ->pluck('value')
                    ->doesntContain(UserRole::SuperAdmin->value))
            );
    }
});

test('admin updates user login email role and password', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $employee = User::factory()->create([
        'role' => UserRole::Employee,
        'password' => Hash::make('old-password'),
    ]);

    $this->actingAs($admin)
        ->from('/panel')
        ->put("/users/{$employee->id}", [
            'login' => 'updated-login',
            'email' => 'updated@example.com',
            'role' => UserRole::Manager->value,
            'password' => 'new-password',
        ])
        ->assertRedirect('/panel')
        ->assertSessionHasNoErrors();

    $fresh = $employee->fresh();

    expect($fresh->login)->toBe('updated-login');
    expect($fresh->email)->toBe('updated@example.com');
    expect($fresh->role)->toBe(UserRole::Manager);
    expect(Hash::check('new-password', $fresh->password))->toBeTrue();
});

test('admin updates user without changing password when field is empty', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $employee = User::factory()->create([
        'role' => UserRole::Employee,
        'password' => Hash::make('old-password'),
    ]);

    $this->actingAs($admin)
        ->from('/panel')
        ->put("/users/{$employee->id}", [
            'login' => 'renamed-employee',
            'email' => '',
            'role' => UserRole::Employee->value,
            'password' => '',
        ])
        ->assertRedirect('/panel')
        ->assertSessionHasNoErrors();

    $fresh = $employee->fresh();

    expect($fresh->login)->toBe('renamed-employee');
    expect(Hash::check('old-password', $fresh->password))->toBeTrue();
});

test('deleting user sets status -1 and hides user from default queries', function () {
    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $employee = User::factory()->create([
        'role' => UserRole::Employee,
        'password' => Hash::make('secret-pass'),
    ]);
    $project = Project::factory()->create();
    $project->users()->attach($employee->id);

    $this->actingAs($admin)
        ->from('/panel')
        ->delete("/users/{$employee->id}")
        ->assertRedirect('/panel');

    $deleted = User::withoutGlobalScope('not_deleted')->find($employee->id);

    expect($deleted)->not->toBeNull();
    expect($deleted->status)->toBe(UserStatus::Deleted);
    expect($deleted->status->value)->toBe('-1');
    expect(User::query()->find($employee->id))->toBeNull();
    expect($project->fresh()->users()->whereKey($employee->id)->exists())->toBeFalse();

    $this->actingAs($admin)
        ->get('/panel')
        ->assertInertia(fn (Assert $page) => $page
            ->where('users', function ($users) use ($employee): bool {
                $row = collect($users)->firstWhere('id', $employee->id);

                return $row !== null
                    && $row['is_deleted'] === true
                    && $row['status'] === UserStatus::Deleted->value
                    && $row['status_label'] === 'Удалён';
            })
        );
});

test('deleted user cannot log in', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-pass'),
        'status' => UserStatus::Deleted,
    ]);

    $this->from('/login')
        ->post('/login', [
            'login' => $user->login,
            'password' => 'secret-pass',
        ])
        ->assertRedirect('/login')
        ->assertSessionHasErrors(['login' => 'Аккаунт удалён администратором']);

    $this->assertGuest();
});

test('super admin cannot be edited or deleted and super admin role is never offered', function () {
    $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin]);
    $anotherSuperAdmin = User::factory()->create(['role' => UserRole::SuperAdmin]);
    $admin = User::factory()->create(['role' => UserRole::Admin]);

    $this->actingAs($admin)
        ->put("/users/{$superAdmin->id}", [
            'login' => 'hacked',
            'email' => 'hacked@example.com',
            'role' => UserRole::Employee->value,
        ])
        ->assertForbidden();

    $this->actingAs($admin)
        ->delete("/users/{$superAdmin->id}")
        ->assertForbidden();

    $this->actingAs($superAdmin)
        ->delete("/users/{$anotherSuperAdmin->id}")
        ->assertForbidden();

    expect($superAdmin->fresh()->login)->toBe($superAdmin->login);
    expect($anotherSuperAdmin->fresh()->status)->toBe(UserStatus::Active);
});

test('admin creates project with attached files and is redirected to project card', function () {
    Storage::fake('local');

    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $uploaded = UploadedFile::fake()->create('brief.pdf', 100, 'application/pdf');

    $response = $this->actingAs($admin)->post('/projects', [
        'name' => 'Проект с файлом',
        'description' => 'Описание проекта',
        'files' => [$uploaded],
    ]);

    $project = Project::query()->where('name', 'Проект с файлом')->firstOrFail();

    $response->assertRedirect(route('projects.show', $project));

    $file = File::query()
        ->where('fileable_type', Project::class)
        ->where('fileable_id', $project->id)
        ->first();

    expect($file)->not->toBeNull();
    expect($file->original_name)->toBe('brief.pdf');
    Storage::disk('local')->assertExists($file->path);
});

test('uploaded file field rejects forbidden extension', function () {
    Storage::fake('local');

    $admin = User::factory()->create(['role' => UserRole::Admin]);
    $uploaded = UploadedFile::fake()->create('script.exe', 10, 'application/x-msdownload');

    $this->actingAs($admin)
        ->from('/panel')
        ->post('/projects', [
            'name' => 'Плохой файл',
            'description' => '',
            'files' => [$uploaded],
        ])
        ->assertSessionHasErrors('files.0');

    expect(Project::query()->where('name', 'Плохой файл')->exists())->toBeFalse();
});
