<?php

use App\Models\Assessment;
use App\Models\Consent;
use App\Models\Setting;
use App\Models\User;
use App\Services\CrosswordService;
use App\Services\JourneyService;
use Database\Seeders\ContentSeeder;

beforeEach(function () {
    $this->seed(ContentSeeder::class);
});

function participantReadyForModules(): User
{
    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);
    Assessment::factory()->create([
        'user_id' => $user->id, 'type' => 'pre', 'status' => 'submitted',
        'total_score' => 70, 'average_score' => 3.0, 'submitted_at' => now(),
    ]);

    return $user;
}

test('modules are sequential by default', function () {
    $user = participantReadyForModules();

    $journey = app(JourneyService::class)->forUser($user);

    expect($journey->module(1)->status)->toBe(JourneyService::STATUS_BERJALAN)
        ->and($journey->module(2)->status)->toBe(JourneyService::STATUS_TERKUNCI)
        ->and($journey->module(3)->status)->toBe(JourneyService::STATUS_TERKUNCI);
});

test('admin setting opens every module after the pretest', function () {
    $admin = User::factory()->admin()->create();
    $user = participantReadyForModules();

    $this->actingAs($admin)
        ->put('/admin/pengaturan', ['modules_sequential' => false, 'tts_hint_limit' => 3, 'tts_passing_percent' => 80])
        ->assertRedirect();

    $journey = app(JourneyService::class)->forUser($user);

    foreach ([1, 2, 3, 4, 5] as $number) {
        expect($journey->module($number)->status)->toBe(JourneyService::STATUS_BERJALAN);
    }

    // Middleware server juga ikut terbuka: modul 3 dapat diakses langsung.
    $this->actingAs($user)->get('/belajar/3')->assertOk();
});

test('turning sequential back on relocks later modules', function () {
    $admin = User::factory()->admin()->create();
    $user = participantReadyForModules();

    Setting::put(Setting::KEY_MODULES_SEQUENTIAL, '0', 'bool', $admin->id);
    $this->actingAs($user)->get('/belajar/4')->assertOk();

    Setting::put(Setting::KEY_MODULES_SEQUENTIAL, '1', 'bool', $admin->id);
    $this->actingAs($user)->get('/belajar/4')->assertRedirect(route('beranda'));
});

test('hint limit setting overrides the config default', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put('/admin/pengaturan', ['modules_sequential' => true, 'tts_hint_limit' => 7, 'tts_passing_percent' => 80])
        ->assertRedirect();

    expect(app(CrosswordService::class)->hintLimit())->toBe(7);

    Setting::put(Setting::KEY_TTS_HINT_LIMIT, '1', 'int', $admin->id);

    expect(app(CrosswordService::class)->hintLimit())->toBe(1);
});
