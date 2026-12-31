<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\File;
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

    /**
     * Просмотр архива файлов — только admin и super_admin.
     */
    public function viewArchive(User $actor): bool
    {
        return $this->archive($actor);
    }

    /**
     * Восстановление файла из архива — только admin и super_admin.
     */
    public function restore(User $actor, File $file): bool
    {
        return $this->archive($actor);
    }
}
