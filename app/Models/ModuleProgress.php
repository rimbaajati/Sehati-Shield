<?php

namespace App\Models;

use Database\Factories\ModuleProgressFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
