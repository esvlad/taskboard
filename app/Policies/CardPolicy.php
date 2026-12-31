<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Board;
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

    /**
     * Класс-уровневая проверка без привязки к доске (для матрицы ролей).
     */
    public function create(User $actor): bool
    {
        return in_array($actor->role, [
            UserRole::SuperAdmin,
            UserRole::Admin,
            UserRole::Manager,
            UserRole::Employee,
        ], true);
    }

    /**
     * Управление карточками на конкретной доске с учётом employees_can_manage_cards.
     */
    public function manage(User $actor, Board $board): bool
    {
        if ($actor->role === UserRole::Observer) {
            return false;
        }

        if (in_array($actor->role, [UserRole::SuperAdmin, UserRole::Admin, UserRole::Manager], true)) {
            return true;
        }

        if ($actor->role === UserRole::Employee) {
            return (bool) ($board->settings['employees_can_manage_cards'] ?? true);
        }

        return false;
    }

    public function update(User $actor, Card $card): bool
    {
        return $this->manage($actor, $card->board);
    }

    public function delete(User $actor, Card $card): bool
    {
        return $this->manage($actor, $card->board);
    }
}
