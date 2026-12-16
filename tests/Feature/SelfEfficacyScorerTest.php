<?php

use App\Models\AssessmentItem;
use App\Services\SelfEfficacyScorer;

test('scorer computes total and rounded average across normal and reverse items', function () {
    $scorer = new SelfEfficacyScorer;
    $scale = AssessmentItem::defaultScale();

    $items = [
        new AssessmentItem(['item_number' => 1, 'is_reverse' => false, 'scale_min' => $scale['min'], 'scale_max' => $scale['max']]),
        new AssessmentItem(['item_number' => 2, 'is_reverse' => true, 'scale_min' => $scale['min'], 'scale_max' => $scale['max']]),
        new AssessmentItem(['item_number' => 3, 'is_reverse' => false, 'scale_min' => $scale['min'], 'scale_max' => $scale['max']]),
    ];

    // Item 1: 4 -> 4; Item 2 (reverse 1..5): 1 -> (1+5)-1 = 5; Item 3: 5 -> 5 => total 14, avg 4.67
    $result = $scorer->score($items, [
        1 => 4,
        2 => 1,
        3 => 5,
    ]);

    expect($result->totalScore)->toBe(14)
        ->and($result->averageScore)->toBe(4.67)
        ->and($result->itemCount)->toBe(3);
});

test('scorer supports arbitrary item counts and custom scale ranges', function () {
    $scorer = new SelfEfficacyScorer;

    $items = [];
    $answers = [];
    for ($i = 1; $i <= 10; $i++) {
        $items[] = new AssessmentItem([
            'item_number' => $i,
            'is_reverse' => $i % 2 === 0,
            'scale_min' => 1,
            'scale_max' => 4,
        ]);
        // Raw 1 => normal=1, reverse=(1+4)-1=4
        $answers[$i] = 1;
    }

    // 5 normal (5*1 = 5) + 5 reverse (5*4 = 20) => total 25, avg 2.5
    $result = $scorer->score($items, $answers);

    expect($result->totalScore)->toBe(25)
        ->and($result->averageScore)->toBe(2.5)
        ->and($result->itemCount)->toBe(10);
});

test('scorer rejects missing or out-of-range answers and empty items', function () {
    $scorer = new SelfEfficacyScorer;
    $item = new AssessmentItem(['item_number' => 1, 'is_reverse' => false, 'scale_min' => 1, 'scale_max' => 5]);

    expect(fn () => $scorer->score([$item], []))
        ->toThrow(InvalidArgumentException::class);

    expect(fn () => $scorer->score([$item], [1 => 6]))
        ->toThrow(InvalidArgumentException::class);

    expect(fn () => $scorer->score([], []))
        ->toThrow(InvalidArgumentException::class);
});
