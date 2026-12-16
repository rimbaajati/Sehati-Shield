<?php

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\Consent;
use App\Models\GameProgress;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\User;

test('user A cannot read or write user B models via policies', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $consentB = Consent::factory()->create(['user_id' => $userB->id]);
    $assessmentB = Assessment::factory()->create(['user_id' => $userB->id, 'type' => 'pre']);
    $answerB = AssessmentAnswer::factory()->create([
        'assessment_id' => $assessmentB->id,
        'item_number' => 1,
        'value' => 3,
    ]);
    $moduleProgressB = ModuleProgress::factory()->create([
        'user_id' => $userB->id,
        'module_number' => 1,
    ]);
    $quizAttemptB = QuizAttempt::factory()->create([
        'user_id' => $userB->id,
        'module_number' => 1,
    ]);
    $gameProgressB = GameProgress::factory()->create([
        'user_id' => $userB->id,
        'game_type' => 'crossword',
    ]);

    foreach ([$consentB, $assessmentB, $answerB, $moduleProgressB, $quizAttemptB, $gameProgressB] as $modelB) {
        expect($userA->can('view', $modelB))->toBeFalse()
            ->and($userA->can('update', $modelB))->toBeFalse()
            ->and($userA->can('delete', $modelB))->toBeFalse();

        expect($userB->can('view', $modelB))->toBeTrue()
            ->and($userB->can('update', $modelB))->toBeTrue()
            ->and($userB->can('delete', $modelB))->toBeTrue();
    }
});

test('teacher A cannot access or modify class owned by teacher B', function () {
    $teacherA = User::factory()->guru()->create();
    $teacherB = User::factory()->guru()->create();

    $classB = SchoolClass::factory()->create(['teacher_id' => $teacherB->id]);

    expect($teacherA->can('view', $classB))->toBeFalse()
        ->and($teacherA->can('update', $classB))->toBeFalse()
        ->and($teacherA->can('delete', $classB))->toBeFalse();

    expect($teacherB->can('view', $classB))->toBeTrue()
        ->and($teacherB->can('update', $classB))->toBeTrue()
        ->and($teacherB->can('delete', $classB))->toBeTrue();
});
