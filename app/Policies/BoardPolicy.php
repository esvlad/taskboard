<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Board;
use App\Models\User;

class BoardPolicy
{
    public function viewAny(User $actor): bool
    {
        return true;
    }

    public function view(User $actor, Board $board): bool
    {
        return true;
    }

    public function create(User $actor): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true);
    }

    public function update(User $actor, Board $board): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true);
    }

    public function delete(User $actor, Board $board): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true);
    }
}
