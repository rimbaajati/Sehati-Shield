<?php

use App\Models\AssessmentItem;
use App\Models\CrosswordWord;
use App\Models\Module;
use App\Models\ModuleCard;
use App\Models\QuizQuestion;
use Database\Seeders\ContentSeeder;

test('content seeder creates 5 placeholder modules, 3 cards & 3 quizzes each, 3 assessment items, and 7 crossword words', function () {
    $this->seed(ContentSeeder::class);

    expect(Module::count())->toBe(5)
        ->and(ModuleCard::count())->toBe(15)
        ->and(QuizQuestion::count())->toBe(15)
        ->and(AssessmentItem::count())->toBe(3)
        ->and(CrosswordWord::count())->toBe(7);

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

    foreach (CrosswordWord::all() as $word) {
        expect($word->row)->toBeNull()
            ->and($word->col)->toBeNull();
    }
});
