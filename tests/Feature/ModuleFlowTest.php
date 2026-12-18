<?php

use App\Models\Assessment;
use App\Models\Consent;
use App\Models\ModuleCard;
use App\Models\ModuleProgress;
use App\Models\Setting;
use App\Models\User;
use App\Services\CrosswordService;
use App\Services\JourneyService;
use App\Services\ModuleService;
use Database\Seeders\ContentSeeder;
use Inertia\Testing\AssertableInertia as Assert;

function createUserWithSubmittedPretest(): User
{
    $user = User::factory()->create();
    Consent::factory()->create(['user_id' => $user->id]);
    Assessment::factory()->create([
        'user_id' => $user->id,
        'type' => 'pre',
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);

    return $user;
}

test('reading duration estimates at ~200 words per minute rounded up with 1 minute minimum', function () {
    $service = app(ModuleService::class);

    $shortCard = new ModuleCard([
        'title' => 'Singkat',
        'body' => 'Hanya beberapa kata saja.',
        'key_points' => [],
    ]);
    expect($service->estimateReadingMinutes([$shortCard]))->toBe(1);

    $words200 = implode(' ', array_fill(0, 198, 'kata'));
    $card200 = new ModuleCard([
        'title' => 'Judul',
        'body' => $words200,
        'key_points' => ['Poin'],
    ]);
    // Total: 1 + 198 + 1 = 200 kata => 1 menit
    expect($service->estimateReadingMinutes([$card200]))->toBe(1);

    $words201 = implode(' ', array_fill(0, 200, 'kata'));
    $card201 = new ModuleCard([
        'title' => 'Judul',
        'body' => $words201,
        'key_points' => ['Poin'],
    ]);
    // Total: 1 + 200 + 1 = 202 kata => ceil(202/200) = 2 menit
    expect($service->estimateReadingMinutes([$card201]))->toBe(2);

    $words650 = implode(' ', array_fill(0, 650, 'kata'));
    $card650 = new ModuleCard([
        'title' => 'Judul',
        'body' => $words650,
        'key_points' => [],
    ]);
    expect($service->estimateReadingMinutes([$card650]))->toBe(4);
});

test('card position saves sequentially, rejects jumping beyond furthest+1, never decreases furthest, and rejects out-of-range', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserWithSubmittedPretest();

    // Tidak boleh lompat ke kartu 3 saat furthest masih 1
    $this->actingAs($user)
        ->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 3])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('card_number');

    // Maju berurutan ke kartu 2
    $this->actingAs($user)
        ->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 2])
        ->assertOk()
        ->assertJson(['saved' => true, 'last_card' => 2, 'furthest_card' => 2, 'can_start_quiz' => false]);

    // Maju berurutan ke kartu 3 (kartu terakhir)
    $this->actingAs($user)
        ->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 3])
        ->assertOk()
        ->assertJson(['saved' => true, 'last_card' => 3, 'furthest_card' => 3, 'can_start_quiz' => true]);

    // Mundur ke kartu 1 -> last_card menjadi 1, furthest_card tetap 3
    $this->actingAs($user)
        ->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 1])
        ->assertOk()
        ->assertJson(['saved' => true, 'last_card' => 1, 'furthest_card' => 3, 'can_start_quiz' => true]);

    // Nilai di luar rentang ditolak
    $this->actingAs($user)
        ->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 0])
        ->assertUnprocessable();

    $this->actingAs($user)
        ->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 4])
        ->assertUnprocessable();

    $this->actingAs($user)
        ->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 'dua'])
        ->assertUnprocessable();

    // Modul terkunci menolak permintaan posisi (403)
    $this->actingAs($user)
        ->putJson(route('belajar.position', ['no' => 2]), ['card_number' => 1])
        ->assertForbidden();
});

test('module TTS quiz opens only after the last card and never leaks answer letters', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserWithSubmittedPretest();

    // Reader tidak membocorkan kunci jawaban.
    $readerResponse = $this->actingAs($user)->get(route('belajar.show', ['no' => 1]));
    $readerResponse->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Belajar/Show')
            ->where('module.number', 1)
            ->missing('module.cards.0.correct_index')
            ->missing('questions')
        );
    $readerResponse->assertDontSee('correct_index');

    // Sebelum kartu terakhir: papan TTS modul dialihkan ke pembaca kartu.
    $this->actingAs($user)
        ->get(route('tts.show', ['no' => 1]))
        ->assertRedirect(route('belajar.show', ['no' => 1]))
        ->assertSessionHas('journey_lock');

    // Capai kartu terakhir.
    $this->actingAs($user)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 2])->assertOk();
    $this->actingAs($user)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 3])->assertOk();

    // Papan TTS modul terbuka dan tidak memuat huruf jawaban.
    $boardResponse = $this->actingAs($user)->get(route('tts.show', ['no' => 1]));
    $boardResponse->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Tts/Show')
            ->where('moduleNumber', 1)
            ->has('board.words', 4)
            ->missing('board.answers')
        );

    $expected = app(CrosswordService::class)->layout(1)->answerMap();
    foreach ($expected as $letter) {
        // Huruf jawaban tidak boleh muncul sebagai peta isian awal.
        $boardResponse->assertDontSee('"entries":{"0,0"');
    }
});

test('module TTS quiz is graded on the server and completes the module at the passing threshold', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserWithSubmittedPretest();

    $this->actingAs($user)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 2])->assertOk();
    $this->actingAs($user)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 3])->assertOk();

    $layout = app(CrosswordService::class)->layout(1);
    $answers = $layout->answerMap();

    // Periksa papan kosong: belum ada kata benar, modul belum selesai.
    $this->actingAs($user)
        ->postJson(route('tts.check', ['no' => 1]))
        ->assertOk()
        ->assertJsonPath('correctWords', 0)
        ->assertJsonPath('totalWords', 4);

    // Isi seluruh papan dengan benar, lalu periksa.
    $this->actingAs($user)
        ->putJson(route('tts.fill', ['no' => 1]), ['entries' => $answers])
        ->assertOk();

    $this->actingAs($user)
        ->postJson(route('tts.check', ['no' => 1]))
        ->assertOk()
        ->assertJsonPath('correctWords', 4)
        ->assertJsonPath('totalWords', 4)
        ->assertJsonPath('quiz.passed', true);

    $progress = ModuleProgress::where('user_id', $user->id)->where('module_number', 1)->firstOrFail();
    expect($progress->status)->toBe('completed')
        ->and($progress->completed_at)->not->toBeNull();

    // Modul 2 kini terbuka.
    $this->actingAs($user)->get(route('belajar.show', ['no' => 2]))->assertOk();
});

test('module TTS quiz records the passing threshold from settings', function () {
    $this->seed(ContentSeeder::class);
    $admin = User::factory()->admin()->create();
    $user = createUserWithSubmittedPretest();

    // Ambang 100%: papan harus benar seluruhnya.
    Setting::put(Setting::KEY_TTS_PASSING_PERCENT, '100', 'int', $admin->id);

    expect(app(ModuleService::class)->passingPercent())->toBe(100);

    $this->actingAs($user)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 2])->assertOk();
    $this->actingAs($user)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 3])->assertOk();

    $answers = app(CrosswordService::class)->layout(1)->answerMap();

    $this->actingAs($user)
        ->putJson(route('tts.fill', ['no' => 1]), ['entries' => $answers])
        ->assertOk();

    $this->actingAs($user)
        ->postJson(route('tts.check', ['no' => 1]))
        ->assertOk()
        ->assertJsonPath('quiz.passingPercent', 100);
});

test('sequential progression across 6 modules unlocks the next module after each TTS quiz', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserWithSubmittedPretest();

    expect(app(JourneyService::class)->forUser($user->fresh())->progressPercent)->toBe(33);

    $expected = [1 => 39, 2 => 44, 3 => 50, 4 => 56, 5 => 61, 6 => 67];
    foreach ($expected as $moduleNo => $percent) {
        if ($moduleNo < 6) {
            $this->actingAs($user)->get(route('belajar.show', ['no' => $moduleNo + 1]))
                ->assertRedirect(route('beranda'));
        }

        for ($c = 2; $c <= 3; $c++) {
            $this->actingAs($user)->putJson(route('belajar.position', ['no' => $moduleNo]), ['card_number' => $c])->assertOk();
        }

        $answers = app(CrosswordService::class)->layout($moduleNo)->answerMap();

        $this->actingAs($user)->putJson(route('tts.fill', ['no' => $moduleNo]), ['entries' => $answers])->assertOk();
        $this->actingAs($user)->postJson(route('tts.check', ['no' => $moduleNo]))
            ->assertOk()
            ->assertJsonPath('quiz.passed', true);

        expect(app(JourneyService::class)->forUser($user->fresh())->progressPercent)->toBe($percent);
    }

    // Setelah keenam modul selesai, posttest terbuka.
    $this->actingAs($user)->get(route('posttest.show'))->assertOk();
});

test('teacher and admin are blocked from module TTS endpoints', function () {
    $this->seed(ContentSeeder::class);

    $noPretest = User::factory()->create();
    Consent::factory()->create(['user_id' => $noPretest->id]);

    $this->actingAs($noPretest)->get(route('belajar.show', ['no' => 1]))->assertRedirect(route('beranda'));
    $this->actingAs($noPretest)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 1])->assertForbidden();
    // Papan TTS belum boleh dimulai: dialihkan ke pembaca modul (yang lalu ke beranda).
    $this->actingAs($noPretest)
        ->get(route('tts.show', ['no' => 1]))
        ->assertRedirect(route('belajar.show', ['no' => 1]))
        ->assertSessionHas('journey_lock');
    $this->actingAs($noPretest)->postJson(route('tts.check', ['no' => 1]))->assertForbidden();

    foreach ([User::factory()->guru()->create(), User::factory()->admin()->create()] as $staff) {
        $this->actingAs($staff)->get(route('belajar.show', ['no' => 1]))->assertRedirect(route('beranda'));
        $this->actingAs($staff)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 1])->assertForbidden();
        $this->actingAs($staff)->get(route('tts.show', ['no' => 1]))->assertRedirect(route('beranda'));
        $this->actingAs($staff)->postJson(route('tts.check', ['no' => 1]))->assertForbidden();
    }
});
