<?php

use App\Models\AssessmentItem;
use App\Models\CrosswordFact;
use App\Models\CrosswordWord;
use App\Models\Module;
use App\Models\ModuleCard;
use App\Models\QuizQuestion;
use App\Services\CrosswordLayout;
use Database\Seeders\ContentSeeder;

test('content seeder creates 5 modules, 23 self-efficacy assessment items, validated crossword words, and 3 facts without placeholders', function () {
    $this->seed(ContentSeeder::class);

    expect(Module::count())->toBe(5)
        ->and(ModuleCard::count())->toBe(15)
        ->and(QuizQuestion::count())->toBe(15)
        ->and(AssessmentItem::count())->toBe(23)
        ->and(CrosswordWord::count())->toBe(20)
        ->and(CrosswordFact::count())->toBe(3);

    foreach (Module::with(['cards', 'quizQuestions'])->get() as $module) {
        expect($module->title)->not->toBeEmpty()
            ->and($module->title)->not->toContain('[PLACEHOLDER]')
            ->and($module->description)->not->toContain('[PLACEHOLDER]')
            ->and($module->cards)->toHaveCount(3)
            ->and($module->quizQuestions)->toHaveCount(3);

        foreach ($module->cards as $card) {
            expect($card->title)->not->toBeEmpty()
                ->and($card->title)->not->toContain('[PLACEHOLDER]')
                ->and($card->body)->not->toBeEmpty()
                ->and($card->body)->not->toContain('[PLACEHOLDER]');
        }

        foreach ($module->quizQuestions as $question) {
            expect($question->question)->not->toBeEmpty()
                ->and($question->question)->not->toContain('[PLACEHOLDER]')
                ->and($question->explanation)->not->toBeEmpty()
                ->and($question->explanation)->not->toContain('[PLACEHOLDER]');
        }
    }

    foreach (AssessmentItem::orderBy('item_number')->get() as $index => $item) {
        $expectedNo = $index + 1;
        expect($item->item_number)->toBe($expectedNo)
            ->and($item->statement)->not->toBeEmpty()
            ->and($item->statement)->not->toContain('[BUTIR PLACEHOLDER')
            ->and($item->is_reverse)->toBeFalse()
            ->and($item->scale_min)->toBe(1)
            ->and($item->scale_max)->toBe(5)
            ->and($item->scale_labels)->toBe(AssessmentItem::DEFAULT_SCALE_LABELS);
    }

    // TTS kini menjadi kuis tiap modul: 20 kata dibagi 4 kata per modul.
    for ($moduleNumber = 1; $moduleNumber <= 5; $moduleNumber++) {
        $words = CrosswordWord::query()
            ->where('module_number', $moduleNumber)
            ->orderBy('number')
            ->get();

        expect($words)->toHaveCount(4);

        foreach ($words as $word) {
            expect($word->row)->not->toBeNull()
                ->and($word->col)->not->toBeNull();
        }

        $layout = CrosswordLayout::fromWords($words);
        expect($layout->rowCount())->toBeLessThanOrEqual(CrosswordLayout::MAX_ROWS)
            ->and($layout->colCount())->toBeLessThanOrEqual(CrosswordLayout::MAX_COLS)
            ->and($layout->words())->toHaveCount(4);
    }

    expect(CrosswordWord::query()->distinct()->pluck('answer')->count())->toBe(20);

    foreach (CrosswordFact::orderBy('urutan')->get() as $fact) {
        expect($fact->teks)->not->toBeEmpty()
            ->and($fact->teks)->not->toContain('[PLACEHOLDER]');
    }
});
