<?php

use App\Models\AssessmentItem;
use App\Models\CrosswordFact;
use App\Models\CrosswordWord;
use App\Models\Module;
use App\Models\ModuleCard;
use App\Models\QuizQuestion;
use App\Services\CrosswordLayout;
use Database\Seeders\ContentSeeder;

test('content seeder creates 5 placeholder modules, 3 assessment items, validated crossword words, and 3 placeholder facts', function () {
    $this->seed(ContentSeeder::class);

    expect(Module::count())->toBe(5)
        ->and(ModuleCard::count())->toBe(15)
        ->and(QuizQuestion::count())->toBe(15)
        ->and(AssessmentItem::count())->toBe(3)
        ->and(CrosswordWord::count())->toBe(8)
        ->and(CrosswordFact::count())->toBe(3);

    foreach (Module::with(['cards', 'quizQuestions'])->get() as $module) {
        expect($module->title)->toStartWith('[PLACEHOLDER]')
            ->and($module->cards)->toHaveCount(3)
            ->and($module->quizQuestions)->toHaveCount(3);

        foreach ($module->cards as $card) {
            expect($card->title)->toStartWith('[PLACEHOLDER]')
                ->and($card->body)->toStartWith('[PLACEHOLDER]');
        }

        foreach ($module->quizQuestions as $question) {
            expect($question->question)->toStartWith('[PLACEHOLDER]')
                ->and($question->explanation)->toStartWith('[PLACEHOLDER]');
        }
    }

    foreach (AssessmentItem::orderBy('item_number')->get() as $index => $item) {
        $expectedNo = $index + 1;
        expect($item->statement)->toBe("[BUTIR PLACEHOLDER {$expectedNo}]")
            ->and($item->scale_min)->toBe(1)
            ->and($item->scale_max)->toBe(5)
            ->and($item->scale_labels)->toHaveCount(5);
    }

    $words = CrosswordWord::orderBy('number')->get();
    foreach ($words as $word) {
        expect($word->row)->not->toBeNull()
            ->and($word->col)->not->toBeNull();
    }

    $layout = CrosswordLayout::fromWords($words);
    expect($layout->rowCount())->toBeLessThanOrEqual(CrosswordLayout::MAX_ROWS)
        ->and($layout->colCount())->toBeLessThanOrEqual(CrosswordLayout::MAX_COLS)
        ->and($layout->words())->toHaveCount(8);

    foreach (CrosswordFact::orderBy('urutan')->get() as $fact) {
        expect($fact->teks)->toStartWith('[PLACEHOLDER]');
    }
});
