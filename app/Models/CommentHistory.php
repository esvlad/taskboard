<?php

namespace App\Models;

use Database\Factories\CommentHistoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $comment_id
 * @property string $old_body
 * @property string $new_body
 * @property Carbon $changed_at
 */
class CommentHistory extends Model
{
    /** @use HasFactory<CommentHistoryFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['comment_id', 'old_body', 'new_body', 'changed_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['changed_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<Comment, $this>
     */
    public function comment(): BelongsTo
    {
        return $this->belongsTo(Comment::class);
    }
}
