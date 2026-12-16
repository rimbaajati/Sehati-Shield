<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $urutan
 * @property string $teks
 */
class CrosswordFact extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'urutan',
        'teks',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
        ];
    }
}
