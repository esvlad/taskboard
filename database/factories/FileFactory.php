<?php

namespace Database\Factories;

use App\Models\File;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<File>
 */
class FileFactory extends Factory
{
    protected $model = File::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $originalName = fake()->word().'.txt';

        return [
            'name' => $originalName,
            'original_name' => $originalName,
            'path' => 'files/'.Str::uuid().'.txt',
            'fileable_type' => Project::class,
            'fileable_id' => Project::factory(),
            'folder_id' => null,
            'uploaded_by' => User::factory(),
            'is_archived' => false,
            'created_at' => now(),
        ];
    }
}
