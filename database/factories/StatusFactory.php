<?php

namespace Database\Factories;

use App\Models\Board;
use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Status>
 */
class StatusFactory extends Factory
{
    protected $model = Status::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'board_id' => Board::factory(),
            'name' => fake()->word(),
            'color' => fake()->hexColor(),
            'position' => fake()->numberBetween(2, 20),
            'is_initial' => false,
            'is_final' => false,
            'hidden_for' => [],
        ];
    }
}
