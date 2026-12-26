<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CrosswordFact;
use App\Models\CrosswordWord;
use App\Models\GameProgress;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Layanan utama permainan Teka-Teki Silang (TTS).
 *
 * Seluruh aturan pemeriksaan, hint, ungkap jawaban, ulangi, dan penyelesaian
 * dikelola di server dan bersumber pada CrosswordLayout.
 */
final class CrosswordService
{
    public const string GAME_TYPE = 'crossword';

    public const string FULL_GAME_TYPE = 'crossword_full';

    /**
     * Papan TTS milik satu modul (1..5), atau papan lengkap 20 kata (moduleNumber = 0).
     */
    public function layout(int $moduleNumber): CrosswordLayout
    {
        if ($moduleNumber === 0) {
            return CrosswordLayout::fromWords(self::officialFullWords());
        }

        $words = CrosswordWord::query()
            ->where('module_number', $moduleNumber)
            ->orderBy('row')
            ->orderBy('col')
            ->orderBy('id')
            ->get();

        return CrosswordLayout::fromWords($words);
    }

    /**
     * Susunan resmi 20 kata Crossword Puzzle Pencegahan Kanker Serviks dalam satu papan utuh (18x15).
     *
     * @return list<array{direction: 'mendatar'|'menurun', answer: string, row: int, col: int, clue: string}>
     */
    public static function officialFullWords(): array
    {
        return [
            ['direction' => 'menurun', 'answer' => 'TEMAN', 'row' => 0, 'col' => 1, 'clue' => 'Pilihlah ... bergaul yang baik agar kamu terhindar dari perilaku berisiko'],
            ['direction' => 'menurun', 'answer' => 'KANKER', 'row' => 0, 'col' => 5, 'clue' => 'Penyakit serius karena sel tubuh tumbuh tidak normal dan tidak terkendali'],
            ['direction' => 'menurun', 'answer' => 'VAKSIN', 'row' => 0, 'col' => 7, 'clue' => 'Suntikan untuk melindungi tubuh dari virus HPV'],
            ['direction' => 'menurun', 'answer' => 'RAHIM', 'row' => 0, 'col' => 11, 'clue' => 'Kanker serviks tumbuh di leher ...'],
            ['direction' => 'mendatar', 'answer' => 'KEKEBALAN', 'row' => 1, 'col' => 0, 'clue' => 'Daya tahan tubuh untuk melawan penyakit'],
            ['direction' => 'menurun', 'answer' => 'PASANGAN', 'row' => 1, 'col' => 13, 'clue' => 'Sering berganti-ganti ... saat dewasa membuat risiko tertular HPV lebih besar'],
            ['direction' => 'mendatar', 'answer' => 'SERVIKS', 'row' => 3, 'col' => 7, 'clue' => 'Nama lain leher rahim, bagian tubuh perempuan yang bisa terkena kanker ini'],
            ['direction' => 'mendatar', 'answer' => 'SKRINING', 'row' => 5, 'col' => 3, 'clue' => 'Pemeriksaan ke tenaga kesehatan untuk mengecek lebih awal, dilakukan saat dewasa'],
            ['direction' => 'menurun', 'answer' => 'INFEKSI', 'row' => 5, 'col' => 6, 'clue' => 'Kondisi saat virus atau kuman masuk dan menetap di dalam tubuh'],
            ['direction' => 'menurun', 'answer' => 'DOKTER', 'row' => 7, 'col' => 0, 'clue' => 'Tenaga kesehatan yang bisa kamu tanya tentang vaksin'],
            ['direction' => 'menurun', 'answer' => 'KEYAKINAN', 'row' => 7, 'col' => 3, 'clue' => 'Rasa percaya bahwa kamu mampu melakukan sesuatu'],
            ['direction' => 'menurun', 'answer' => 'INFORMASI', 'row' => 7, 'col' => 11, 'clue' => 'Carilah ... yang benar dari sumber yang bisa dipercaya'],
            ['direction' => 'mendatar', 'answer' => 'PENCEGAHAN', 'row' => 8, 'col' => 2, 'clue' => 'Usaha supaya penyakit tidak datang'],
            ['direction' => 'menurun', 'answer' => 'HPV', 'row' => 8, 'col' => 9, 'clue' => 'Nama virus yang menjadi penyebab utama kanker serviks (3 huruf)'],
            ['direction' => 'menurun', 'answer' => 'SEHAT', 'row' => 9, 'col' => 14, 'clue' => 'Biasakan hidup ... untuk mencegah kanker serviks'],
            ['direction' => 'mendatar', 'answer' => 'EDUKASI', 'row' => 11, 'col' => 0, 'clue' => 'Kegiatan belajar tentang kesehatan, seperti yang sedang kamu ikuti sekarang'],
            ['direction' => 'mendatar', 'answer' => 'REMAJA', 'row' => 12, 'col' => 9, 'clue' => 'Sebutan untuk anak seusia kamu, yang penting belajar mencegah kanker serviks'],
            ['direction' => 'menurun', 'answer' => 'ROKOK', 'row' => 13, 'col' => 1, 'clue' => 'Barang berbahaya yang membuat tubuh lemah melawan virus; jauhi ya!'],
            ['direction' => 'menurun', 'answer' => 'GURU', 'row' => 13, 'col' => 7, 'clue' => 'Orang yang mengajar di sekolah dan bisa memberi saran kesehatan'],
            ['direction' => 'mendatar', 'answer' => 'ORANGTUA', 'row' => 14, 'col' => 1, 'clue' => 'Ayah dan ibu, yang perlu setuju agar kamu bisa divaksin'],
        ];
    }

    public function hintLimit(): int
    {
        // Nilai dari panel admin diutamakan; config hanya nilai bawaan.
        return max(0, Setting::int(Setting::KEY_TTS_HINT_LIMIT, (int) config('sehati.tts_hint_limit', 3)));
    }

    public function passingPercent(int $moduleNumber): int
    {
        if ($moduleNumber === 0) {
            return 100;
        }

        return max(1, min(100, Setting::int(Setting::KEY_TTS_PASSING_PERCENT, (int) config('sehati.tts_passing_percent', 80))));
    }

    public function durationSeconds(int $moduleNumber): int
    {
        if ($moduleNumber === 0) {
            return max(60, min(3600, Setting::int(Setting::KEY_TTS_FULL_DURATION_SECONDS, 600)));
        }

        return max(30, min(3600, Setting::int(
            Setting::KEY_TTS_MODULE_DURATION_SECONDS,
            (int) config('sehati.tts_module_duration_seconds', 180),
        )));
    }

    /**
     * Props papan TTS untuk halaman GET /tts (tanpa huruf jawaban sebelum sah).
     *
     * @return array{
     *     grid: array{rows: int, cols: int, cells: list<array{key: string, row: int, col: int, number: int|null}>},
     *     words: list<array{id: int, number: int, direction: 'mendatar'|'menurun', length: int, row: int, col: int, clue: string}>,
     *     entries: array<string, string>,
     *     starterClues: array<string, string>,
     *     status: 'belum'|'berjalan'|'selesai',
     *     hintsUsed: int,
     *     hintLimit: int,
     *     hintsRemaining: int,
     *     durationSeconds: int,
     *     revealed: bool,
     *     completed: bool,
     *     facts: list<array{id: int, urutan: int, teks: string}>,
     * }
     */
    public function getBoardData(User $user, int $moduleNumber): array
    {
        $layout = $this->layout($moduleNumber);
        $progress = $this->findProgress($user, $moduleNumber);

        $entries = $this->sanitizeStoredEntries($layout, $progress?->saved_entries);
        $hintsUsed = max(0, (int) ($progress->hints_used ?? 0));
        $hintLimit = $this->hintLimit();
        $revealed = (bool) ($progress->revealed ?? false);
        $completed = (bool) ($progress->is_completed ?? false);

        $status = $completed
            ? 'selesai'
            : (($entries !== [] || $hintsUsed > 0 || $revealed) ? 'berjalan' : 'belum');

        return [
            'grid' => $layout->publicGrid(),
            'words' => $layout->words(),
            'entries' => $entries,
            'starterClues' => $layout->starterClues(),
            'status' => $status,
            'hintsUsed' => $hintsUsed,
            'hintLimit' => $hintLimit,
            'hintsRemaining' => max(0, $hintLimit - $hintsUsed),
            'durationSeconds' => $this->durationSeconds($moduleNumber),
            'revealed' => $revealed,
            'completed' => $completed,
            'facts' => $completed ? $this->factsList() : [],
        ];
    }

    /**
     * Menyimpan perubahan batch kecil sel TTS dan memeriksa penyelesaian papan di server.
     *
     * @param  array<string, string|null>  $changes
     * @return array{
     *     saved: bool,
     *     entries: array<string, string>,
     *     selesai: bool,
     *     completed: bool,
     *     revealed: bool,
     *     hintsUsed: int,
     *     hintsRemaining: int,
     *     allFilled: bool,
     *     passed: bool,
     *     correctWords: int,
     *     totalWords: int,
     *     percent: int,
     *     passingPercent: int,
     *     correctCells: list<string>,
     *     incorrectCells: list<string>,
     *     facts: list<array{id: int, urutan: int, teks: string}>,
     * }
     */
    public function saveEntries(User $user, int $moduleNumber, array $changes): array
    {
        $layout = $this->layout($moduleNumber);
        $hintLimit = $this->hintLimit();

        return DB::transaction(function () use ($user, $moduleNumber, $changes, $layout, $hintLimit): array {
            $progress = $this->lockOrCreateProgress($user, $moduleNumber);

            if ($progress->revealed) {
                throw ValidationException::withMessages([
                    'board' => 'Papan sedang menampilkan jawaban. Tekan Ulangi terlebih dahulu untuk mengosongkan papan dan mengisi sendiri.',
                ]);
            }

            $entries = $this->sanitizeStoredEntries($layout, $progress->saved_entries);

            foreach ($changes as $cellKey => $rawValue) {
                if (! $layout->hasCellKey($cellKey)) {
                    throw ValidationException::withMessages([
                        'entries' => "Sel \"{$cellKey}\" bukan kotak huruf yang aktif.",
                    ]);
                }

                if ($rawValue === null || trim($rawValue) === '') {
                    unset($entries[$cellKey]);

                    continue;
                }

                $letter = strtoupper(trim($rawValue));
                if (preg_match('/^[A-Z]$/', $letter) !== 1) {
                    throw ValidationException::withMessages([
                        'entries' => 'Isian setiap kotak harus berupa satu huruf A sampai Z.',
                    ]);
                }

                $entries[$cellKey] = $letter;
            }

            ksort($entries);
            $progress->saved_entries = $entries;

            $evaluation = $this->evaluateBoard($layout, $entries, $moduleNumber);
            $boardPassed = $evaluation['passed'];
            if ($boardPassed && ! $progress->is_completed) {
                $progress->is_completed = true;
                $progress->completed_at = now();
            }

            $progress->save();

            return [
                'saved' => true,
                'entries' => $entries,
                'selesai' => $boardPassed,
                'completed' => (bool) $progress->is_completed,
                'revealed' => (bool) $progress->revealed,
                'hintsUsed' => (int) $progress->hints_used,
                'hintsRemaining' => max(0, $hintLimit - (int) $progress->hints_used),
                'allFilled' => $evaluation['allFilled'],
                'passed' => $boardPassed,
                'correctWords' => $evaluation['correctWords'],
                'totalWords' => $evaluation['totalWords'],
                'percent' => $evaluation['percent'],
                'passingPercent' => $evaluation['passingPercent'],
                'correctCells' => $evaluation['allFilled'] ? $evaluation['correctCells'] : [],
                'incorrectCells' => $evaluation['allFilled'] ? $evaluation['incorrectCells'] : [],
                'facts' => $boardPassed ? $this->factsList() : [],
            ];
        });
    }

    /**
     * Memeriksa sel yang sudah diisi pemain tanpa membocorkan huruf kunci jawaban.
     *
     * @return array{
     *     correctCells: list<string>,
     *     incorrectCells: list<string>,
     *     correctWords: int,
     *     totalWords: int,
     *     allFilled: bool,
     *     percent: int,
     *     passingPercent: int,
     *     passed: bool,
     *     selesai: bool,
     *     completed: bool,
     *     timedOut: bool,
     *     facts: list<array{id: int, urutan: int, teks: string}>,
     * }
     */
    public function checkEntries(User $user, int $moduleNumber, bool $fromTimeout = false): array
    {
        $layout = $this->layout($moduleNumber);

        if (! $fromTimeout) {
            $progress = $this->findProgress($user, $moduleNumber);
            $entries = $this->sanitizeStoredEntries($layout, $progress?->saved_entries);
            $evaluation = $this->evaluateBoard($layout, $entries, $moduleNumber);

            return [
                'correctCells' => $evaluation['correctCells'],
                'incorrectCells' => $evaluation['incorrectCells'],
                'correctWords' => $evaluation['correctWords'],
                'totalWords' => $evaluation['totalWords'],
                'allFilled' => $evaluation['allFilled'],
                'percent' => $evaluation['percent'],
                'passingPercent' => $evaluation['passingPercent'],
                'passed' => $evaluation['passed'],
                'selesai' => $evaluation['passed'],
                'completed' => (bool) ($progress->is_completed ?? false),
                'timedOut' => false,
                'facts' => $evaluation['passed'] ? $this->factsList() : [],
            ];
        }

        return DB::transaction(function () use ($user, $moduleNumber, $layout): array {
            $progress = $this->lockOrCreateProgress($user, $moduleNumber);
            $entries = $this->sanitizeStoredEntries($layout, $progress->saved_entries);
            $evaluation = $this->evaluateBoard($layout, $entries, $moduleNumber);

            $passed = ! $progress->revealed
                && $evaluation['totalWords'] > 0
                && $evaluation['percent'] >= $evaluation['passingPercent'];

            if ($passed && ! $progress->is_completed) {
                $progress->is_completed = true;
                $progress->completed_at = now();
                $progress->save();
            }

            return [
                'correctCells' => $evaluation['correctCells'],
                'incorrectCells' => $evaluation['incorrectCells'],
                'correctWords' => $evaluation['correctWords'],
                'totalWords' => $evaluation['totalWords'],
                'allFilled' => $evaluation['allFilled'],
                'percent' => $evaluation['percent'],
                'passingPercent' => $evaluation['passingPercent'],
                'passed' => $passed,
                'selesai' => $passed,
                'completed' => (bool) $progress->is_completed,
                'timedOut' => true,
                'facts' => $passed ? $this->factsList() : [],
            ];
        });
    }

    /**
     * Memberikan satu huruf bantuan untuk sel kosong atau salah selama jatah hint masih ada.
     *
     * @return array{
     *     cell: string,
     *     letter: string,
     *     entries: array<string, string>,
     *     hintsUsed: int,
     *     hintLimit: int,
     *     hintsRemaining: int,
     *     selesai: bool,
     *     completed: bool,
     *     allFilled: bool,
     *     passed: bool,
     *     correctWords: int,
     *     totalWords: int,
     *     percent: int,
     *     passingPercent: int,
     *     correctCells: list<string>,
     *     incorrectCells: list<string>,
     *     facts: list<array{id: int, urutan: int, teks: string}>,
     * }
     */
    public function useHint(User $user, int $moduleNumber, string $cellKey): array
    {
        $layout = $this->layout($moduleNumber);
        $hintLimit = $this->hintLimit();

        if (! $layout->hasCellKey($cellKey)) {
            throw ValidationException::withMessages([
                'cell' => 'Pilih kotak huruf yang aktif untuk menggunakan hint.',
            ]);
        }

        $answerLetter = $layout->answerAt($cellKey);
        if ($answerLetter === null) {
            throw ValidationException::withMessages([
                'cell' => 'Kotak yang dipilih tidak valid.',
            ]);
        }

        return DB::transaction(function () use ($user, $moduleNumber, $cellKey, $answerLetter, $layout, $hintLimit): array {
            $progress = $this->lockOrCreateProgress($user, $moduleNumber);

            if ($progress->revealed) {
                throw ValidationException::withMessages([
                    'board' => 'Hint tidak tersedia saat seluruh jawaban sedang ditampilkan. Tekan Ulangi dulu.',
                ]);
            }

            if ($progress->hints_used >= $hintLimit) {
                throw ValidationException::withMessages([
                    'hint' => 'Jatah hint pada percobaan ini sudah habis.',
                ]);
            }

            $entries = $this->sanitizeStoredEntries($layout, $progress->saved_entries);

            if (($entries[$cellKey] ?? null) === $answerLetter) {
                throw ValidationException::withMessages([
                    'cell' => 'Kotak ini sudah terisi huruf yang tepat. Pilih kotak lain yang masih kosong atau perlu diperbaiki.',
                ]);
            }

            $entries[$cellKey] = $answerLetter;
            ksort($entries);

            $progress->saved_entries = $entries;
            $progress->hints_used = $progress->hints_used + 1;

            $evaluation = $this->evaluateBoard($layout, $entries, $moduleNumber);
            $boardPassed = $evaluation['passed'];
            if ($boardPassed && ! $progress->is_completed) {
                $progress->is_completed = true;
                $progress->completed_at = now();
            }

            $progress->save();

            return [
                'cell' => $cellKey,
                'letter' => $answerLetter,
                'entries' => $entries,
                'hintsUsed' => (int) $progress->hints_used,
                'hintLimit' => $hintLimit,
                'hintsRemaining' => max(0, $hintLimit - (int) $progress->hints_used),
                'selesai' => $boardPassed,
                'completed' => (bool) $progress->is_completed,
                'allFilled' => $evaluation['allFilled'],
                'passed' => $boardPassed,
                'correctWords' => $evaluation['correctWords'],
                'totalWords' => $evaluation['totalWords'],
                'percent' => $evaluation['percent'],
                'passingPercent' => $evaluation['passingPercent'],
                'correctCells' => $evaluation['allFilled'] ? $evaluation['correctCells'] : [],
                'incorrectCells' => $evaluation['allFilled'] ? $evaluation['incorrectCells'] : [],
                'facts' => $boardPassed ? $this->factsList() : [],
            ];
        });
    }

    /**
     * Menampilkan seluruh jawaban pada papan dan menandai revealed = true (tidak pernah menyelesaikan TTS).
     *
     * @return array{
     *     entries: array<string, string>,
     *     revealed: bool,
     *     selesai: bool,
     *     completed: bool,
     *     hintsUsed: int,
     *     hintsRemaining: int,
     * }
     */
    public function revealAnswers(User $user, int $moduleNumber): array
    {
        $layout = $this->layout($moduleNumber);
        $hintLimit = $this->hintLimit();

        return DB::transaction(function () use ($user, $moduleNumber, $layout, $hintLimit): array {
            $progress = $this->lockOrCreateProgress($user, $moduleNumber);

            $answers = $layout->answerMap();
            ksort($answers);

            $progress->saved_entries = $answers;
            $progress->revealed = true;
            $progress->save();

            return [
                'entries' => $answers,
                'revealed' => true,
                'selesai' => false,
                'completed' => (bool) $progress->is_completed,
                'hintsUsed' => (int) $progress->hints_used,
                'hintsRemaining' => max(0, $hintLimit - (int) $progress->hints_used),
            ];
        });
    }

    /**
     * Mengosongkan papan, mereset hint dan revealed tanpa mengubah status selesai jika sudah tercapai.
     *
     * @return array{
     *     entries: array<string, string>,
     *     revealed: bool,
     *     selesai: bool,
     *     completed: bool,
     *     hintsUsed: int,
     *     hintLimit: int,
     *     hintsRemaining: int,
     * }
     */
    public function resetBoard(User $user, int $moduleNumber): array
    {
        $hintLimit = $this->hintLimit();

        return DB::transaction(function () use ($user, $moduleNumber, $hintLimit): array {
            $progress = $this->lockOrCreateProgress($user, $moduleNumber);

            $progress->saved_entries = [];
            $progress->hints_used = 0;
            $progress->revealed = false;
            $progress->save();

            return [
                'entries' => [],
                'revealed' => false,
                'selesai' => false,
                'completed' => (bool) $progress->is_completed,
                'hintsUsed' => 0,
                'hintLimit' => $hintLimit,
                'hintsRemaining' => $hintLimit,
            ];
        });
    }

    /**
     * Mengisi progres selesai untuk seeder/perintah artisan lokal memakai data layout valid.
     */
    public function seedCompletedForUser(User $user, int $moduleNumber = 1): GameProgress
    {
        $layout = $this->layout($moduleNumber);
        $answers = $layout->answerMap();
        ksort($answers);

        return GameProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'game_type' => self::GAME_TYPE,
                'module_number' => $moduleNumber,
            ],
            [
                'saved_entries' => $answers,
                'hints_used' => 0,
                'revealed' => false,
                'is_completed' => true,
                'completed_at' => now(),
            ],
        );
    }

    /**
     * @return list<array{id: int, urutan: int, teks: string}>
     */
    public function factsList(): array
    {
        return array_values(
            CrosswordFact::query()
                ->orderBy('urutan')
                ->orderBy('id')
                ->get(['id', 'urutan', 'teks'])
                ->map(static fn (CrosswordFact $fact): array => [
                    'id' => $fact->id,
                    'urutan' => $fact->urutan,
                    'teks' => $fact->teks,
                ])
                ->all(),
        );
    }

    public function findProgress(User $user, int $moduleNumber): ?GameProgress
    {
        return GameProgress::query()
            ->where('user_id', $user->id)
            ->where('game_type', $this->gameTypeForModule($moduleNumber))
            ->where('module_number', $moduleNumber)
            ->first();
    }

    private function gameTypeForModule(int $moduleNumber): string
    {
        return $moduleNumber === 0 ? self::FULL_GAME_TYPE : self::GAME_TYPE;
    }

    private function lockOrCreateProgress(User $user, int $moduleNumber): GameProgress
    {
        $gameType = $this->gameTypeForModule($moduleNumber);

        $progress = GameProgress::query()
            ->where('user_id', $user->id)
            ->where('game_type', $gameType)
            ->where('module_number', $moduleNumber)
            ->lockForUpdate()
            ->first();

        if ($progress !== null) {
            return $progress;
        }

        GameProgress::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'game_type' => $gameType,
                'module_number' => $moduleNumber,
            ],
            [
                'saved_entries' => [],
                'hints_used' => 0,
                'revealed' => false,
                'is_completed' => false,
                'completed_at' => null,
            ],
        );

        return GameProgress::query()
            ->where('user_id', $user->id)
            ->where('game_type', $gameType)
            ->where('module_number', $moduleNumber)
            ->lockForUpdate()
            ->firstOrFail();
    }

    /**
     * @param  array<mixed>|null  $stored
     * @return array<string, string>
     */
    private function sanitizeStoredEntries(CrosswordLayout $layout, ?array $stored): array
    {
        if ($stored === null || $stored === []) {
            return [];
        }

        $clean = [];
        foreach ($stored as $cellKey => $value) {
            if (! is_string($cellKey) || ! $layout->hasCellKey($cellKey)) {
                continue;
            }

            if (! is_string($value)) {
                continue;
            }

            $letter = strtoupper(trim($value));
            if (preg_match('/^[A-Z]$/', $letter) === 1) {
                $clean[$cellKey] = $letter;
            }
        }

        ksort($clean);

        return $clean;
    }

    /**
     * Mengevaluasi seluruh sel terisi, jumlah kata benar, serta kelulusan ketika seluruh kotak aktif terisi.
     *
     * @param  array<string, string>  $entries
     * @return array{
     *     allFilled: bool,
     *     passed: bool,
     *     correctWords: int,
     *     totalWords: int,
     *     percent: int,
     *     passingPercent: int,
     *     correctCells: list<string>,
     *     incorrectCells: list<string>,
     * }
     */
    private function evaluateBoard(CrosswordLayout $layout, array $entries, int $moduleNumber): array
    {
        $answerMap = $layout->answerMap();
        $correctCells = [];
        $incorrectCells = [];

        foreach ($entries as $cellKey => $letter) {
            $expected = $answerMap[$cellKey] ?? null;
            if ($expected === null) {
                continue;
            }

            if ($letter === $expected) {
                $correctCells[] = $cellKey;
            } else {
                $incorrectCells[] = $cellKey;
            }
        }

        $allFilled = count($answerMap) > 0 && count($entries) === count($answerMap);
        $totalWords = $layout->wordCount();
        $correctWords = $layout->countCorrectWords($entries);
        $percent = $totalWords > 0 ? (int) round($correctWords / $totalWords * 100) : 0;
        $passingPercent = $this->passingPercent($moduleNumber);
        $passed = $allFilled && $totalWords > 0 && $percent >= $passingPercent;

        return [
            'allFilled' => $allFilled,
            'passed' => $passed,
            'correctWords' => $correctWords,
            'totalWords' => $totalWords,
            'percent' => $percent,
            'passingPercent' => $passingPercent,
            'correctCells' => $correctCells,
            'incorrectCells' => $incorrectCells,
        ];
    }
}
