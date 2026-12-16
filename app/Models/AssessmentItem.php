<?php

namespace App\Models;

use Database\Factories\AssessmentItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $item_number
 * @property string $statement
 * @property bool $is_reverse
 * @property int $scale_min
 * @property int $scale_max
 * @property list<string> $scale_labels
 */
class AssessmentItem extends Model
{
    /** @use HasFactory<AssessmentItemFactory> */
    use HasFactory;

    public const DEFAULT_SCALE_MIN = 1;

    public const DEFAULT_SCALE_MAX = 5;

    /**
     * @var list<string>
     */
    public const DEFAULT_SCALE_LABELS = [
        'Sangat Tidak Setuju',
        'Tidak Setuju',
        'Ragu-ragu',
        'Setuju',
        'Sangat Setuju',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'item_number',
        'statement',
        'is_reverse',
        'scale_min',
        'scale_max',
        'scale_labels',
    ];

    /**
     * Sumber kebenaran definisi skala self-efficacy.
     *
     * @return array{min: int, max: int, labels: list<string>}
     */
    public static function defaultScale(): array
    {
        return [
            'min' => self::DEFAULT_SCALE_MIN,
            'max' => self::DEFAULT_SCALE_MAX,
            'labels' => self::DEFAULT_SCALE_LABELS,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'item_number' => 'integer',
            'is_reverse' => 'boolean',
            'scale_min' => 'integer',
            'scale_max' => 'integer',
            'scale_labels' => 'array',
        ];
    }
}
