<?php

namespace Database\Factories;

use App\Models\Card;
use App\Models\Checklist;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Checklist>
 */
class ChecklistFactory extends Factory
{
    protected $model = Checklist::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'card_id' => Card::factory(),
            'name' => fake()->words(2, true),
            'created_at' => now(),
            'closed_at' => null,
        ];
    }
}
