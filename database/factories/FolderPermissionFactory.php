<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\Folder;
use App\Models\FolderPermission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FolderPermission>
 */
class FolderPermissionFactory extends Factory
{
    protected $model = FolderPermission::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'folder_id' => Folder::factory(),
            'role' => UserRole::Employee,
            'can_upload' => fake()->boolean(),
        ];
    }
}
