<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Board;
use App\Models\File;
use App\Models\Folder;
use App\Models\FolderPermission;
use App\Models\Project;
use App\Models\User;

class FolderPolicy
{
    /**
     * Раздел файлов проекта/доски скрыт от наблюдателя.
     */
    public function viewAny(User $actor, Project|Board $subject): bool
    {
        return $actor->role !== UserRole::Observer;
    }

    /**
     * Создание папки проекта/доски (super_admin/admin).
     */
    public function create(User $actor, Project|Board $subject): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin], true);
    }

    /**
     * Переименование папки (super_admin/admin).
     */
    public function update(User $actor, Folder $folder): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin], true);
    }

    /**
     * Управление правами на загрузку в папку (super_admin/admin).
     */
    public function managePermissions(User $actor, Folder $folder): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin], true);
    }

    /**
     * Загрузка файла в папку по folder_permissions (роль → can_upload).
     */
    public function upload(User $actor, Folder $folder): bool
    {
        if ($actor->role === UserRole::Observer) {
            return false;
        }

        $permission = FolderPermission::query()
            ->where('folder_id', $folder->id)
            ->where('role', $actor->role->value)
            ->first();

        return $permission !== null && $permission->can_upload;
    }

    /**
     * Подача заявки на удаление файла (все, кроме наблюдателя).
     */
    public function requestDeletion(User $actor, File $file): bool
    {
        return in_array($actor->role, [
            UserRole::SuperAdmin,
            UserRole::Admin,
            UserRole::Manager,
            UserRole::Employee,
        ], true);
    }

    /**
     * Удаление (архивирование) файла руководителем и выше.
     */
    public function deleteFile(User $actor, File $file): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true);
    }

    /**
     * Обработка заявок на удаление файлов руководителем и выше.
     */
    public function manageDeletionRequests(User $actor, Project $project): bool
    {
        return in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true);
    }
}
