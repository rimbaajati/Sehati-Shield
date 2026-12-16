<?php

namespace App\Models;

use Database\Factories\GameProgressFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'saved_entries',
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
            'saved_entries' => 'array',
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
