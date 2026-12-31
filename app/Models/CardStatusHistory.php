<?php

namespace App\Models;

use Database\Factories\CardStatusHistoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $card_id
 * @property int|null $from_status_id
 * @property int $to_status_id
 * @property int $user_id
 * @property Carbon $changed_at
 */
class CardStatusHistory extends Model
{
    /** @use HasFactory<CardStatusHistoryFactory> */
    use HasFactory;

    protected $table = 'card_status_history';

    public $timestamps = false;

    protected $fillable = ['card_id', 'from_status_id', 'to_status_id', 'user_id', 'changed_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['changed_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<Card, $this>
     */
    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    /**
     * @return BelongsTo<Status, $this>
     */
    public function fromStatus(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'from_status_id');
    }

    /**
     * @return BelongsTo<Status, $this>
     */
    public function toStatus(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'to_status_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
