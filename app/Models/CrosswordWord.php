<?php

namespace App\Models;

use Database\Factories\CrosswordWordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrosswordWord extends Model
{
    /** @use HasFactory<CrosswordWordFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'module_number',
        'number',
        'direction',
        'answer',
        'clue',
        'row',
        'col',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'module_number' => 'integer',
            'number' => 'integer',
            'row' => 'integer',
            'col' => 'integer',
        ];
    }
}
