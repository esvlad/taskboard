<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $login = (string) env('SUPER_ADMIN_LOGIN', 'root');
        $password = env('SUPER_ADMIN_PASSWORD');

        if (blank($password)) {
            $password = Str::random(24);
        }

        User::query()->updateOrCreate(
            ['login' => $login],
            [
                'password' => $password,
                'last_name' => 'Системный',
                'first_name' => 'Администратор',
                'patronymic' => '',
                'contact' => '',
                'role' => UserRole::SuperAdmin,
                'status' => UserStatus::Active,
                'registered_at' => now(),
            ],
        );
    }
}
