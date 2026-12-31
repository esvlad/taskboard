<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->role->managedRoles() !== [];
    }

    public function view(User $actor, User $user): bool
    {
        return $this->viewAny($actor);
    }

    public function create(User $actor): bool
    {
        return $actor->role->managedRoles() !== [];
    }

    public function update(User $actor, User $target): bool
    {
        return $actor->role->canManage($target->role);
    }

    public function delete(User $actor, User $target): bool
    {
        return $actor->role->canManage($target->role);
    }
}
