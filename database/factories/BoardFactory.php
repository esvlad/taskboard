<?php

namespace Database\Factories;

use App\Models\Board;
use App\Models\Project;
use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Board>
 */
class BoardFactory extends Factory
{
    protected $model = Board::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'settings' => ['employees_can_manage_cards' => false],
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Board $board) {
            Status::query()->create([
                'board_id' => $board->id,
                'name' => 'Новая',
                'color' => '#6b7280',
                'position' => 0,
                'is_initial' => true,
                'is_final' => false,
                'hidden_for' => [],
            ]);

            Status::query()->create([
                'board_id' => $board->id,
                'name' => 'Завершено',
                'color' => '#16a34a',
                'position' => 1,
                'is_initial' => false,
                'is_final' => true,
                'hidden_for' => [],
            ]);
        });
    }
}
