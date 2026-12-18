<?php

use App\Models\Assessment;
use App\Models\Consent;
use App\Models\CrosswordWord;
use App\Models\User;
use App\Services\JourneyService;
use App\Services\ModuleService;
use Database\Seeders\ContentSeeder;

beforeEach(function () {
    $this->seed(ContentSeeder::class);
});

test('module quiz size follows the TTS board, not the retired multiple-choice quiz', function () {
    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    Assessment::factory()->create([
        'user_id' => $user->id,
        'type' => 'pre',
        'status' => 'submitted',
        'total_score' => 70,
        'average_score' => 3.0,
        'submitted_at' => now(),
    ]);

    $journey = app(JourneyService::class)->forUser($user->fresh());

    $expectedCounts = [1 => 4, 2 => 4, 3 => 4, 4 => 2, 5 => 4, 6 => 2];

    for ($moduleNumber = 1; $moduleNumber <= JourneyService::TOTAL_MODULES; $moduleNumber++) {
        $words = CrosswordWord::query()->where('module_number', $moduleNumber)->count();

        expect($words)->toBe($expectedCounts[$moduleNumber])
            ->and($journey->module($moduleNumber)?->jumlahSoal)->toBe($words);
    }

    // Pembaca modul memakai sumber yang sama.
    $reader = app(ModuleService::class)->getReaderData($user->fresh(), 1);
    expect($reader['questionCount'])->toBe(4);
});

test('quiz attempts and scores still work against the TTS board size', function () {
    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    Assessment::factory()->create([
        'user_id' => $user->id,
        'type' => 'pre',
        'status' => 'submitted',
        'total_score' => 70,
        'average_score' => 3.0,
        'submitted_at' => now(),
    ]);

    // Selesaikan modul 1 melalui kuis TTS agar skor tercatat 4 dari 4.
    $moduleService = app(ModuleService::class);
    for ($card = 1; $card <= 3; $card++) {
        $moduleService->savePosition($user, 1, $card);
    }

    $result = $moduleService->recordCrosswordQuiz($user, 1, 4, 4);

    expect($result['passed'])->toBeTrue()
        ->and($result['score'])->toBe(4)
        ->and($result['total'])->toBe(4)
        ->and($result['percent'])->toBe(100);

    $journey = app(JourneyService::class)->forUser($user->fresh());
    expect($journey->module(1)?->skorTerbaik)->toBe(4)
        ->and($journey->module(1)?->jumlahSoal)->toBe(4);
});
