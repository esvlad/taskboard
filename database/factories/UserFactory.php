<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'login' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'last_name' => fake()->lastName(),
            'first_name' => fake()->firstName(),
            'patronymic' => fake()->optional()->lastName() ?? '',
            'contact' => fake()->safeEmail(),
            'role' => UserRole::Employee,
            'status' => UserStatus::Active,
            'registered_at' => now(),
            'last_login_at' => null,
            'last_seen_at' => null,
            'remember_token' => Str::random(10),
        ];
    }
}
