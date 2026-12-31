<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Card;
use App\Models\User;

class CardPolicy
{
    public function viewAny(User $actor): bool
    {
        return true;
    }

    public function view(User $actor, Card $card): bool
    {
        return true;
    }

    public function create(User $actor): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager, UserRole::Employee], true);
    }

    public function update(User $actor, Card $card): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager, UserRole::Employee], true);
    }

    public function delete(User $actor, Card $card): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager, UserRole::Employee], true);
    }
}
