<?php

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\AssessmentItem;
use App\Models\Consent;
use App\Models\CrosswordWord;
use App\Models\GameProgress;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\CrosswordService;
use App\Services\JourneyService;
use App\Services\SelfEfficacyScorer;
use Database\Seeders\ContentSeeder;

test('sehati:progres sets expected state for every step and is idempotent in local environment', function () {
    $this->seed(ContentSeeder::class);

    $user = User::factory()->create(['username' => 'Nadia048']);
    Consent::factory()->create(['user_id' => $user->id]);

    app()->detectEnvironment(fn () => 'local');

    try {
        $service = app(JourneyService::class);

        $this->artisan('sehati:progres', ['username' => 'Nadia048', 'langkah' => 'pretest'])
            ->assertSuccessful();
        $journey = $service->forUser($user->fresh());
        $preAssessment = Assessment::where('user_id', $user->id)->where('type', 'pre')->firstOrFail();
        $items = AssessmentItem::orderBy('item_number')->get();
        $answersMap = $preAssessment->answers()->pluck('value', 'item_number')->map(fn ($v) => (int) $v)->all();
        $expectedScore = app(SelfEfficacyScorer::class)->score($items, $answersMap);

        expect($journey->progressPercent)->toBe(33)
            ->and($journey->pretestTerkirim)->toBeTrue()
            ->and($preAssessment->instrument_version)->toBe(config('sehati.instrument_version'))
            ->and($preAssessment->total_score)->toBe($expectedScore->totalScore)
            ->and((float) $preAssessment->average_score)->toBe($expectedScore->averageScore)
            ->and(AssessmentAnswer::count())->toBe($items->count());

        $this->artisan('sehati:progres', ['username' => 'Nadia048', 'langkah' => 'modul:3'])
            ->assertSuccessful();
        // Idempoten saat dijalankan ulang
        $this->artisan('sehati:progres', ['username' => 'Nadia048', 'langkah' => 'modul:3'])
            ->assertSuccessful();
        $journey = $service->forUser($user->fresh());
        $mod2Progress = ModuleProgress::where('user_id', $user->id)->where('module_number', 2)->firstOrFail();
        $mod2Attempt = QuizAttempt::where('user_id', $user->id)->where('module_number', 2)->firstOrFail();
        // Kuis modul kini berupa TTS: jumlah soal = jumlah kata pada papan modul tersebut.
        $mod2Words = CrosswordWord::where('module_number', 2)->count();

        expect($journey->progressPercent)->toBe(53)
            ->and(ModuleProgress::where('user_id', $user->id)->count())->toBe(3)
            ->and($mod2Progress->last_card)->toBe(3)
            ->and($mod2Progress->furthest_card)->toBe(3)
            ->and($mod2Progress->completed_at)->not->toBeNull()
            ->and(QuizAttempt::where('user_id', $user->id)->count())->toBe(3)
            ->and($mod2Attempt->total_questions)->toBe($mod2Words)
            ->and($mod2Attempt->score)->toBe($mod2Words);

        $this->artisan('sehati:progres', ['username' => 'Nadia048', 'langkah' => 'tts'])
            ->assertSuccessful();
        $journey = $service->forUser($user->fresh());
        // Progres TTS modul 1 tetap tersimpan sebagai bagian dari kuis modul.
        $ttsProgress = GameProgress::where('user_id', $user->id)
            ->where('game_type', 'crossword')
            ->where('module_number', 1)
            ->firstOrFail();
        $expectedMap = app(CrosswordService::class)->layout(1)->answerMap();
        expect($journey->progressPercent)->toBe(67)
            ->and($journey->semuaModulSelesai)->toBeTrue()
            ->and($journey->crosswordSelesai)->toBeTrue()
            ->and($ttsProgress->hints_used)->toBe(0)
            ->and($ttsProgress->revealed)->toBeFalse()
            ->and($ttsProgress->completed_at)->not->toBeNull()
            ->and($ttsProgress->saved_entries)->toEqualCanonicalizing($expectedMap);

        $this->artisan('sehati:progres', ['username' => 'Nadia048', 'langkah' => 'posttest'])
            ->assertSuccessful();
        $journey = $service->forUser($user->fresh());
        expect($journey->progressPercent)->toBe(100)
            ->and($journey->posttestTerkirim)->toBeTrue();

        $this->artisan('sehati:progres', ['username' => 'Nadia048', 'langkah' => 'baru'])
            ->assertSuccessful();
        $journey = $service->forUser($user->fresh());
        expect($journey->progressPercent)->toBe(0)
            ->and(Assessment::where('user_id', $user->id)->count())->toBe(0)
            ->and(Consent::where('user_id', $user->id)->count())->toBe(1);
    } finally {
        app()->detectEnvironment(fn () => 'testing');
    }
});

test('sehati:reset clears user progress while preserving account and consent in local environment', function () {
    $this->seed(ContentSeeder::class);

    $user = User::factory()->create(['username' => 'Nadia048']);
    Consent::factory()->create(['user_id' => $user->id]);

    app()->detectEnvironment(fn () => 'local');

    try {
        $this->artisan('sehati:progres', ['username' => 'Nadia048', 'langkah' => 'posttest'])
            ->assertSuccessful();

        $this->artisan('sehati:reset', ['username' => 'Nadia048'])
            ->assertSuccessful();

        expect(User::where('username', 'Nadia048')->exists())->toBeTrue()
            ->and(Consent::where('user_id', $user->id)->count())->toBe(1)
            ->and(Assessment::where('user_id', $user->id)->count())->toBe(0)
            ->and(AssessmentAnswer::count())->toBe(0)
            ->and(ModuleProgress::where('user_id', $user->id)->count())->toBe(0)
            ->and(QuizAttempt::where('user_id', $user->id)->count())->toBe(0)
            ->and(GameProgress::where('user_id', $user->id)->count())->toBe(0);
    } finally {
        app()->detectEnvironment(fn () => 'testing');
    }
});

test('local artisan progress commands refuse to run outside local environment', function () {
    $user = User::factory()->create(['username' => 'Nadia048']);
    Consent::factory()->create(['user_id' => $user->id]);

    app()->detectEnvironment(fn () => 'production');

    try {
        $this->artisan('sehati:progres', ['username' => 'Nadia048', 'langkah' => 'pretest'])
            ->expectsOutputToContain('APP_ENV=local')
            ->assertFailed();

        $this->artisan('sehati:reset', ['username' => 'Nadia048'])
            ->expectsOutputToContain('APP_ENV=local')
            ->assertFailed();

        expect(Assessment::where('user_id', $user->id)->count())->toBe(0);
    } finally {
        app()->detectEnvironment(fn () => 'testing');
    }
});
