<?php

use App\Models\Consent;
use App\Models\CrosswordFact;
use App\Models\GameProgress;
use App\Models\User;
use App\Services\CrosswordLayout;
use App\Services\CrosswordService;
use App\Services\JourneyService;
use Database\Seeders\ContentSeeder;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * Menyiapkan peserta dengan 5 modul belajar selesai sehingga TTS terbuka.
 */
function createUserReadyForTts(string $username = 'TtsUser01'): User
{
    $user = User::factory()->create(['username' => $username]);
    Consent::factory()->create(['user_id' => $user->id]);

    app()->detectEnvironment(fn () => 'local');
    try {
        test()->artisan('sehati:progres', [
            'username' => $username,
            'langkah' => 'modul:5',
        ])->assertSuccessful();
    } finally {
        app()->detectEnvironment(fn () => 'testing');
    }

    return $user->fresh() ?? $user;
}

test('CrosswordLayout validates seeded layout and rejects invalid layouts', function () {
    $this->seed(ContentSeeder::class);

    $service = app(CrosswordService::class);
    $layout = $service->layout();

    expect($layout->rowCount())->toBe(17)
        ->and($layout->colCount())->toBe(15)
        ->and($layout->words())->toHaveCount(20);

    // Contoh kecil manual yang sah dan berbagi nomor awal pada (0,0)
    $small = CrosswordLayout::fromWords([
        ['direction' => 'mendatar', 'answer' => 'IBU', 'row' => 0, 'col' => 0, 'clue' => 'Orang tua perempuan'],
        ['direction' => 'menurun', 'answer' => 'IKAN', 'row' => 0, 'col' => 0, 'clue' => 'Hewan air bernapas dengan insang'],
        ['direction' => 'mendatar', 'answer' => 'NASI', 'row' => 3, 'col' => 0, 'clue' => 'Makanan pokok dari beras'],
    ]);

    expect($small->rowCount())->toBe(4)
        ->and($small->colCount())->toBe(4)
        ->and($small->words()[0]['number'])->toBe(1)
        ->and($small->words()[1]['number'])->toBe(1)
        ->and($small->words()[2]['number'])->toBe(2);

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

    // Keluar batas / negatif
    expect(fn () => CrosswordLayout::fromWords([
        ['direction' => 'mendatar', 'answer' => 'SATU', 'row' => -1, 'col' => 0, 'clue' => 'Angka pertama'],
        ['direction' => 'menurun', 'answer' => 'SAPI', 'row' => 0, 'col' => 0, 'clue' => 'Hewan ternak'],
    ]))->toThrow(InvalidArgumentException::class, 'negatif');

    expect(fn () => CrosswordLayout::fromWords([
        ['direction' => 'mendatar', 'answer' => 'SATU', 'row' => 0, 'col' => 13, 'clue' => 'Angka pertama'],
        ['direction' => 'menurun', 'answer' => 'SAPI', 'row' => 0, 'col' => 13, 'clue' => 'Hewan ternak'],
    ]))->toThrow(InvalidArgumentException::class, 'ukuran maksimum');

    // Ukuran melebihi 18 baris
    expect(fn () => CrosswordLayout::fromWords([
        ['direction' => 'mendatar', 'answer' => 'SATU', 'row' => 16, 'col' => 0, 'clue' => 'Angka pertama'],
        ['direction' => 'menurun', 'answer' => 'DUA', 'row' => 16, 'col' => 2, 'clue' => 'Bilangan setelah satu'],
    ]))->toThrow(InvalidArgumentException::class, 'ukuran maksimum');

    // Kata tidak berpotongan / tidak terhubung
    expect(fn () => CrosswordLayout::fromWords([
        ['direction' => 'mendatar', 'answer' => 'SATU', 'row' => 0, 'col' => 0, 'clue' => 'Angka pertama'],
        ['direction' => 'menurun', 'answer' => 'SAPI', 'row' => 0, 'col' => 0, 'clue' => 'Hewan ternak'],
        ['direction' => 'mendatar', 'answer' => 'LIMA', 'row' => 5, 'col' => 0, 'clue' => 'Bilangan setelah empat'],
    ]))->toThrow(InvalidArgumentException::class, 'berpotongan');

    // Dua pulau berpotongan sendiri-sendiri tetapi tidak terhubung satu kesatuan
    expect(fn () => CrosswordLayout::fromWords([
        ['direction' => 'mendatar', 'answer' => 'AB', 'row' => 0, 'col' => 0, 'clue' => 'Awal'],
        ['direction' => 'menurun', 'answer' => 'AC', 'row' => 0, 'col' => 0, 'clue' => 'Kedua'],
        ['direction' => 'mendatar', 'answer' => 'DE', 'row' => 5, 'col' => 5, 'clue' => 'Ketiga'],
        ['direction' => 'menurun', 'answer' => 'DF', 'row' => 5, 'col' => 5, 'clue' => 'Keempat'],
    ]))->toThrow(InvalidArgumentException::class, 'terhubung');

    // Petunjuk mengandung jawabannya sendiri (case-insensitive)
    expect(fn () => CrosswordLayout::fromWords([
        ['direction' => 'mendatar', 'answer' => 'VIRUS', 'row' => 0, 'col' => 0, 'clue' => 'Mikroorganisme virus penyebab infeksi'],
        ['direction' => 'menurun', 'answer' => 'VAKSIN', 'row' => 0, 'col' => 0, 'clue' => 'Suntikan pencegahan'],
    ]))->toThrow(InvalidArgumentException::class, 'mengandung jawabannya');

    // Huruf bersebelahan membentuk deretan tak terdaftar (dua kata mendatar sejajar di baris berurutan)
    expect(fn () => CrosswordLayout::fromWords([
        ['direction' => 'mendatar', 'answer' => 'IBU', 'row' => 0, 'col' => 0, 'clue' => 'Orang tua perempuan'],
        ['direction' => 'menurun', 'answer' => 'IKAN', 'row' => 0, 'col' => 0, 'clue' => 'Hewan air'],
        ['direction' => 'mendatar', 'answer' => 'KAKI', 'row' => 1, 'col' => 0, 'clue' => 'Anggota tubuh untuk berjalan'],
    ]))->toThrow(InvalidArgumentException::class, 'tak terdaftar');
});

test('GET /tts never sends answer letters when unlocked and omits grid when locked', function () {
    $this->seed(ContentSeeder::class);

    // Saat terkunci: tanpa data grid
    $lockedUser = User::factory()->create();
    Consent::factory()->create(['user_id' => $lockedUser->id]);

    $this->actingAs($lockedUser)
        ->get('/tts')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Tts')
            ->where('locked', true)
            ->where('board', null)
        );

    // Saat terbuka dan papan kosong: tidak ada answer key maupun huruf jawaban
    $readyUser = createUserReadyForTts();
    $totalCells = count(app(CrosswordService::class)->layout()->answerMap());

    $response = $this->actingAs($readyUser)->get('/tts');
    $response->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Tts')
            ->where('locked', false)
            ->where('completed', false)
            ->has('board.grid.cells', $totalCells)
            ->has('board.words', 20)
            ->missing('board.words.0.answer')
            ->where('board.facts', [])
        );

    $rawContent = $response->getContent();
    expect($rawContent)->not->toContain('PENCEGAHAN')
        ->and($rawContent)->not->toContain('KEKEBALAN')
        ->and($rawContent)->not->toContain('VAKSIN');
});

test('PUT /tts/isi validates active cells, letters, clearing, upsert, and rejects revealed board', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserReadyForTts();

    // Sel non-aktif (0,0 adalah kotak hitam) ditolak 422
    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => ['0,0' => 'A']])
        ->assertStatus(422);

    // Nilai lebih dari 1 huruf atau angka ditolak 422
    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => ['3,0' => 'AB']])
        ->assertStatus(422);

    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => ['3,0' => '1']])
        ->assertStatus(422);

    // Simpan huruf kecil dinormalisasi menjadi kapital dan upsert tanpa duplikasi baris
    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => ['3,0' => 'a']])
        ->assertOk()
        ->assertJsonPath('saved', true)
        ->assertJsonPath('entries.3,0', 'A')
        ->assertJsonPath('selesai', false);

    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => ['3,0' => 'h', '4,0' => 'p']])
        ->assertOk()
        ->assertJsonPath('entries.3,0', 'H')
        ->assertJsonPath('entries.4,0', 'P');

    expect(GameProgress::where('user_id', $user->id)->where('game_type', 'crossword')->count())->toBe(1);

    // Kosongkan sel
    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => ['4,0' => null]])
        ->assertOk()
        ->assertJsonMissingPath('entries.4,0');

    // Setelah ungkap jawaban, perubahan ditolak
    $this->actingAs($user)->postJson('/tts/ungkap')->assertOk();
    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => ['3,0' => 'X']])
        ->assertStatus(422);
});

test('solving all cells completes TTS idempotently, unlocks posttest at 75%, and replay preserves completion', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserReadyForTts();
    $answerMap = app(CrosswordService::class)->layout()->answerMap();

    // Isi hampir semua benar kecuali satu sel salah -> tidak selesai
    $almostSolved = $answerMap;
    $firstKey = array_key_first($almostSolved);
    $almostSolved[$firstKey] = $almostSolved[$firstKey] === 'Z' ? 'A' : 'Z';

    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => $almostSolved])
        ->assertOk()
        ->assertJsonPath('selesai', false)
        ->assertJsonPath('completed', false);

    // Perbaiki satu sel terakhir -> selesai, completed_at terisi, facts dikembalikan, JourneyService = 75%
    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => [$firstKey => $answerMap[$firstKey]]])
        ->assertOk()
        ->assertJsonPath('selesai', true)
        ->assertJsonPath('completed', true)
        ->assertJsonCount(CrosswordFact::count(), 'facts');

    $progress = GameProgress::where('user_id', $user->id)->where('game_type', 'crossword')->firstOrFail();
    $originalCompletedAt = $progress->completed_at;

    expect($progress->is_completed)->toBeTrue()
        ->and($originalCompletedAt)->not->toBeNull();

    $journey = app(JourneyService::class)->forUser($user->fresh());
    expect($journey->progressPercent)->toBe(75)
        ->and($journey->crosswordSelesai)->toBeTrue()
        ->and($journey->step('posttest')?->status)->toBe(JourneyService::STATUS_BERJALAN);

    // Main lagi (Ulangi) setelah selesai mengosongkan papan tetapi tidak mengubah is_completed atau completed_at
    $this->travel(5)->minutes();
    $this->actingAs($user)
        ->postJson('/tts/ulangi')
        ->assertOk()
        ->assertJsonPath('entries', [])
        ->assertJsonPath('completed', true);

    $progressAfterReset = $progress->fresh();
    expect($progressAfterReset->is_completed)->toBeTrue()
        ->and($progressAfterReset->completed_at?->equalTo($originalCompletedAt))->toBeTrue();

    // Isi kembali saat Main lagi -> tetap tidak menimpa completed_at awal
    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => $answerMap])
        ->assertOk()
        ->assertJsonPath('selesai', true)
        ->assertJsonPath('completed', true);

    expect($progress->fresh()->completed_at?->equalTo($originalCompletedAt))->toBeTrue();
});

test('POST /tts/periksa reports correct and incorrect filled cells without leaking answers or completing', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserReadyForTts();

    // (3,0)-(5,0) membentuk kata 'HPV' dengan benar; (4,1) salah 'X' (asli 'E')
    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => ['3,0' => 'H', '4,0' => 'P', '5,0' => 'V', '4,1' => 'X']])
        ->assertOk();

    $res = $this->actingAs($user)
        ->postJson('/tts/periksa')
        ->assertOk()
        ->assertJson([
            'correctCells' => ['3,0', '4,0', '5,0'],
            'incorrectCells' => ['4,1'],
            'correctWords' => 1,
            'totalWords' => 20,
        ]);

    expect($res->getContent())->not->toContain('E');
    expect(GameProgress::where('user_id', $user->id)->firstOrFail()->is_completed)->toBeFalse();
});

test('POST /tts/hint enforces limit of 3, targets empty or wrong cells, resets on Ulangi, and can finish board', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserReadyForTts();
    $answerMap = app(CrosswordService::class)->layout()->answerMap();

    // Hint pada sel kosong 1, 2, 3
    $keys = array_keys($answerMap);
    $this->actingAs($user)
        ->postJson('/tts/hint', ['cell' => $keys[0]])
        ->assertOk()
        ->assertJsonPath('letter', $answerMap[$keys[0]])
        ->assertJsonPath('hintsUsed', 1)
        ->assertJsonPath('hintsRemaining', 2);

    // Tidak bisa hint sel yang sudah benar
    $this->actingAs($user)
        ->postJson('/tts/hint', ['cell' => $keys[0]])
        ->assertStatus(422);

    // Bisa hint sel yang salah
    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => [$keys[1] => $answerMap[$keys[1]] === 'Z' ? 'A' : 'Z']])
        ->assertOk();

    $this->actingAs($user)
        ->postJson('/tts/hint', ['cell' => $keys[1]])
        ->assertOk()
        ->assertJsonPath('hintsUsed', 2)
        ->assertJsonPath('hintsRemaining', 1);

    // Hint ke-3 menghabiskan jatah
    $this->actingAs($user)
        ->postJson('/tts/hint', ['cell' => $keys[2]])
        ->assertOk()
        ->assertJsonPath('hintsUsed', 3)
        ->assertJsonPath('hintsRemaining', 0);

    // Hint ke-4 ditolak
    $this->actingAs($user)
        ->postJson('/tts/hint', ['cell' => $keys[3]])
        ->assertStatus(422);

    // Ulangi mereset hints_used
    $this->actingAs($user)
        ->postJson('/tts/ulangi')
        ->assertOk()
        ->assertJsonPath('hintsUsed', 0)
        ->assertJsonPath('hintsRemaining', 3);

    // Hint pada sel terakhir yang kosong dapat langsung menyelesaikan papan
    $allExceptLast = $answerMap;
    $lastKey = array_key_last($allExceptLast);
    unset($allExceptLast[$lastKey]);

    $this->actingAs($user)
        ->putJson('/tts/isi', ['entries' => $allExceptLast])
        ->assertOk()
        ->assertJsonPath('selesai', false);

    $this->actingAs($user)
        ->postJson('/tts/hint', ['cell' => $lastKey])
        ->assertOk()
        ->assertJsonPath('selesai', true)
        ->assertJsonPath('completed', true)
        ->assertJsonCount(CrosswordFact::count(), 'facts');
});

test('POST /tts/ungkap reveals full board without completing TTS until Ulangi', function () {
    $this->seed(ContentSeeder::class);
    $user = createUserReadyForTts();
    $answerMap = app(CrosswordService::class)->layout()->answerMap();

    $this->actingAs($user)
        ->postJson('/tts/ungkap')
        ->assertOk()
        ->assertJsonPath('revealed', true)
        ->assertJsonPath('selesai', false)
        ->assertJsonPath('completed', false)
        ->assertJsonPath('entries', $answerMap);

    $progress = GameProgress::where('user_id', $user->id)->where('game_type', 'crossword')->firstOrFail();
    expect($progress->revealed)->toBeTrue()
        ->and($progress->is_completed)->toBeFalse()
        ->and($progress->completed_at)->toBeNull();

    // Posttest masih terkunci meski seluruh jawaban sudah terbuka
    $this->actingAs($user)->postJson('/posttest/kirim')->assertForbidden();

    // Ulangi mengosongkan papan dan menghapus revealed
    $this->actingAs($user)
        ->postJson('/tts/ulangi')
        ->assertOk()
        ->assertJsonPath('revealed', false)
        ->assertJsonPath('entries', []);

    expect($progress->fresh()->revealed)->toBeFalse();
});

test('all TTS actions are rejected before module 5 completes and for non-participant roles', function () {
    $this->seed(ContentSeeder::class);

    $notReady = User::factory()->create();
    Consent::factory()->create(['user_id' => $notReady->id]);
    app()->detectEnvironment(fn () => 'local');
    try {
        $this->artisan('sehati:progres', ['username' => $notReady->username, 'langkah' => 'modul:4'])
            ->assertSuccessful();
    } finally {
        app()->detectEnvironment(fn () => 'testing');
    }

    $this->actingAs($notReady)->putJson('/tts/isi', ['entries' => ['3,0' => 'H']])->assertForbidden();
    $this->actingAs($notReady)->postJson('/tts/periksa')->assertForbidden();
    $this->actingAs($notReady)->postJson('/tts/hint', ['cell' => '3,0'])->assertForbidden();
    $this->actingAs($notReady)->postJson('/tts/ungkap')->assertForbidden();
    $this->actingAs($notReady)->postJson('/tts/ulangi')->assertForbidden();

    // Guru dan admin ditolak
    $guru = User::factory()->create(['role' => 'guru']);
    $this->actingAs($guru)->putJson('/tts/isi', ['entries' => ['3,0' => 'H']])->assertForbidden();
    $this->actingAs($guru)->postJson('/tts/periksa')->assertForbidden();
    $this->actingAs($guru)->postJson('/tts/hint', ['cell' => '3,0'])->assertForbidden();
    $this->actingAs($guru)->postJson('/tts/ungkap')->assertForbidden();
    $this->actingAs($guru)->postJson('/tts/ulangi')->assertForbidden();

    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)->putJson('/tts/isi', ['entries' => ['3,0' => 'H']])->assertForbidden();
});

test('crossword progress and completion are strictly isolated per user', function () {
    $this->seed(ContentSeeder::class);
    $userA = createUserReadyForTts('PesertaA01');
    $userB = createUserReadyForTts('PesertaB01');

    $answerMap = app(CrosswordService::class)->layout()->answerMap();

    $this->actingAs($userA)
        ->putJson('/tts/isi', ['entries' => $answerMap])
        ->assertOk()
        ->assertJsonPath('completed', true);

    $this->actingAs($userB)
        ->get('/tts')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('completed', false)
            ->where('board.entries', [])
            ->where('board.status', 'belum')
        );
});
