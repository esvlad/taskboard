<?php

namespace App\Models;

use App\Enums\CardType;
use Database\Factories\CardFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $board_id
 * @property int $status_id
 * @property CardType $type
 * @property string $title
 * @property string $description
 * @property int|null $assignee_id
 * @property Carbon|null $due_date
 * @property Carbon|null $started_at
 * @property Carbon|null $closed_at
 * @property int $spent_seconds
 * @property int $created_by
 * @property int $position
 */
class Card extends Model
{
    /** @use HasFactory<CardFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'board_id',
        'status_id',
        'type',
        'title',
        'description',
        'assignee_id',
        'due_date',
        'started_at',
        'closed_at',
        'spent_seconds',
        'created_by',
        'position',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'type' => 'task',
        'description' => '',
        'spent_seconds' => 0,
        'position' => 0,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => CardType::class,
            'due_date' => 'datetime',
            'started_at' => 'datetime',
            'closed_at' => 'datetime',
            'spent_seconds' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Board, $this>
     */
    public function board(): BelongsTo
    {
        return $this->belongsTo(Board::class);
    }

    /**
     * @return BelongsTo<Status, $this>
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return HasMany<CardStatusHistory, $this>
     */
    public function statusHistory(): HasMany
    {
        return $this->hasMany(CardStatusHistory::class);
    }

    /**
     * @return HasMany<Checklist, $this>
     */
    public function checklists(): HasMany
    {
        return $this->hasMany(Checklist::class);
    }

    /**
     * @return MorphMany<Folder, $this>
     */
    public function folders(): MorphMany
    {
        return $this->morphMany(Folder::class, 'folderable');
    }

    /**
     * @return MorphMany<File, $this>
     */
    public function files(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * @return MorphMany<Comment, $this>
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
