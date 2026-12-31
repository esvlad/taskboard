<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\CommentHistory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommentHistory>
 */
class CommentHistoryFactory extends Factory
{
    protected $model = CommentHistory::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'comment_id' => Comment::factory(),
            'old_body' => fake()->sentence(),
            'new_body' => fake()->sentence(),
            'changed_at' => now(),
        ];
    }
}
