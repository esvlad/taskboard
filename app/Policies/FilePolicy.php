<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class FilePolicy
{
    /**
     * Доступ к архиву файлов — только admin и super_admin.
     */
    public function archive(User $actor): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin], true);
    }
}
