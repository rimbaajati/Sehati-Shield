<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\GameProgressFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $game_type
 * @property int $module_number
 * @property array<string, string>|null $saved_entries
 * @property int $hints_used
 * @property bool $revealed
 * @property bool $is_completed
 * @property CarbonInterface|null $completed_at
 */
class GameProgress extends Model
{
    /** @use HasFactory<GameProgressFactory> */
    use HasFactory;

    protected $table = 'game_progress';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'game_type',
        'module_number',
        'saved_entries',
        'hints_used',
        'revealed',
        'is_completed',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'module_number' => 'integer',
            'saved_entries' => 'array',
            'hints_used' => 'integer',
            'revealed' => 'boolean',
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
