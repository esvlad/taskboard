<?php

namespace Database\Factories;

use App\Enums\FileDeletionStatus;
use App\Models\File;
use App\Models\FileDeletionRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FileDeletionRequest>
 */
class FileDeletionRequestFactory extends Factory
{
    protected $model = FileDeletionRequest::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'file_id' => File::factory(),
            'user_id' => User::factory(),
            'reason' => fake()->sentence(),
            'status' => FileDeletionStatus::Pending,
            'decided_by' => null,
            'decided_at' => null,
        ];
    }
}
