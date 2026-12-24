<?php

use App\Models\Consent;
use App\Models\CrosswordWord;
use App\Models\GameProgress;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\Setting;
use App\Models\User;
use App\Services\CrosswordLayout;
use App\Services\CrosswordService;
use App\Services\JourneyService;
use App\Services\ModuleService;
use Database\Seeders\ContentSeeder;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * Menyiapkan peserta yang kartu materi modul 1-nya sudah terbaca penuh,
 * sehingga kuis TTS modul 1 terbuka.
 */
function createUserReadyForModuleTts(string $username = 'TtsUser01', int $moduleNumber = 1): User
{
    $user = User::factory()->create(['username' => $username]);
    Consent::factory()->create(['user_id' => $user->id]);

    app()->detectEnvironment(fn () => 'local');
    try {
        test()->artisan('sehati:progres', [
            'username' => $username,
            'langkah' => 'pretest',
        ])->assertSuccessful();
    } finally {
        app()->detectEnvironment(fn () => 'testing');
    }

    $user = $user->fresh() ?? $user;

    // Bacakan seluruh kartu modul agar kuis TTS-nya terbuka.
    $moduleService = app(ModuleService::class);
    $cards = Module::query()
        ->where('module_number', $moduleNumber)
        ->withCount('cards')
        ->firstOrFail()
        ->cards_count;

    for ($card = 1; $card <= $cards; $card++) {
        $moduleService->savePosition($user, $moduleNumber, $card);
    }

    return $user;
}

test('each module has its own valid crossword board', function () {
    $this->seed(ContentSeeder::class);

    $service = app(CrosswordService::class);

    $expectedCounts = [1 => 4, 2 => 4, 3 => 4, 4 => 2, 5 => 4, 6 => 2];

    for ($moduleNumber = 1; $moduleNumber <= JourneyService::TOTAL_MODULES; $moduleNumber++) {
        $layout = $service->layout($moduleNumber);

        expect($layout->words())->toHaveCount($expectedCounts[$moduleNumber])
            ->and($layout->rowCount())->toBeLessThanOrEqual(CrosswordLayout::MAX_ROWS)
            ->and($layout->colCount())->toBeLessThanOrEqual(CrosswordLayout::MAX_COLS);
    }

    // Seluruh 20 kata tetap terpakai, tidak ada yang hilang saat dibagi.
    expect(CrosswordWord::query()->count())->toBe(20)
        ->and(CrosswordWord::query()->distinct()->pluck('answer')->count())->toBe(20);
});

test('CrosswordLayout rejects invalid layouts', function () {
    // Persimpangan huruf tidak cocok
    expect(fn () => CrosswordLayout::fromWords([
        ['direction' => 'mendatar', 'answer' => 'SATU', 'row' => 0, 'col' => 0, 'clue' => 'Angka pertama'],
        ['direction' => 'menurun', 'answer' => 'DUA', 'row' => 0, 'col' => 0, 'clue' => 'Bilangan setelah satu'],
    ]))->toThrow(InvalidArgumentException::class, 'persimpangan');

    // Tumpang tindih searah
    expect(fn () => CrosswordLayout::fromWords([
        ['direction' => 'mendatar', 'answer' => 'SATU', 'row' => 0, 'col' => 0, 'clue' => 'Angka pertama'],
        ['direction' => 'mendatar', 'answer' => 'TUJUH', 'row' => 0, 'col' => 2, 'clue' => 'Bilangan ganjil'],
        ['direction' => 'menurun', 'answer' => 'SAPI', 'row' => 0, 'col' => 0, 'clue' => 'Hewan ternak'],
    ]))->toThrow(InvalidArgumentException::class, 'tumpang tindih');

    // Kata tidak berpotongan
    expect(fn () => CrosswordLayout::fromWords([
        ['direction' => 'mendatar', 'answer' => 'SATU', 'row' => 0, 'col' => 0, 'clue' => 'Angka pertama'],
        ['direction' => 'menurun', 'answer' => 'SAPI', 'row' => 0, 'col' => 0, 'clue' => 'Hewan ternak'],
        ['direction' => 'mendatar', 'answer' => 'LIMA', 'row' => 5, 'col' => 0, 'clue' => 'Bilangan setelah empat'],
    ]))->toThrow(InvalidArgumentException::class, 'berpotongan');

    // Petunjuk mengandung jawabannya sendiri
    expect(fn () => CrosswordLayout::fromWords([
        ['direction' => 'mendatar', 'answer' => 'VIRUS', 'row' => 0, 'col' => 0, 'clue' => 'Mikroorganisme virus penyebab infeksi'],
        ['direction' => 'menurun', 'answer' => 'VAKSIN', 'row' => 0, 'col' => 0, 'clue' => 'Suntikan pencegahan'],
    ]))->toThrow(InvalidArgumentException::class, 'mengandung jawabannya');
});

test('module TTS page never sends answer letters to the browser', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserReadyForModuleTts();

    $totalCells = count(app(CrosswordService::class)->layout(1)->answerMap());

    $response = $this->actingAs($user)->get('/tts/1');

    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Tts/Show')
            ->where('moduleNumber', 1)
            ->has('board.grid.cells', $totalCells)
            ->has('board.words', 4)
            ->missing('board.words.0.answer')
            ->missing('board.answerMap')
        );

    // Tidak ada kata jawaban yang bocor di payload.
    $content = $response->getContent();
    foreach (app(CrosswordService::class)->layout(1)->wordsWithAnswers() as $word) {
        expect($content)->not->toContain($word['answer']);
    }
});

test('PUT /tts/{no}/isi validates cells and letters, upserts, and rejects a revealed board', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserReadyForModuleTts();

    $layout = app(CrosswordService::class)->layout(1);
    $answerMap = $layout->answerMap();
    $aCell = array_key_first($answerMap);

    // Sel non-aktif ditolak 422
    $this->actingAs($user)
        ->putJson('/tts/1/isi', ['entries' => ['17,14' => 'A']])
        ->assertStatus(422);

    // Lebih dari satu huruf / angka ditolak 422
    $this->actingAs($user)
        ->putJson('/tts/1/isi', ['entries' => [$aCell => 'AB']])
        ->assertStatus(422);

    $this->actingAs($user)
        ->putJson('/tts/1/isi', ['entries' => [$aCell => '1']])
        ->assertStatus(422);

    // Huruf kecil dinormalisasi menjadi kapital
    $this->actingAs($user)
        ->putJson('/tts/1/isi', ['entries' => [$aCell => strtolower($answerMap[$aCell])]])
        ->assertOk()
        ->assertJsonPath('saved', true)
        ->assertJsonPath("entries.{$aCell}", $answerMap[$aCell]);

    expect(GameProgress::query()
        ->where('user_id', $user->id)
        ->where('game_type', 'crossword')
        ->where('module_number', 1)
        ->count())->toBe(1);

    // Mengosongkan sel
    $this->actingAs($user)
        ->putJson('/tts/1/isi', ['entries' => [$aCell => null]])
        ->assertOk()
        ->assertJsonMissingPath("entries.{$aCell}");

    // Setelah ungkap jawaban, perubahan ditolak
    $this->actingAs($user)->postJson('/tts/1/ungkap')->assertOk();
    $this->actingAs($user)
        ->putJson('/tts/1/isi', ['entries' => [$aCell => 'X']])
        ->assertStatus(422);
});

test('solving the board records a passed quiz and completes module 1', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserReadyForModuleTts();
    $answerMap = app(CrosswordService::class)->layout(1)->answerMap();

    // Satu sel salah -> papan belum selesai, modul belum selesai.
    $almost = $answerMap;
    $firstKey = array_key_first($almost);
    $almost[$firstKey] = $almost[$firstKey] === 'Z' ? 'A' : 'Z';

    $this->actingAs($user)
        ->putJson('/tts/1/isi', ['entries' => $almost])
        ->assertOk()
        ->assertJsonPath('selesai', false)
        ->assertJsonPath('completed', false);

    $this->actingAs($user)
        ->postJson('/tts/1/periksa')
        ->assertOk()
        ->assertJsonPath('correctWords', 3)
        ->assertJsonPath('totalWords', 4)
        // 3 dari 4 kata = 75%, masih di bawah ambang 80% sehingga kuis belum dicatat.
        ->assertJsonPath('quiz', null);

    expect(ModuleProgress::query()->where('user_id', $user->id)->where('module_number', 1)->first()?->status)
        ->not->toBe('completed');

    // Cek prop totalModules tersedia untuk tombol Lanjut ke Modul Selanjutnya
    $this->actingAs($user)
        ->get('/tts/1')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('moduleNumber', 1)
            ->where('totalModules', 6)
        );

    // Perbaiki sel terakhir -> papan selesai, kuis lulus otomatis, dan Modul 2 langsung terbuka tanpa perlu menekan Periksa.
    $this->actingAs($user)
        ->putJson('/tts/1/isi', ['entries' => [$firstKey => $answerMap[$firstKey]]])
        ->assertOk()
        ->assertJsonPath('selesai', true)
        ->assertJsonPath('completed', true)
        ->assertJsonPath('quiz.passed', true)
        ->assertJsonPath('quiz.percent', 100);

    expect(ModuleProgress::query()->where('user_id', $user->id)->where('module_number', 1)->firstOrFail()->status)
        ->toBe('completed');

    // Modul 2 kini langsung terbuka.
    $this->actingAs($user)->get('/belajar/2')->assertOk();

    // Periksa sesudahnya tetap idempoten dan mengembalikan skor kuis yang benar.
    $this->actingAs($user)
        ->postJson('/tts/1/periksa')
        ->assertOk()
        ->assertJsonPath('correctWords', 4)
        ->assertJsonPath('quiz.passed', true)
        ->assertJsonPath('quiz.percent', 100);
});

test('POST /tts/{no}/periksa marks correct and incorrect cells without leaking answers', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserReadyForModuleTts();

    $layout = app(CrosswordService::class)->layout(1);
    $answerMap = $layout->answerMap();
    $keys = array_keys($answerMap);

    // Isi satu sel benar dan satu sel salah.
    $wrongKey = $keys[1];
    $wrongLetter = $answerMap[$wrongKey] === 'Z' ? 'A' : 'Z';

    $this->actingAs($user)
        ->putJson('/tts/1/isi', ['entries' => [$keys[0] => $answerMap[$keys[0]], $wrongKey => $wrongLetter]])
        ->assertOk();

    $this->actingAs($user)
        ->postJson('/tts/1/periksa')
        ->assertOk()
        ->assertJsonPath('correctCells', [$keys[0]])
        ->assertJsonPath('incorrectCells', [$wrongKey])
        ->assertJsonPath('totalWords', 4);

    expect(GameProgress::query()->where('user_id', $user->id)->where('module_number', 1)->firstOrFail()->is_completed)
        ->toBeFalse();
});

test('hint enforces the configured limit and resets on Ulangi', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserReadyForModuleTts();

    $answerMap = app(CrosswordService::class)->layout(1)->answerMap();
    $keys = array_keys($answerMap);

    $this->actingAs($user)
        ->postJson('/tts/1/hint', ['cell' => $keys[0]])
        ->assertOk()
        ->assertJsonPath('letter', $answerMap[$keys[0]])
        ->assertJsonPath('hintsUsed', 1)
        ->assertJsonPath('hintsRemaining', 2);

    // Hint pada sel yang sudah benar ditolak.
    $this->actingAs($user)
        ->postJson('/tts/1/hint', ['cell' => $keys[0]])
        ->assertStatus(422);

    $this->actingAs($user)
        ->postJson('/tts/1/hint', ['cell' => $keys[1]])
        ->assertOk()
        ->assertJsonPath('hintsUsed', 2);

    $this->actingAs($user)
        ->postJson('/tts/1/hint', ['cell' => $keys[2]])
        ->assertOk()
        ->assertJsonPath('hintsUsed', 3)
        ->assertJsonPath('hintsRemaining', 0);

    // Hint ke-4 ditolak.
    $this->actingAs($user)
        ->postJson('/tts/1/hint', ['cell' => $keys[3]])
        ->assertStatus(422);

    // Ulangi mereset jatah hint.
    $this->actingAs($user)
        ->postJson('/tts/1/ulangi')
        ->assertOk()
        ->assertJsonPath('hintsUsed', 0)
        ->assertJsonPath('hintsRemaining', 3);
});

test('reveal fills the board but never completes the module until Ulangi', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserReadyForModuleTts();

    $answerMap = app(CrosswordService::class)->layout(1)->answerMap();

    $this->actingAs($user)
        ->postJson('/tts/1/ungkap')
        ->assertOk()
        ->assertJsonPath('revealed', true)
        ->assertJsonPath('selesai', false)
        ->assertJsonPath('completed', false)
        ->assertJsonPath('entries', $answerMap);

    $progress = GameProgress::query()
        ->where('user_id', $user->id)
        ->where('module_number', 1)
        ->firstOrFail();

    expect($progress->revealed)->toBeTrue()
        ->and($progress->is_completed)->toBeFalse();

    // Modul tetap belum selesai walau papan terlihat penuh.
    expect(ModuleProgress::query()->where('user_id', $user->id)->where('module_number', 1)->first()?->status)
        ->not->toBe('completed');

    $this->actingAs($user)
        ->postJson('/tts/1/ulangi')
        ->assertOk()
        ->assertJsonPath('revealed', false)
        ->assertJsonPath('entries', []);

    expect($progress->fresh()->revealed)->toBeFalse();
});

test('module TTS actions are rejected for locked modules and non-participant roles', function () {
    $this->seed(ContentSeeder::class);

    // Peserta yang baru menyetujui belum membaca kartu -> kuis TTS modul terkunci.
    $notReady = User::factory()->create();
    Consent::factory()->create(['user_id' => $notReady->id]);

    $this->actingAs($notReady)
        ->get('/tts/1')
        ->assertRedirect(route('belajar.show', ['no' => 1]));

    $this->actingAs($notReady)->putJson('/tts/1/isi', ['entries' => ['0,0' => 'S']])->assertForbidden();
    $this->actingAs($notReady)->postJson('/tts/1/periksa')->assertForbidden();
    $this->actingAs($notReady)->postJson('/tts/1/hint', ['cell' => '0,0'])->assertForbidden();
    $this->actingAs($notReady)->postJson('/tts/1/ungkap')->assertForbidden();
    $this->actingAs($notReady)->postJson('/tts/1/ulangi')->assertForbidden();

    foreach ([User::factory()->guru()->create(), User::factory()->admin()->create()] as $staff) {
        $this->actingAs($staff)->get('/tts/1')->assertRedirect(route('beranda'));
        $this->actingAs($staff)->putJson('/tts/1/isi', ['entries' => ['0,0' => 'S']])->assertForbidden();
        $this->actingAs($staff)->postJson('/tts/1/periksa')->assertForbidden();
    }
});

test('crossword progress is isolated per user and per module', function () {
    $this->seed(ContentSeeder::class);

    $userA = createUserReadyForModuleTts('PesertaA01');
    $userB = createUserReadyForModuleTts('PesertaB01');

    $answersModule1 = app(CrosswordService::class)->layout(1)->answerMap();

    $this->actingAs($userA)
        ->putJson('/tts/1/isi', ['entries' => $answersModule1])
        ->assertOk()
        ->assertJsonPath('completed', true);

    // Peserta B tidak mewarisi progres peserta A.
    $this->actingAs($userB)
        ->get('/tts/1')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('board.completed', false)
            ->where('board.entries', [])
            ->where('board.status', 'belum')
        );

    // Progres modul 1 tidak bocor ke modul 2.
    expect(GameProgress::query()->where('user_id', $userA->id)->where('module_number', 1)->firstOrFail()->is_completed)
        ->toBeTrue()
        ->and(GameProgress::query()->where('user_id', $userA->id)->where('module_number', 2)->exists())
        ->toBeFalse();
});

test('filling all crossword cells below passing percent evaluates score without advancing module', function () {
    $this->seed(ContentSeeder::class);

    $user = createUserReadyForModuleTts('BelowPass01');
    $layout = app(CrosswordService::class)->layout(1);
    $answers = $layout->answerMap();

    // Ubah satu huruf di kata terakhir agar hanya sebagian kata benar (< 80%).
    $firstKey = array_key_first($answers);
    $wrongEntries = $answers;
    $wrongEntries[$firstKey] = $answers[$firstKey] === 'Z' ? 'A' : 'Z';

    $response = $this->actingAs($user)
        ->putJson('/tts/1/isi', ['entries' => $wrongEntries])
        ->assertOk()
        ->assertJsonPath('allFilled', true)
        ->assertJsonPath('passed', false)
        ->assertJsonPath('selesai', false)
        ->assertJsonPath('completed', false)
        ->assertJsonPath('passingPercent', 80)
        ->assertJsonPath('quiz.passed', false)
        ->assertJsonPath('quiz.moduleCompleted', false);

    $payload = $response->json();
    expect($payload['incorrectCells'])->toContain($firstKey)
        ->and($payload['percent'])->toBeLessThan(80)
        ->and($payload['correctWords'])->toBeLessThan($payload['totalWords']);

    expect(QuizAttempt::query()->where('user_id', $user->id)->where('module_number', 1)->count())
        ->toBe(1);

    // Modul 2 tetap terkunci bila skor di bawah target.
    $this->actingAs($user)
        ->get('/belajar/2')
        ->assertRedirect('/beranda');
});

test('filling all crossword cells meeting configured passing percent completes module and unlocks next module', function () {
    $this->seed(ContentSeeder::class);
    Setting::put(Setting::KEY_TTS_PASSING_PERCENT, '50', 'int');

    $user = createUserReadyForModuleTts('PassTarget01');
    $layout = app(CrosswordService::class)->layout(1);
    $answers = $layout->answerMap();
    $words = $layout->wordsWithAnswers();

    // Pastikan tepat 1 huruf dari 1 kata berbeda (sehingga mayoritas kata tetap benar >= 50%).
    $firstWord = $words[0];
    $targetKey = CrosswordLayout::cellKey($firstWord['row'], $firstWord['col']);
    $answers[$targetKey] = $answers[$targetKey] === 'Z' ? 'A' : 'Z';

    $response = $this->actingAs($user)
        ->putJson('/tts/1/isi', ['entries' => $answers])
        ->assertOk()
        ->assertJsonPath('allFilled', true)
        ->assertJsonPath('passed', true)
        ->assertJsonPath('selesai', true)
        ->assertJsonPath('completed', true)
        ->assertJsonPath('passingPercent', 50)
        ->assertJsonPath('quiz.passed', true)
        ->assertJsonPath('quiz.moduleCompleted', true);

    expect($response->json('percent'))->toBeGreaterThanOrEqual(50);

    // Modul 2 langsung terbuka tanpa perlu klik Periksa lagi.
    $this->actingAs($user)
        ->get('/belajar/2')
        ->assertOk();
});

test('full 20-word crossword returns allFilled evaluation when last cell is filled with wrong letter', function () {
    $this->seed(ContentSeeder::class);

    $user = createUserReadyForModuleTts('FullEval01');
    $layout = app(CrosswordService::class)->layout(0);
    $answers = $layout->answerMap();
    $firstKey = array_key_first($answers);
    $answers[$firstKey] = $answers[$firstKey] === 'Z' ? 'A' : 'Z';

    $response = $this->actingAs($user)
        ->putJson('/game/crossword/isi', ['entries' => $answers])
        ->assertOk()
        ->assertJsonPath('allFilled', true)
        ->assertJsonPath('passed', false)
        ->assertJsonPath('selesai', false)
        ->assertJsonPath('completed', false)
        ->assertJsonPath('passingPercent', 100)
        ->assertJsonPath('totalWords', 20);

    expect($response->json('incorrectCells'))->toContain($firstKey)
        ->and($response->json('correctWords'))->toBeLessThan(20);
});

test('starterClues provide valid clue placeholder letters per word without leaking full answers', function () {
    $this->seed(ContentSeeder::class);
    $service = app(CrosswordService::class);

    foreach ([0, 1, 2, 3, 4, 5, 6] as $moduleNumber) {
        $layout = $service->layout($moduleNumber);
        $answerMap = $layout->answerMap();
        $starterClues = $layout->starterClues();

        expect($starterClues)->not->toBeEmpty();

        foreach ($starterClues as $cellKey => $letter) {
            expect($answerMap[$cellKey] ?? null)->toBe($letter);
        }

        foreach ($layout->wordsWithAnswers() as $word) {
            $revealedInWord = 0;
            for ($offset = 0; $offset < $word['length']; $offset++) {
                $r = $word['direction'] === 'mendatar' ? $word['row'] : $word['row'] + $offset;
                $c = $word['direction'] === 'mendatar' ? $word['col'] + $offset : $word['col'];
                $key = CrosswordLayout::cellKey($r, $c);
                if (isset($starterClues[$key])) {
                    $revealedInWord++;
                }
            }

            $expectedMax = $word['length'] >= 6 ? 2 : 1;
            expect($revealedInWord)->toBeGreaterThanOrEqual(1)
                ->and($revealedInWord)->toBeLessThanOrEqual($expectedMax);
        }
    }
});

test('module TTS provides 180s default duration and honors admin duration setting', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserReadyForModuleTts('TimerUser01', 1);

    $this->actingAs($user)
        ->get('/tts/1')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('durationSeconds', 180)
            ->where('board.durationSeconds', 180)
        );

    Setting::put(Setting::KEY_TTS_MODULE_DURATION_SECONDS, '240', 'int');

    $this->actingAs($user)
        ->get('/tts/1')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('durationSeconds', 240)
            ->where('board.durationSeconds', 240)
        );

    $this->actingAs($user)
        ->get('/game/crossword')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('durationSeconds', 600)
            ->where('board.durationSeconds', 600)
        );
});

test('POST /tts/{no}/periksa with timeout records quiz attempt and passes when >= passingPercent even if incomplete', function () {
    $this->seed(ContentSeeder::class);
    Setting::put(Setting::KEY_TTS_PASSING_PERCENT, '75', 'int');
    $user = createUserReadyForModuleTts('TimeoutPass01', 1);

    $layout = app(CrosswordService::class)->layout(1);
    $answerMap = $layout->answerMap();
    $firstKey = array_key_first($answerMap);

    // Kosongkan 1 sel sehingga allFilled = false, namun 3 dari 4 kata = 75% >= passingPercent 75%.
    $partialCorrect = $answerMap;
    unset($partialCorrect[$firstKey]);

    $this->actingAs($user)
        ->putJson('/tts/1/isi', ['entries' => $partialCorrect])
        ->assertOk()
        ->assertJsonPath('allFilled', false)
        ->assertJsonPath('passed', false);

    $this->actingAs($user)
        ->postJson('/tts/1/periksa', ['timeout' => true])
        ->assertOk()
        ->assertJsonPath('timedOut', true)
        ->assertJsonPath('allFilled', false)
        ->assertJsonPath('correctWords', 3)
        ->assertJsonPath('totalWords', 4)
        ->assertJsonPath('percent', 75)
        ->assertJsonPath('passed', true)
        ->assertJsonPath('selesai', true)
        ->assertJsonPath('completed', true)
        ->assertJsonPath('quiz.passed', true)
        ->assertJsonPath('quiz.moduleCompleted', true);

    expect(ModuleProgress::query()->where('user_id', $user->id)->where('module_number', 1)->firstOrFail()->status)
        ->toBe('completed');

    // Timeout kedua tetap idempoten, sementara percobaan baru bila skor rendah tidak menyelesaikan modul baru.
    $lowUser = createUserReadyForModuleTts('TimeoutFail01', 1);
    $this->actingAs($lowUser)
        ->putJson('/tts/1/isi', ['entries' => [$firstKey => $answerMap[$firstKey]]])
        ->assertOk();

    $this->actingAs($lowUser)
        ->postJson('/tts/1/periksa', ['timeout' => true])
        ->assertOk()
        ->assertJsonPath('timedOut', true)
        ->assertJsonPath('passed', false)
        ->assertJsonPath('selesai', false)
        ->assertJsonPath('completed', false)
        ->assertJsonPath('quiz.passed', false)
        ->assertJsonPath('quiz.moduleCompleted', false);

    expect(QuizAttempt::query()->where('user_id', $lowUser->id)->where('module_number', 1)->count())
        ->toBe(1)
        ->and(ModuleProgress::query()->where('user_id', $lowUser->id)->where('module_number', 1)->firstOrFail()->status)
        ->not->toBe('completed');
});
