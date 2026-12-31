<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\FolderPermissionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $folder_id
 * @property UserRole $role
 * @property bool $can_upload
 */
class FolderPermission extends Model
{
    /** @use HasFactory<FolderPermissionFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['folder_id', 'role', 'can_upload'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => UserRole::class,
            'can_upload' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Folder, $this>
     */
    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }
}
