<?php

use App\Models\Assessment;
use App\Models\Consent;
use App\Models\GameProgress;
use App\Models\ModuleProgress;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\Admin\AdminMetricsService;

beforeEach(function () {
    $this->metrics = app(AdminMetricsService::class);
});

test('overview counts only participants and separates consent status', function () {
    User::factory()->guru()->create();
    User::factory()->admin()->create();

    $consented = User::factory()->create();
    Consent::factory()->create(['user_id' => $consented->id]);

    User::factory()->count(2)->create();

    $overview = $this->metrics->overview();

    expect($overview['totalPeserta'])->toBe(3)
        ->and($overview['pesertaConsent'])->toBe(1)
        ->and($overview['pesertaBelumConsent'])->toBe(2);
});

test('average scores ignore drafts and participants without posttest', function () {
    $a = User::factory()->create();
    $b = User::factory()->create();

    Assessment::factory()->create([
        'user_id' => $a->id, 'type' => 'pre', 'status' => 'submitted', 'total_score' => 80, 'average_score' => 4.0,
    ]);
    Assessment::factory()->create([
        'user_id' => $b->id, 'type' => 'pre', 'status' => 'submitted', 'total_score' => 60, 'average_score' => 3.0,
    ]);

    // Draft posttest tidak boleh dihitung.
    Assessment::factory()->create([
        'user_id' => $a->id, 'type' => 'post', 'status' => 'draft', 'total_score' => 0, 'average_score' => 0,
    ]);

    $scores = $this->metrics->selfEfficacy();

    expect($scores['pretestRata'])->toBe(3.5)
        ->and($scores['posttestRata'])->toBeNull()
        ->and($scores['selisihRata'])->toBeNull()
        ->and($scores['jumlahPasangan'])->toBe(0);
});

test('difference is computed only from participants who submitted both tests', function () {
    $complete = User::factory()->create();
    $partial = User::factory()->create();

    Assessment::factory()->create(['user_id' => $complete->id, 'type' => 'pre', 'status' => 'submitted', 'total_score' => 70, 'average_score' => 3.0]);
    Assessment::factory()->create(['user_id' => $complete->id, 'type' => 'post', 'status' => 'submitted', 'total_score' => 90, 'average_score' => 4.0]);
    Assessment::factory()->create(['user_id' => $partial->id, 'type' => 'pre', 'status' => 'submitted', 'total_score' => 50, 'average_score' => 2.0]);

    $scores = $this->metrics->selfEfficacy();

    expect($scores['jumlahPasangan'])->toBe(1)
        ->and($scores['selisihRata'])->toBe(20.0);
});

test('funnel counts participants who finish every journey step', function () {
    $finished = User::factory()->create();
    $half = User::factory()->create();

    foreach ([$finished, $half] as $user) {
        Consent::factory()->create(['user_id' => $user->id]);
        Assessment::factory()->create(['user_id' => $user->id, 'type' => 'pre', 'status' => 'submitted', 'average_score' => 3.0, 'total_score' => 60]);
    }

    for ($n = 1; $n <= 6; $n++) {
        ModuleProgress::factory()->create([
            'user_id' => $finished->id, 'module_number' => $n, 'status' => 'completed', 'completed_at' => now(),
        ]);
    }

    GameProgress::factory()->create(['user_id' => $finished->id, 'game_type' => 'crossword', 'is_completed' => true, 'completed_at' => now()]);
    Assessment::factory()->create(['user_id' => $finished->id, 'type' => 'post', 'status' => 'submitted', 'average_score' => 4.0, 'total_score' => 80]);

    $funnel = collect($this->metrics->funnel())->keyBy('key');

    expect($funnel['consent']['jumlah'])->toBe(2)
        ->and($funnel['pretest']['jumlah'])->toBe(2)
        ->and($funnel['modul']['jumlah'])->toBe(1)
        ->and($funnel['tts']['jumlah'])->toBe(1)
        ->and($funnel['posttest']['jumlah'])->toBe(1)
        ->and($this->metrics->overview()['pesertaSelesaiPenuh'])->toBe(1);
});

test('efficacy distribution uses the research threshold of 72.9', function () {
    $low = User::factory()->create();
    $high = User::factory()->create();

    Assessment::factory()->create(['user_id' => $low->id, 'type' => 'pre', 'status' => 'submitted', 'average_score' => 2.5, 'total_score' => 57]);
    Assessment::factory()->create(['user_id' => $high->id, 'type' => 'pre', 'status' => 'submitted', 'average_score' => 4.2, 'total_score' => 96]);

    $distribution = $this->metrics->efficacyDistribution();

    expect($distribution['pretest']['rendah'])->toBe(1)
        ->and($distribution['pretest']['tinggi'])->toBe(1);
});

test('per-class report scopes participants to their class', function () {
    $classA = SchoolClass::factory()->create(['name' => 'Kelas A']);
    $classB = SchoolClass::factory()->create(['name' => 'Kelas B']);

    User::factory()->count(2)->create(['class_id' => $classA->id]);
    User::factory()->create(['class_id' => $classB->id]);

    $rows = collect($this->metrics->perClass())->keyBy('nama_kelas');

    expect($rows['Kelas A']['jumlah_peserta'])->toBe(2)
        ->and($rows['Kelas B']['jumlah_peserta'])->toBe(1);
});
