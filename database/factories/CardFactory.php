<?php

namespace Database\Factories;

use App\Enums\CardType;
use App\Models\Board;
use App\Models\Card;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Card>
 */
class CardFactory extends Factory
{
    protected $model = Card::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'board_id' => Board::factory(),
            'status_id' => function (array $attributes): int {
                return (int) Status::query()
                    ->where('board_id', $attributes['board_id'])
                    ->where('is_initial', true)
                    ->value('id');
            },
            'type' => CardType::Task,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'assignee_id' => null,
            'due_date' => null,
            'started_at' => null,
            'closed_at' => null,
            'spent_seconds' => 0,
            'created_by' => User::factory(),
            'position' => 0,
        ];
    }
}
