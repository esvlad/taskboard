<?php

namespace App\Models;

use Database\Factories\StatusFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $board_id
 * @property string $name
 * @property string $color
 * @property int $position
 * @property bool $is_initial
 * @property bool $is_final
 * @property array<int, string> $hidden_for
 */
class Status extends Model
{
    /** @use HasFactory<StatusFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['board_id', 'name', 'color', 'position', 'is_initial', 'is_final', 'hidden_for'];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'color' => '#6b7280',
        'position' => 0,
        'is_initial' => false,
        'is_final' => false,
        'hidden_for' => '[]',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_initial' => 'boolean',
            'is_final' => 'boolean',
            'hidden_for' => 'array',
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
     * @return HasMany<Card, $this>
     */
    public function cards(): HasMany
    {
        return $this->hasMany(Card::class);
    }
}
