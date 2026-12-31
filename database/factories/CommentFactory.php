<?php

namespace Database\Factories;

use App\Models\Card;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    protected $model = Comment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'reply_to_id' => null,
            'commentable_type' => Card::class,
            'commentable_id' => Card::factory(),
            'body' => fake()->paragraph(),
            'is_edited' => false,
        ];
    }
}
