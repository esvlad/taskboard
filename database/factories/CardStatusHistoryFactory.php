<?php

namespace Database\Factories;

use App\Models\Card;
use App\Models\CardStatusHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CardStatusHistory>
 */
class CardStatusHistoryFactory extends Factory
{
    protected $model = CardStatusHistory::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'card_id' => Card::factory(),
            'from_status_id' => null,
            'to_status_id' => function (array $attributes): int {
                return (int) Card::query()->findOrFail($attributes['card_id'])->status_id;
            },
            'user_id' => User::factory(),
            'changed_at' => now(),
        ];
    }
}
