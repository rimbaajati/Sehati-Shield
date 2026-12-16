<?php

use App\Models\Assessment;
use App\Models\Consent;
use App\Models\GameProgress;
use App\Models\ModuleProgress;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Route::middleware(['web', 'auth', 'consent'])->group(function () {
        Route::post('/__test/pretest/submit', fn () => response()->json(['ok' => true]))
            ->middleware('journey:pretest');
        Route::post('/__test/belajar/{no}/submit', fn () => response()->json(['ok' => true]))
            ->middleware('journey:modul');
        Route::post('/__test/tts/submit', fn () => response()->json(['ok' => true]))
            ->middleware('journey:tts');
        Route::post('/__test/posttest/submit', fn () => response()->json(['ok' => true]))
            ->middleware('journey:posttest');
    });
});

test('locked pages redirect GET to beranda with reason and return 403 on POST', function () {
    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get('/belajar/1')
        ->assertRedirect(route('beranda'))
        ->assertSessionHas('journey_lock');

    $this->actingAs($user)
        ->get('/belajar/2')
        ->assertRedirect(route('beranda'))
        ->assertSessionHas('journey_lock');

    $this->actingAs($user)
        ->get('/posttest')
        ->assertRedirect(route('beranda'))
        ->assertSessionHas('journey_lock');

    // POST ke endpoint terkunci ditolak dengan 403 (termasuk posttest sebelum TTS selesai)
    $this->actingAs($user)
        ->post('/__test/belajar/1/submit')
        ->assertForbidden();

    $this->actingAs($user)
        ->post('/__test/tts/submit')
        ->assertForbidden();

    $this->actingAs($user)
        ->postJson('/__test/posttest/submit')
        ->assertForbidden()
        ->assertJsonStructure(['message']);
});

test('sequential module lock denies modul 2 until modul 1 is completed and allows reopening completed modules', function () {
    $this->seed(ContentSeeder::class);

    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);
    Assessment::factory()->create([
        'user_id' => $user->id,
        'type' => 'pre',
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);

    $this->actingAs($user)->get('/belajar/1')->assertOk();

    $this->actingAs($user)
        ->get('/belajar/2')
        ->assertRedirect(route('beranda'))
        ->assertSessionHas('journey_lock');

    $this->actingAs($user)
        ->post('/__test/belajar/2/submit')
        ->assertForbidden();

    // Selesaikan modul 1
    ModuleProgress::factory()->create([
        'user_id' => $user->id,
        'module_number' => 1,
        'status' => 'completed',
    ]);

    // Modul 1 masih bisa dibuka ulang, dan Modul 2 sekarang terbuka
    $this->actingAs($user)->get('/belajar/1')->assertOk();
    $this->actingAs($user)->get('/belajar/2')->assertOk();
    $this->actingAs($user)->post('/__test/belajar/2/submit')->assertOk();

    // Nomor modul di luar 1-5 mengembalikan 404
    $this->actingAs($user)->get('/belajar/6')->assertNotFound();
    $this->actingAs($user)->get('/belajar/abc')->assertNotFound();
});

test('posttest POST is denied until all 5 modules complete and stays open after them', function () {
    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);
    Assessment::factory()->create([
        'user_id' => $user->id,
        'type' => 'pre',
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);

    for ($i = 1; $i <= 4; $i++) {
        ModuleProgress::factory()->create([
            'user_id' => $user->id,
            'module_number' => $i,
            'status' => 'completed',
        ]);
    }

    // Modul 1-4 selesai: posttest masih terkunci.
    $this->actingAs($user)->post('/__test/posttest/submit')->assertForbidden();

    // Selesaikan modul ke-5 (kuis TTS termasuk di dalamnya) -> posttest terbuka.
    ModuleProgress::factory()->create([
        'user_id' => $user->id,
        'module_number' => 5,
        'status' => 'completed',
    ]);

    $this->actingAs($user)->get('/posttest')->assertOk();
    $this->actingAs($user)->post('/__test/posttest/submit')->assertOk();
});

test('submitted pretest and posttest redirect GET to hasil and reject resubmit with 403', function () {
    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);
    Assessment::factory()->create([
        'user_id' => $user->id,
        'type' => 'pre',
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);

    $this->actingAs($user)
        ->get('/pretest')
        ->assertRedirect(route('hasil.show'))
        ->assertSessionHas('journey_lock');

    $this->actingAs($user)
        ->post('/__test/pretest/submit')
        ->assertForbidden();

    for ($i = 1; $i <= 5; $i++) {
        ModuleProgress::factory()->create([
            'user_id' => $user->id,
            'module_number' => $i,
            'status' => 'completed',
        ]);
    }
    GameProgress::factory()->create([
        'user_id' => $user->id,
        'game_type' => 'crossword',
        'is_completed' => true,
    ]);
    Assessment::factory()->create([
        'user_id' => $user->id,
        'type' => 'post',
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);

    $this->actingAs($user)
        ->get('/posttest')
        ->assertRedirect(route('hasil.show'))
        ->assertSessionHas('journey_lock');

    $this->actingAs($user)
        ->post('/__test/posttest/submit')
        ->assertForbidden();
});

test('locked tab pages render friendly locked state without leaking content props and hasil stays open', function () {
    $this->seed(ContentSeeder::class);

    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get('/belajar')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Belajar')
            ->where('locked', true)
            ->where('modules', [])
            ->whereType('lockedReason', 'string')
        );

    // Tab TTS kini berupa daftar kuis modul; isi papan tidak dikirim saat terkunci.
    $this->actingAs($user)
        ->get('/tts')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Tts/Index')
            ->missing('words')
            ->missing('board')
        );

    $this->actingAs($user)
        ->get('/hasil')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Hasil')
            ->where('journeyStatus.progressPercent', 0)
        );
});

test('teacher and admin do not receive journey data and never enter the participant journey', function () {
    $guru = User::factory()->guru()->create();
    $admin = User::factory()->admin()->create();

    // Guru diarahkan ke area guru (bukan lagi halaman sementara).
    $this->actingAs($guru)
        ->get('/beranda')
        ->assertRedirect(route('guru.dashboard'));

    // Admin diarahkan ke panel admin (bukan halaman peserta).
    $this->actingAs($admin)
        ->get('/beranda')
        ->assertRedirect(route('admin.dashboard'));

    foreach ([$guru, $admin] as $staff) {
        expect($staff->isParticipant())->toBeFalse();

        $this->actingAs($staff)->get('/belajar')->assertRedirect(route('beranda'));
        $this->actingAs($staff)->get('/tts')->assertRedirect(route('beranda'));
        $this->actingAs($staff)->get('/hasil')->assertRedirect(route('beranda'));
        $this->actingAs($staff)->get('/pretest')->assertRedirect(route('beranda'));
        $this->actingAs($staff)->get('/posttest')->assertRedirect(route('beranda'));
    }
});
