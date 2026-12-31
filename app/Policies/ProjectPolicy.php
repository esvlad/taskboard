<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $actor): bool
    {
        return true;
    }

    public function view(User $actor, Project $project): bool
    {
        return true;
    }

    public function create(User $actor): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin], true);
    }

    public function update(User $actor, Project $project): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin], true);
    }

    public function delete(User $actor, Project $project): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin], true);
    }

    /**
     * Управление участниками доступно super_admin, admin и manager.
     */
    public function manageParticipants(User $actor, Project $project): bool
    {
        return $actor->role->managedRoles() !== [];
    }

    public function addParticipant(User $actor, Project $project, User $target): bool
    {
        return $this->manageParticipants($actor, $project)
            && $actor->role->canManage($target->role);
    }

    public function removeParticipant(User $actor, Project $project, User $target): bool
    {
        return $this->manageParticipants($actor, $project)
            && $actor->role->canManage($target->role);
    }
}
