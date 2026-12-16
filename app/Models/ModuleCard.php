<?php

namespace App\Models;

use Database\Factories\ModuleCardFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $module_id
 * @property int $card_number
 * @property string $title
 * @property string $body
 * @property list<string>|null $key_points
 */
class ModuleCard extends Model
{
    /** @use HasFactory<ModuleCardFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'module_id',
        'card_number',
        'title',
        'body',
        'key_points',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'module_id' => 'integer',
            'card_number' => 'integer',
            'key_points' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Module, $this>
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
