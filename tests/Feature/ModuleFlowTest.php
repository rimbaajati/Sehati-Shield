<?php

use App\Models\Assessment;
use App\Models\Consent;
use App\Models\Module;
use App\Models\ModuleCard;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\User;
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

test('quiz is locked until last card is reached and props never leak correct_index or explanation', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserWithSubmittedPretest();

    // GET reader tidak mengirim soal atau jawaban benar atau penjelasan
    $readerResponse = $this->actingAs($user)->get(route('belajar.show', ['no' => 1]));
    $readerResponse->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Belajar/Show')
            ->where('module.number', 1)
            ->missing('module.cards.0.correct_index')
            ->missing('questions')
        );
    $readerResponse->assertDontSee('correct_index');
    $readerResponse->assertDontSee('Penjelasan jawaban soal');

    // Sebelum mencapai kartu terakhir: GET kuis dialihkan ke pembaca kartu, POST kuis ditolak 403
    $this->actingAs($user)
        ->get(route('belajar.quiz', ['no' => 1]))
        ->assertRedirect(route('belajar.show', ['no' => 1]))
        ->assertSessionHas('journey_lock');

    $qIds = Module::where('module_number', 1)->firstOrFail()->quizQuestions()->pluck('id');
    $this->actingAs($user)
        ->postJson(route('belajar.quiz.submit', ['no' => 1]), [
            'answers' => $qIds->mapWithKeys(fn ($id) => [$id => 0])->all(),
        ])
        ->assertForbidden();

    // Capai kartu terakhir
    $this->actingAs($user)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 2])->assertOk();
    $this->actingAs($user)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 3])->assertOk();

    // GET kuis terbuka tetapi TIDAK memuat correct_index maupun explanation
    $quizResponse = $this->actingAs($user)->get(route('belajar.quiz', ['no' => 1]));
    $quizResponse->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Belajar/Quiz')
            ->has('questions', 3)
            ->missing('questions.0.correct_index')
            ->missing('questions.0.explanation')
        );
    $quizResponse->assertDontSee('correct_index');
    $quizResponse->assertDontSee('Penjelasan jawaban soal');
});

test('quiz submission validates all answers, grades on server for 4 cards and 5 questions, and records attempts cleanly', function () {
    $this->seed(ContentSeeder::class);

    // Ubah Modul 1 menjadi 4 kartu dan 5 soal untuk membuktikan kode bekerja di luar jumlah default 3
    $module1 = Module::where('module_number', 1)->firstOrFail();
    ModuleCard::factory()->create([
        'module_id' => $module1->id,
        'card_number' => 4,
        'title' => '[PLACEHOLDER] Modul 1 - Kartu 4',
    ]);
    QuizQuestion::factory()->create([
        'module_id' => $module1->id,
        'question_number' => 4,
        'correct_index' => 2,
    ]);
    QuizQuestion::factory()->create([
        'module_id' => $module1->id,
        'question_number' => 5,
        'correct_index' => 1,
    ]);

    $user = createUserWithSubmittedPretest();
    for ($c = 2; $c <= 4; $c++) {
        $this->actingAs($user)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => $c])->assertOk();
    }

    $questions = $module1->quizQuestions()->orderBy('question_number')->get();

    // Kirim tidak lengkap -> 422 dan tidak ada baris tersimpan
    $this->actingAs($user)
        ->postJson(route('belajar.quiz.submit', ['no' => 1]), [
            'answers' => [$questions[0]->id => 0],
        ])
        ->assertUnprocessable();
    expect(QuizAttempt::where('user_id', $user->id)->count())->toBe(0);

    // Indeks pilihan tidak valid -> 422
    $invalidAnswers = $questions->mapWithKeys(fn ($q) => [$q->id => 99])->all();
    $this->actingAs($user)
        ->postJson(route('belajar.quiz.submit', ['no' => 1]), ['answers' => $invalidAnswers])
        ->assertUnprocessable();
    expect(QuizAttempt::where('user_id', $user->id)->count())->toBe(0);

    // Kirim 4 benar dari 5 soal (dan coba sisipkan score palsu dari klien -> diabaikan)
    $firstAnswers = [
        $questions[0]->id => $questions[0]->correct_index,
        $questions[1]->id => $questions[1]->correct_index,
        $questions[2]->id => $questions[2]->correct_index,
        $questions[3]->id => $questions[3]->correct_index,
        $questions[4]->id => 0, // salah (correct_index = 1)
    ];

    $this->actingAs($user)
        ->post(route('belajar.quiz.submit', ['no' => 1]), [
            'score' => 999,
            'answers' => $firstAnswers,
        ])
        ->assertRedirect(route('belajar.quiz.result', ['no' => 1]));

    $progress = ModuleProgress::where('user_id', $user->id)->where('module_number', 1)->firstOrFail();
    $firstCompletedAt = $progress->completed_at;

    expect($progress->status)->toBe('completed')
        ->and($firstCompletedAt)->not->toBeNull()
        ->and(QuizAttempt::where('user_id', $user->id)->count())->toBe(1);

    $firstAttempt = QuizAttempt::where('user_id', $user->id)->firstOrFail();
    expect($firstAttempt->score)->toBe(4)
        ->and($firstAttempt->total_questions)->toBe(5);

    // Modul 2 kini terbuka, Modul 1 tetap bisa dibaca ulang dan progres naik menjadi 30%
    $journey = app(JourneyService::class)->forUser($user->fresh());
    expect($journey->progressPercent)->toBe(30)
        ->and($journey->module(1)?->status)->toBe(JourneyService::STATUS_SELESAI)
        ->and($journey->module(1)?->skorTerbaik)->toBe(4)
        ->and($journey->module(1)?->skorPercobaanPertama)->toBe(4)
        ->and($journey->module(2)?->status)->toBe(JourneyService::STATUS_BERJALAN);

    // Mengulang kuis dengan skor 5/5 -> menambah percobaan tanpa mengubah status atau completed_at
    $this->travel(5)->minutes();
    $secondAnswers = $questions->mapWithKeys(fn ($q) => [$q->id => $q->correct_index])->all();

    $this->actingAs($user)
        ->post(route('belajar.quiz.submit', ['no' => 1]), ['answers' => $secondAnswers])
        ->assertRedirect(route('belajar.quiz.result', ['no' => 1]));

    $progress->refresh();
    expect($progress->status)->toBe('completed')
        ->and($progress->completed_at?->toISOString())->toBe($firstCompletedAt?->toISOString())
        ->and(QuizAttempt::where('user_id', $user->id)->count())->toBe(2);

    $journeyAfterRetry = app(JourneyService::class)->forUser($user->fresh());
    expect($journeyAfterRetry->module(1)?->skorTerbaik)->toBe(5)
        ->and($journeyAfterRetry->module(1)?->skorPercobaanPertama)->toBe(4);
});

test('sequential progression across 5 modules increases progress by 5 points per module and unlocks TTS after module 5', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserWithSubmittedPretest();

    expect(app(JourneyService::class)->forUser($user->fresh())->progressPercent)->toBe(25);

    $expected = [1 => 30, 2 => 35, 3 => 40, 4 => 45, 5 => 50];
    foreach ($expected as $moduleNo => $percent) {
        if ($moduleNo < 5) {
            $this->actingAs($user)->get(route('belajar.show', ['no' => $moduleNo + 1]))
                ->assertRedirect(route('beranda'));
        }

        for ($c = 2; $c <= 3; $c++) {
            $this->actingAs($user)->putJson(route('belajar.position', ['no' => $moduleNo]), ['card_number' => $c])->assertOk();
        }

        $questions = Module::where('module_number', $moduleNo)->firstOrFail()->quizQuestions;
        $answers = $questions->mapWithKeys(fn ($q) => [$q->id => $q->correct_index])->all();

        $this->actingAs($user)->post(route('belajar.quiz.submit', ['no' => $moduleNo]), ['answers' => $answers])
            ->assertRedirect(route('belajar.quiz.result', ['no' => $moduleNo]));

        expect(app(JourneyService::class)->forUser($user->fresh())->progressPercent)->toBe($percent);
    }

    // Setelah Modul 5 selesai, TTS terbuka
    $this->actingAs($user)
        ->get(route('tts.show'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Tts')
            ->where('locked', false)
        );
});

test('quiz result shows latest attempt, redirects when no attempt exists, and isolates users', function () {
    $this->seed(ContentSeeder::class);
    $userA = createUserWithSubmittedPretest();
    $userB = createUserWithSubmittedPretest();

    // Belum ada percobaan -> dialihkan ke pembaca modul
    $this->actingAs($userA)
        ->get(route('belajar.quiz.result', ['no' => 1]))
        ->assertRedirect(route('belajar.show', ['no' => 1]));

    // User A menyelesaikan modul 1 (percobaan 1 skor 1, percobaan 2 skor 3)
    $this->actingAs($userA)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 2])->assertOk();
    $this->actingAs($userA)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 3])->assertOk();
    $questions = Module::where('module_number', 1)->firstOrFail()->quizQuestions()->orderBy('question_number')->get();

    $this->actingAs($userA)->post(route('belajar.quiz.submit', ['no' => 1]), [
        'answers' => [
            $questions[0]->id => $questions[0]->correct_index,
            $questions[1]->id => 1,
            $questions[2]->id => 1,
        ],
    ]);
    $this->travel(1)->minute();
    $this->actingAs($userA)->post(route('belajar.quiz.submit', ['no' => 1]), [
        'answers' => $questions->mapWithKeys(fn ($q) => [$q->id => $q->correct_index])->all(),
    ]);

    // User A melihat percobaan TERAKHIR (skor 3) dan aman dimuat ulang
    $this->actingAs($userA)
        ->get(route('belajar.quiz.result', ['no' => 1]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Belajar/QuizResult')
            ->where('score', 3)
            ->where('bestScore', 3)
            ->where('firstScore', 1)
            ->where('attemptCount', 2)
        );

    // User B tidak memiliki percobaan sendiri -> dialihkan kembali, tidak pernah melihat milik User A
    $this->actingAs($userB)
        ->get(route('belajar.quiz.result', ['no' => 1]))
        ->assertRedirect(route('belajar.show', ['no' => 1]));
});

test('teacher, admin, and participants without pretest are blocked from module endpoints', function () {
    $this->seed(ContentSeeder::class);

    $noPretest = User::factory()->create();
    Consent::factory()->create(['user_id' => $noPretest->id]);

    $this->actingAs($noPretest)->get(route('belajar.show', ['no' => 1]))->assertRedirect(route('beranda'));
    $this->actingAs($noPretest)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 1])->assertForbidden();
    $this->actingAs($noPretest)->get(route('belajar.quiz', ['no' => 1]))->assertRedirect(route('beranda'));
    $this->actingAs($noPretest)->postJson(route('belajar.quiz.submit', ['no' => 1]), ['answers' => [1 => 0]])->assertForbidden();

    foreach ([User::factory()->guru()->create(), User::factory()->admin()->create()] as $staff) {
        $this->actingAs($staff)->get(route('belajar.show', ['no' => 1]))->assertRedirect(route('beranda'));
        $this->actingAs($staff)->putJson(route('belajar.position', ['no' => 1]), ['card_number' => 1])->assertForbidden();
        $this->actingAs($staff)->get(route('belajar.quiz', ['no' => 1]))->assertRedirect(route('beranda'));
        $this->actingAs($staff)->postJson(route('belajar.quiz.submit', ['no' => 1]), ['answers' => [1 => 0]])->assertForbidden();
        $this->actingAs($staff)->get(route('belajar.quiz.result', ['no' => 1]))->assertRedirect(route('beranda'));
    }
});
