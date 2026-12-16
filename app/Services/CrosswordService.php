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

    /**
     * Papan TTS milik satu modul. Setiap modul punya papan sendiri.
     */
    public function layout(int $moduleNumber): CrosswordLayout
    {
        $words = CrosswordWord::query()
            ->where('module_number', $moduleNumber)
            ->orderBy('row')
            ->orderBy('col')
            ->orderBy('id')
            ->get();

        return CrosswordLayout::fromWords($words);
    }

    public function hintLimit(): int
    {
        // Nilai dari panel admin diutamakan; config hanya nilai bawaan.
        return max(0, Setting::int(Setting::KEY_TTS_HINT_LIMIT, (int) config('sehati.tts_hint_limit', 3)));
    }

    /**
     * Props papan TTS untuk halaman GET /tts (tanpa huruf jawaban sebelum sah).
     *
     * @return array{
     *     grid: array{rows: int, cols: int, cells: list<array{key: string, row: int, col: int, number: int|null}>},
     *     words: list<array{id: int, number: int, direction: 'mendatar'|'menurun', length: int, row: int, col: int, clue: string}>,
     *     entries: array<string, string>,
     *     status: 'belum'|'berjalan'|'selesai',
     *     hintsUsed: int,
     *     hintLimit: int,
     *     hintsRemaining: int,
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
            'status' => $status,
            'hintsUsed' => $hintsUsed,
            'hintLimit' => $hintLimit,
            'hintsRemaining' => max(0, $hintLimit - $hintsUsed),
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

            $boardSolved = $this->isBoardSolved($layout, $entries);
            if ($boardSolved && ! $progress->is_completed) {
                $progress->is_completed = true;
                $progress->completed_at = now();
            }

            $progress->save();

            return [
                'saved' => true,
                'entries' => $entries,
                'selesai' => $boardSolved,
                'completed' => (bool) $progress->is_completed,
                'revealed' => (bool) $progress->revealed,
                'hintsUsed' => (int) $progress->hints_used,
                'hintsRemaining' => max(0, $hintLimit - (int) $progress->hints_used),
                'facts' => $boardSolved ? $this->factsList() : [],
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
     * }
     */
    public function checkEntries(User $user, int $moduleNumber): array
    {
        $layout = $this->layout($moduleNumber);
        $answerMap = $layout->answerMap();

        $progress = $this->findProgress($user, $moduleNumber);

        $entries = $this->sanitizeStoredEntries($layout, $progress?->saved_entries);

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

        return [
            'correctCells' => $correctCells,
            'incorrectCells' => $incorrectCells,
            'correctWords' => $layout->countCorrectWords($entries),
            'totalWords' => $layout->wordCount(),
        ];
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

            $boardSolved = $this->isBoardSolved($layout, $entries);
            if ($boardSolved && ! $progress->is_completed) {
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
                'selesai' => $boardSolved,
                'completed' => (bool) $progress->is_completed,
                'facts' => $boardSolved ? $this->factsList() : [],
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
            ->where('game_type', self::GAME_TYPE)
            ->where('module_number', $moduleNumber)
            ->first();
    }

    private function lockOrCreateProgress(User $user, int $moduleNumber): GameProgress
    {
        $progress = GameProgress::query()
            ->where('user_id', $user->id)
            ->where('game_type', self::GAME_TYPE)
            ->where('module_number', $moduleNumber)
            ->lockForUpdate()
            ->first();

        if ($progress !== null) {
            return $progress;
        }

        GameProgress::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'game_type' => self::GAME_TYPE,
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
            ->where('game_type', self::GAME_TYPE)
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
     * @param  array<string, string>  $entries
     */
    private function isBoardSolved(CrosswordLayout $layout, array $entries): bool
    {
        $answerMap = $layout->answerMap();
        if (count($entries) !== count($answerMap)) {
            return false;
        }

        foreach ($answerMap as $cellKey => $expectedLetter) {
            if (($entries[$cellKey] ?? null) !== $expectedLetter) {
                return false;
            }
        }

        return true;
    }
}
