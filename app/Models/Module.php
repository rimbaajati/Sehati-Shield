<?php

namespace App\Models;

use Database\Factories\ModuleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $module_number
 * @property string $title
 * @property string|null $description
 * @property int $estimated_minutes
 */
class Module extends Model
{
    /** @use HasFactory<ModuleFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'module_number',
        'title',
        'description',
        'estimated_minutes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'module_number' => 'integer',
            'estimated_minutes' => 'integer',
        ];
    }

    /**
     * @return HasMany<ModuleCard, $this>
     */
    public function cards(): HasMany
    {
        return $this->hasMany(ModuleCard::class)->orderBy('card_number');
    }

    /**
     * Kata TTS (kuis) milik modul ini.
     *
     * @return HasMany<CrosswordWord, $this>
     */
    public function crosswordWords(): HasMany
    {
        return $this->hasMany(CrosswordWord::class, 'module_number', 'module_number');
    }

    /**
     * @return HasMany<QuizQuestion, $this>
     */
    public function quizQuestions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('question_number');
    }
}
