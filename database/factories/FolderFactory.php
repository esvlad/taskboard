<?php

namespace Database\Factories;

use App\Models\Folder;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Folder>
 */
class FolderFactory extends Factory
{
    protected $model = Folder::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'folderable_type' => Project::class,
            'folderable_id' => Project::factory(),
            'parent_id' => null,
            'name' => fake()->word(),
        ];
    }
}
