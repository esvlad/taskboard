<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    public function viewAny(User $actor): bool
    {
        return true;
    }

    public function view(User $actor, Comment $comment): bool
    {
        return true;
    }

    public function create(User $actor): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager, UserRole::Employee], true);
    }

    public function update(User $actor, Comment $comment): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager, UserRole::Employee], true);
    }

    public function delete(User $actor, Comment $comment): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager, UserRole::Employee], true);
    }
}
