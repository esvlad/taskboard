<?php

use App\Enums\UserRole;
use App\Models\Board;
use App\Models\Card;
use App\Models\Comment;
use App\Models\File;
use App\Models\Project;
use App\Models\Status;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

test('user role management hierarchy matrix', function () {
    $expected = [
        'super_admin' => ['admin' => true, 'manager' => true, 'employee' => true, 'observer' => true, 'super_admin' => false],
        'admin' => ['super_admin' => false, 'admin' => false, 'manager' => true, 'employee' => true, 'observer' => true],
        'manager' => ['super_admin' => false, 'admin' => false, 'manager' => false, 'employee' => true, 'observer' => true],
        'employee' => ['super_admin' => false, 'admin' => false, 'manager' => false, 'employee' => false, 'observer' => false],
        'observer' => ['super_admin' => false, 'admin' => false, 'manager' => false, 'employee' => false, 'observer' => false],
    ];

    foreach ($expected as $actorValue => $targets) {
        $actor = UserRole::from($actorValue);

        foreach ($targets as $targetValue => $allowed) {
            expect($actor->canManage(UserRole::from($targetValue)))
                ->toBe($allowed, "{$actorValue} -> {$targetValue}");
        }
    }
});

test('user policy matrix for every role pair', function () {
    $users = [];

    foreach (UserRole::cases() as $role) {
        $users[$role->value] = User::factory()->create(['role' => $role]);
    }

    foreach (UserRole::cases() as $actorRole) {
        $actor = $users[$actorRole->value];
        $canUseSection = in_array($actorRole, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true);

        expect(Gate::forUser($actor)->allows('viewAny', User::class))->toBe($canUseSection);
        expect(Gate::forUser($actor)->allows('create', User::class))->toBe($canUseSection);

        foreach (UserRole::cases() as $targetRole) {
            $target = $users[$targetRole->value];
            $manages = $actorRole->canManage($targetRole);

            expect(Gate::forUser($actor)->allows('update', $target))
                ->toBe($manages, "update {$actorRole->value} -> {$targetRole->value}");
            expect(Gate::forUser($actor)->allows('delete', $target))
                ->toBe($manages, "delete {$actorRole->value} -> {$targetRole->value}");
        }
    }
});

test('super admin is never editable or deletable by anyone', function () {
    $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin]);

    foreach (UserRole::cases() as $role) {
        $actor = User::factory()->create(['role' => $role]);

        expect(Gate::forUser($actor)->allows('update', $superAdmin))->toBeFalse();
        expect(Gate::forUser($actor)->allows('delete', $superAdmin))->toBeFalse();
    }
});

test('modular policy matrix for boards and statuses', function () {
    $board = Board::factory()->create();
    $status = $board->statuses()->first();

    foreach (UserRole::cases() as $role) {
        $user = User::factory()->create(['role' => $role]);
        $allowed = in_array($role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true);
        $deleteAllowed = match (true) {
            $role === UserRole::SuperAdmin, $role === UserRole::Admin => true,
            $role === UserRole::Manager => false,
            default => false,
        };

        foreach ([Board::class => $board, Status::class => $status] as $modelClass => $model) {
            $expectedDelete = $modelClass === Board::class ? $deleteAllowed : $allowed;

            expect(Gate::forUser($user)->allows('viewAny', $modelClass))->toBeTrue();
            expect(Gate::forUser($user)->allows('view', $model))->toBeTrue();
            expect(Gate::forUser($user)->allows('create', $modelClass))->toBe($allowed, "create {$modelClass} as {$role->value}");
            expect(Gate::forUser($user)->allows('update', $model))->toBe($allowed, "update {$modelClass} as {$role->value}");
            expect(Gate::forUser($user)->allows('delete', $model))->toBe($expectedDelete, "delete {$modelClass} as {$role->value}");
        }
    }
});

test('modular policy matrix for cards and comments', function () {
    $card = Card::factory()->create();
    $comment = Comment::factory()->create();

    foreach (UserRole::cases() as $role) {
        $user = User::factory()->create(['role' => $role]);
        $allowed = in_array($role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager, UserRole::Employee], true);

        foreach ([Card::class => $card, Comment::class => $comment] as $modelClass => $model) {
            expect(Gate::forUser($user)->allows('viewAny', $modelClass))->toBeTrue();
            expect(Gate::forUser($user)->allows('view', $model))->toBeTrue();
            expect(Gate::forUser($user)->allows('create', $modelClass))->toBe($allowed, "create {$modelClass} as {$role->value}");
            expect(Gate::forUser($user)->allows('update', $model))->toBe($allowed, "update {$modelClass} as {$role->value}");
            expect(Gate::forUser($user)->allows('delete', $model))->toBe($allowed, "delete {$modelClass} as {$role->value}");
        }
    }
});

test('observer can view boards and projects but cannot manage cards or comments', function () {
    $observer = User::factory()->create(['role' => UserRole::Observer]);
    $project = Project::factory()->create();
    $board = Board::factory()->create(['project_id' => $project->id]);
    $status = $board->statuses()->first();
    $card = Card::factory()->create(['board_id' => $board->id, 'status_id' => $status->id]);
    $comment = Comment::factory()->create();

    expect(Gate::forUser($observer)->allows('viewAny', Project::class))->toBeTrue();
    expect(Gate::forUser($observer)->allows('view', $project))->toBeTrue();
    expect(Gate::forUser($observer)->allows('viewAny', Board::class))->toBeTrue();
    expect(Gate::forUser($observer)->allows('view', $board))->toBeTrue();

    expect(Gate::forUser($observer)->allows('create', Project::class))->toBeFalse();
    expect(Gate::forUser($observer)->allows('update', $project))->toBeFalse();
    expect(Gate::forUser($observer)->allows('delete', $project))->toBeFalse();
    expect(Gate::forUser($observer)->allows('create', Board::class))->toBeFalse();
    expect(Gate::forUser($observer)->allows('update', $board))->toBeFalse();
    expect(Gate::forUser($observer)->allows('delete', $board))->toBeFalse();
    expect(Gate::forUser($observer)->allows('create', Status::class))->toBeFalse();
    expect(Gate::forUser($observer)->allows('create', Card::class))->toBeFalse();
    expect(Gate::forUser($observer)->allows('update', $card))->toBeFalse();
    expect(Gate::forUser($observer)->allows('delete', $card))->toBeFalse();
    expect(Gate::forUser($observer)->allows('create', Comment::class))->toBeFalse();
    expect(Gate::forUser($observer)->allows('update', $comment))->toBeFalse();
    expect(Gate::forUser($observer)->allows('delete', $comment))->toBeFalse();
});

test('archive is available only to admin and super admin', function () {
    $file = File::factory()->create();

    foreach (UserRole::cases() as $role) {
        $user = User::factory()->create(['role' => $role]);
        $allowed = in_array($role, [UserRole::SuperAdmin, UserRole::Admin], true);

        expect(Gate::forUser($user)->allows('archive', File::class))->toBe($allowed);
        expect(Gate::forUser($user)->allows('archive', $file))->toBe($allowed);
    }
});
