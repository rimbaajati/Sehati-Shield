<?php

use App\Models\Assessment;
use App\Models\AuditLog;
use App\Models\Consent;
use App\Models\CrosswordWord;
use App\Models\GameProgress;
use App\Models\ModuleProgress;
use App\Models\Setting;
use App\Models\User;
use App\Services\CrosswordService;
use App\Services\JourneyService;
use Database\Seeders\ContentSeeder;
use Inertia\Testing\AssertableInertia as Assert;

test('admin can configure posttest schedule via min days and open timestamp', function () {
    $this->seed(ContentSeeder::class);

    $admin = User::factory()->admin()->create();
    $participant = User::factory()->create();
    Consent::factory()->create(['user_id' => $participant->id]);

    // Pretest dikirim 2 hari yang lalu, seluruh modul 1..6 sudah selesai.
    Assessment::factory()->create([
        'user_id' => $participant->id,
        'type' => 'pre',
        'status' => 'submitted',
        'total_score' => 70,
        'submitted_at' => now()->subDays(2),
    ]);

    foreach (range(1, 6) as $moduleNumber) {
        ModuleProgress::factory()->create([
            'user_id' => $participant->id,
            'module_number' => $moduleNumber,
            'status' => 'completed',
            'completed_at' => now()->subDay(),
        ]);
    }

    // 1. Admin atur jeda minimal 7 hari setelah pretest -> posttest terkunci.
    $this->actingAs($admin)
        ->put('/admin/pengaturan', [
            'modules_sequential' => true,
            'tts_hint_limit' => 3,
            'tts_passing_percent' => 100,
            'posttest_min_days' => 7,
            'posttest_open_at' => null,
        ])
        ->assertRedirect();

    expect(Setting::str(Setting::KEY_POSTTEST_MIN_DAYS))->toBe('7')
        ->and(AuditLog::query()->where('action', 'setting.update')->exists())->toBeTrue();

    $journey = app(JourneyService::class)->forUser($participant->fresh());
    expect($journey->step('posttest')?->status)->toBe(JourneyService::STATUS_TERKUNCI)
        ->and($journey->step('posttest')?->lockedReason)->toContain('terbuka');

    $this->actingAs($participant)->get('/posttest')->assertRedirect('/beranda');

    // 2. Admin ubah jeda jadi 2 hari, namun jadwalkan buka besok -> tetap terkunci sampai tanggal buka.
    $this->actingAs($admin)
        ->put('/admin/pengaturan', [
            'modules_sequential' => true,
            'tts_hint_limit' => 3,
            'tts_passing_percent' => 100,
            'posttest_min_days' => 2,
            'posttest_open_at' => now()->addDay()->format('Y-m-d\TH:i'),
        ])
        ->assertRedirect();

    $journey = app(JourneyService::class)->forUser($participant->fresh());
    expect($journey->step('posttest')?->status)->toBe(JourneyService::STATUS_TERKUNCI);

    // 3. Admin majukan tanggal buka ke waktu sekarang -> posttest terbuka.
    $this->actingAs($admin)
        ->put('/admin/pengaturan', [
            'modules_sequential' => true,
            'tts_hint_limit' => 3,
            'tts_passing_percent' => 100,
            'posttest_min_days' => 2,
            'posttest_open_at' => now()->subMinute()->format('Y-m-d\TH:i'),
        ])
        ->assertRedirect();

    $journey = app(JourneyService::class)->forUser($participant->fresh());
    expect($journey->step('posttest')?->status)->toBe(JourneyService::STATUS_BERJALAN);

    $this->actingAs($participant)->get('/posttest')->assertOk();
});

test('participant can record and update hpv vaccination history via consent and profile', function () {
    $user = User::factory()->create(['hpv_vaccination_history' => null]);

    $this->actingAs($user)
        ->post('/persetujuan', [
            'agreed' => true,
            'hpv_vaccination_history' => User::HPV_VACCINATION_BELUM,
        ])
        ->assertRedirect('/beranda');

    expect($user->fresh()->hpv_vaccination_history)->toBe(User::HPV_VACCINATION_BELUM);

    $this->actingAs($user)
        ->patch('/profil', [
            'name' => $user->name,
            'hpv_vaccination_history' => User::HPV_VACCINATION_PERNAH,
        ])
        ->assertRedirect();

    expect($user->fresh()->hpv_vaccination_history)->toBe(User::HPV_VACCINATION_PERNAH);
});

test('official 20-word crossword game works end to end without polluting module tts words', function () {
    $this->seed(ContentSeeder::class);

    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get('/game/crossword')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Tts/Show')
            ->where('moduleNumber', 0)
            ->where('isFullPuzzle', true)
            ->has('board.words', 20)
        );

    // Ambil kunci jawaban resmi 20 kata lewat answerMap().
    $entries = app(CrosswordService::class)->layout(0)->answerMap();
    expect($entries)->not->toBeEmpty();

    $firstCellKey = (string) array_key_first($entries);

    // Uji hint dulu pada salah satu sel valid.
    $this->actingAs($user)
        ->postJson('/game/crossword/hint', ['cell' => $firstCellKey])
        ->assertOk()
        ->assertJsonStructure(['letter', 'hintsUsed', 'hintsRemaining']);

    // Isi seluruh 20 kata dengan benar dan periksa.
    $this->actingAs($user)
        ->putJson('/game/crossword/isi', ['entries' => $entries])
        ->assertOk()
        ->assertJsonPath('completed', true);

    $this->actingAs($user)
        ->postJson('/game/crossword/periksa')
        ->assertOk()
        ->assertJson([
            'correctWords' => 20,
            'totalWords' => 20,
            'incorrectCells' => [],
        ]);

    $fullProgress = GameProgress::query()
        ->where('user_id', $user->id)
        ->where('game_type', CrosswordService::FULL_GAME_TYPE)
        ->where('module_number', 0)
        ->first();

    expect($fullProgress)->not->toBeNull()
        ->and($fullProgress->is_completed)->toBeTrue()
        ->and(GameProgress::query()->where('user_id', $user->id)->where('game_type', 'crossword')->exists())->toBeFalse()
        ->and(CrosswordWord::query()->count())->toBe(20);

    // Uji ulangi mereset progres papan TTS lengkap lalu uji ungkap lewat endpoint HTTP.
    $this->actingAs($user)
        ->postJson('/game/crossword/ulangi')
        ->assertOk()
        ->assertJson([
            'selesai' => false,
            'entries' => [],
        ]);

    $this->actingAs($user)
        ->postJson('/game/crossword/ungkap')
        ->assertOk()
        ->assertJson(['revealed' => true]);
});

test('hasil page and responden export reflect official self-efficacy category and 20-word score anonymously', function () {
    $this->seed(ContentSeeder::class);

    $admin = User::factory()->admin()->create();
    $participant = User::factory()->create([
        'username' => 'sitiRahasia99',
        'name' => 'Siti Rahasia',
        'hpv_vaccination_history' => User::HPV_VACCINATION_PERNAH,
    ]);
    Consent::factory()->create(['user_id' => $participant->id]);

    Assessment::factory()->create([
        'user_id' => $participant->id,
        'type' => 'pre',
        'status' => 'submitted',
        'total_score' => 70,
        'average_score' => 2.92,
        'submitted_at' => now()->subDays(6)->startOfDay(),
    ]);
    Assessment::factory()->create([
        'user_id' => $participant->id,
        'type' => 'post',
        'status' => 'submitted',
        'total_score' => 86,
        'average_score' => 3.58,
        'submitted_at' => now()->startOfDay(),
    ]);

    $entries = app(CrosswordService::class)->layout(0)->answerMap();

    GameProgress::factory()->create([
        'user_id' => $participant->id,
        'game_type' => CrosswordService::FULL_GAME_TYPE,
        'module_number' => 0,
        'saved_entries' => $entries,
        'is_completed' => true,
        'completed_at' => now(),
    ]);

    $this->actingAs($participant)
        ->get('/hasil')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Hasil')
            ->where('selfEfficacySummary.pre.totalScore', 70)
            ->where('selfEfficacySummary.pre.category', 'rendah')
            ->where('selfEfficacySummary.post.totalScore', 86)
            ->where('selfEfficacySummary.post.category', 'tinggi')
            ->where('selfEfficacySummary.delta', 16)
            ->where('ttsSummary.fullPuzzleScore', 20)
            ->where('ttsSummary.fullPuzzleTotal', 20)
            ->where('ttsSummary.fullPuzzleCompleted', true)
        );

    $response = $this->actingAs($admin)->get('/admin/ekspor/responden');
    $response->assertOk();

    $csv = $response->getContent();
    expect($csv)->not->toContain('sitiRahasia99')
        ->and($csv)->not->toContain('Siti Rahasia')
        ->and($csv)->toContain('pernah')
        ->and($csv)->toContain('rendah')
        ->and($csv)->toContain('tinggi');
});
