<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Manager = 'manager';
    case Employee = 'employee';
    case Observer = 'observer';

    /**
     * Роли, которыми может управлять текущая роль (создавать, редактировать, удалять).
     *
     * @return array<int, self>
     */
    public function managedRoles(): array
    {
        return match ($this) {
            self::SuperAdmin => [self::Admin, self::Manager, self::Employee, self::Observer],
            self::Admin => [self::Manager, self::Employee, self::Observer],
            self::Manager => [self::Employee, self::Observer],
            self::Employee, self::Observer => [],
        };
    }

    /**
     * Может ли текущая роль управлять пользователем с ролью $other.
     */
    public function canManage(self $other): bool
    {
        return in_array($other, $this->managedRoles(), true);
    }
}
