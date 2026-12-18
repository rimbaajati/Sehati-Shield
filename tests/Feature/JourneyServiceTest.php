<?php

use App\Models\Assessment;
use App\Models\Consent;
use App\Models\GameProgress;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\JourneyService;
use Database\Seeders\ContentSeeder;
use Illuminate\Support\Facades\DB;

test('journey service calculates statuses and progress across all stages', function () {
    $this->seed(ContentSeeder::class);

    $service = app(JourneyService::class);
    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    // 1. Baru (consent tercatat, belum pretest)
    $status = $service->forUser($user->fresh());
    expect($status->progressPercent)->toBe(0)
        ->and($status->pretestTerkirim)->toBeFalse()
        ->and($status->semuaModulSelesai)->toBeFalse()
        ->and($status->crosswordSelesai)->toBeFalse()
        ->and($status->posttestTerkirim)->toBeFalse()
        ->and($status->step('pretest')?->status)->toBe(JourneyService::STATUS_BERJALAN)
        ->and($status->step('modul')?->status)->toBe(JourneyService::STATUS_TERKUNCI)
        ->and($status->step('posttest')?->status)->toBe(JourneyService::STATUS_TERKUNCI);

    // Langkah TTS mandiri sudah dihapus: kuis TTS melekat pada tiap modul.
    expect($status->step('crossword'))->toBeNull();

    // 2. Pretest terkirim -> 33%, modul 1 berjalan, modul 2-5 terkunci
    Assessment::factory()->create([
        'user_id' => $user->id,
        'type' => 'pre',
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);

    $status = $service->forUser($user->fresh());
    expect($status->progressPercent)->toBe(33)
        ->and($status->pretestTerkirim)->toBeTrue()
        ->and($status->step('pretest')?->status)->toBe(JourneyService::STATUS_SELESAI)
        ->and($status->step('modul')?->status)->toBe(JourneyService::STATUS_BERJALAN)
        ->and($status->step('modul')?->progressText)->toBe('0 dari 6 modul')
        ->and($status->module(1)?->status)->toBe(JourneyService::STATUS_BERJALAN)
        ->and($status->module(2)?->status)->toBe(JourneyService::STATUS_TERKUNCI);

    // 3. Modul 1-6 selesai bertahap dengan skor terbaik tercatat dan modul selesai tetap terbuka
    // Rumus 3 langkah: round((1 + selesai / 6) / 3 * 100) => 39, 44, 50, 56, 61, 67.
    $expectedPercents = [1 => 39, 2 => 44, 3 => 50, 4 => 56, 5 => 61, 6 => 67];
    foreach ($expectedPercents as $moduleNumber => $expectedPercent) {
        ModuleProgress::factory()->create([
            'user_id' => $user->id,
            'module_number' => $moduleNumber,
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        QuizAttempt::factory()->create([
            'user_id' => $user->id,
            'module_number' => $moduleNumber,
            'score' => 1,
        ]);
        QuizAttempt::factory()->create([
            'user_id' => $user->id,
            'module_number' => $moduleNumber,
            'score' => 3,
        ]);

        $status = $service->forUser($user->fresh());
        expect($status->progressPercent)->toBe($expectedPercent)
            ->and($status->module($moduleNumber)?->status)->toBe(JourneyService::STATUS_SELESAI)
            ->and($status->module($moduleNumber)?->bestQuizScore)->toBe(3)
            ->and($service->authorizeStep($user->fresh(), 'modul', $moduleNumber)->allowed)->toBeTrue();

        if ($moduleNumber < 6) {
            expect($status->module($moduleNumber + 1)?->status)->toBe(JourneyService::STATUS_BERJALAN);
        }
    }

    expect($status->semuaModulSelesai)->toBeTrue()
        ->and($status->step('modul')?->status)->toBe(JourneyService::STATUS_SELESAI)
        ->and($status->step('modul')?->progressText)->toBe('6 dari 6 modul')
        ->and($status->step('posttest')?->status)->toBe(JourneyService::STATUS_BERJALAN);

    // 4. Progres TTS per modul tetap tercatat, tetapi tidak lagi menjadi langkah.
    GameProgress::factory()->create([
        'user_id' => $user->id,
        'game_type' => 'crossword',
        'module_number' => 1,
        'is_completed' => true,
        'completed_at' => now(),
    ]);

    $status = $service->forUser($user->fresh());
    expect($status->progressPercent)->toBe(67)
        ->and($status->crosswordSelesai)->toBeTrue()
        ->and($status->step('posttest')?->status)->toBe(JourneyService::STATUS_BERJALAN);

    // 5. Posttest terkirim -> 100%, semua selesai
    Assessment::factory()->create([
        'user_id' => $user->id,
        'type' => 'post',
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);

    $status = $service->forUser($user->fresh());
    expect($status->progressPercent)->toBe(100)
        ->and($status->posttestTerkirim)->toBeTrue()
        ->and($status->step('posttest')?->status)->toBe(JourneyService::STATUS_SELESAI);
});

test('user A progress does not affect user B journey status', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();
    Consent::factory()->create(['user_id' => $userA->id]);
    Consent::factory()->create(['user_id' => $userB->id]);

    Assessment::factory()->create([
        'user_id' => $userA->id,
        'type' => 'pre',
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);
    ModuleProgress::factory()->create([
        'user_id' => $userA->id,
        'module_number' => 1,
        'status' => 'completed',
    ]);

    $service = app(JourneyService::class);
    $statusB = $service->forUser($userB->fresh());

    expect($statusB->progressPercent)->toBe(0)
        ->and($statusB->pretestTerkirim)->toBeFalse()
        ->and($statusB->step('pretest')?->status)->toBe(JourneyService::STATUS_BERJALAN)
        ->and($statusB->step('modul')?->status)->toBe(JourneyService::STATUS_TERKUNCI);
});

test('beranda request executes within a reasonable query budget', function () {
    $this->seed(ContentSeeder::class);

    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);
    Assessment::factory()->create([
        'user_id' => $user->id,
        'type' => 'pre',
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);
    for ($i = 1; $i <= 6; $i++) {
        ModuleProgress::factory()->create([
            'user_id' => $user->id,
            'module_number' => $i,
            'status' => 'completed',
        ]);
        QuizAttempt::factory()->create([
            'user_id' => $user->id,
            'module_number' => $i,
            'score' => 3,
        ]);
    }

    $this->actingAs($user);

    DB::enableQueryLog();
    DB::flushQueryLog();

    $response = $this->get(route('beranda'));
    $queries = DB::getQueryLog();

    DB::disableQueryLog();

    $response->assertOk();

    // Anggaran tetap konstan (bukan N+1). Sejak panel admin ada, satu query
    // tambahan dipakai untuk membaca pengaturan pembelajaran (di-cache
    // per-permintaan oleh SettingsStore sehingga tidak berulang).
    expect(count($queries))->toBeLessThanOrEqual(11);
});
