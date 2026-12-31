<?php

namespace App\Models;

use App\Enums\FileDeletionStatus;
use Database\Factories\FileDeletionRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $file_id
 * @property int $user_id
 * @property string $reason
 * @property FileDeletionStatus $status
 * @property int|null $decided_by
 * @property Carbon|null $decided_at
 */
class FileDeletionRequest extends Model
{
    /** @use HasFactory<FileDeletionRequestFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['file_id', 'user_id', 'reason', 'status', 'decided_by', 'decided_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => FileDeletionStatus::class,
            'decided_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<File, $this>
     */
    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
