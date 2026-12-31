<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    /**
     * Предварительная матрица прав (финализируется в T2.1).
     */
    public function viewAny(User $actor): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true);
    }

    public function view(User $actor, User $user): bool
    {
        return $this->viewAny($actor);
    }

    public function create(User $actor): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true);
    }

    /**
     * Редактирование пользователя (включая блокировку/активацию).
     * Супер-админа не редактирует никто.
     */
    public function update(User $actor, User $target): bool
    {
        if ($target->role === UserRole::SuperAdmin) {
            return false;
        }

        if ($actor->role === UserRole::SuperAdmin) {
            return true;
        }

        if (in_array($actor->role, [UserRole::Admin, UserRole::Manager], true)) {
            return $this->rank($target->role) < $this->rank($actor->role);
        }

        return false;
    }

    private function rank(UserRole $role): int
    {
        return match ($role) {
            UserRole::SuperAdmin => 5,
            UserRole::Admin => 4,
            UserRole::Manager => 3,
            UserRole::Employee => 2,
            UserRole::Observer => 1,
        };
    }
}
