<?php

namespace App\Models;

use Database\Factories\ModuleProgressFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $module_number
 * @property int $last_card
 * @property int $furthest_card
 * @property string $status
 * @property Carbon|null $completed_at
 */
class ModuleProgress extends Model
{
    /** @use HasFactory<ModuleProgressFactory> */
    use HasFactory;

    protected $table = 'module_progress';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'module_number',
        'last_card',
        'furthest_card',
        'status',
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
            'last_card' => 'integer',
            'furthest_card' => 'integer',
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
