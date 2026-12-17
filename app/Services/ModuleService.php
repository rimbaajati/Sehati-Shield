<?php

namespace App\Services;

use App\Models\CrosswordWord;
use App\Models\Module;
use App\Models\ModuleCard;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ModuleService
{
    public const WORDS_PER_MINUTE = 200;

    /**
     * Menghitung perkiraan durasi baca (menit) dari daftar kartu materi, dibulatkan ke atas, minimal 1 menit.
     *
     * @param  iterable<ModuleCard>  $cards
     */
    public function estimateReadingMinutes(iterable $cards): int
    {
        $totalWords = 0;

        foreach ($cards as $card) {
            $parts = [
                $card->title,
                $card->body,
                ...($card->key_points ?? []),
            ];

            $combined = trim(implode(' ', $parts));
            if ($combined === '') {
                continue;
            }

            $words = preg_split('/\s+/u', strip_tags($combined), -1, PREG_SPLIT_NO_EMPTY);
            if ($words !== false) {
                $totalWords += count($words);
            }
        }

        return max(1, (int) ceil($totalWords / self::WORDS_PER_MINUTE));
    }

    /**
     * Data pembaca kartu materi untuk GET /belajar/{no} tanpa mengirim soal, indeks benar, atau penjelasan.
     *
     * @return array<string, mixed>
     */
    public function getReaderData(User $user, int $moduleNumber): array
    {
        $module = Module::query()
            ->where('module_number', $moduleNumber)
            ->with(['cards', 'quizQuestions:id,module_id'])
            ->firstOrFail();

        $progress = ModuleProgress::query()
            ->where('user_id', $user->id)
            ->where('module_number', $moduleNumber)
            ->first();

        $totalCards = max(1, $module->cards->count());
        $isCompleted = $progress?->status === 'completed';

        $lastCard = max(1, min($totalCards, (int) ($progress->last_card ?? 1)));
        $furthestCard = $isCompleted
            ? $totalCards
            : max($lastCard, min($totalCards, (int) ($progress->furthest_card ?? 1)));

        $attempts = QuizAttempt::query()
            ->where('user_id', $user->id)
            ->where('module_number', $moduleNumber)
            ->orderBy('attempted_at')
            ->orderBy('id')
            ->get();

        $bestQuizScore = $attempts->isNotEmpty() ? (int) $attempts->max('score') : null;
        $firstQuizScore = $attempts->first()?->score;

        return [
            'number' => $module->module_number,
            'title' => $module->title,
            'description' => $module->description,
            'estimatedMinutes' => $this->estimateReadingMinutes($module->cards),
            'status' => $isCompleted ? JourneyService::STATUS_SELESAI : JourneyService::STATUS_BERJALAN,
            'isCompleted' => $isCompleted,
            'lastCard' => $lastCard,
            'furthestCard' => $furthestCard,
            'totalCards' => $module->cards->count(),
            // Kuis modul berupa TTS: jumlah soal = jumlah kata pada papan modul ini.
            'questionCount' => CrosswordWord::query()->where('module_number', $moduleNumber)->count(),
            'bestQuizScore' => $bestQuizScore,
            'firstQuizScore' => $firstQuizScore !== null ? (int) $firstQuizScore : null,
            'attemptCount' => $attempts->count(),
            'canStartQuiz' => $isCompleted || $furthestCard >= $module->cards->count(),
            'cards' => $module->cards->values()->map(fn (ModuleCard $card): array => [
                'card_number' => $card->card_number,
                'title' => $card->title,
                'body' => $card->body,
                'key_points' => $card->key_points ?? [],
            ])->all(),
        ];
    }

    /**
     * Menyimpan posisi kartu terakhir dibuka secara berurutan (1-based) tanpa menurunkan furthest_card.
     *
     * @return array{saved: bool, last_card: int, furthest_card: int, can_start_quiz: bool}
     */
    public function savePosition(User $user, int $moduleNumber, int $cardNumber): array
    {
        $module = Module::query()
            ->where('module_number', $moduleNumber)
            ->with('cards:id,module_id,card_number')
            ->firstOrFail();

        $totalCards = $module->cards->count();

        if ($cardNumber < 1 || $cardNumber > $totalCards) {
            throw ValidationException::withMessages([
                'card_number' => "Nomor kartu harus di antara 1 sampai {$totalCards}.",
            ]);
        }

        return DB::transaction(function () use ($user, $moduleNumber, $cardNumber, $totalCards): array {
            $progress = ModuleProgress::query()
                ->where('user_id', $user->id)
                ->where('module_number', $moduleNumber)
                ->lockForUpdate()
                ->first();

            if ($progress === null) {
                $progress = ModuleProgress::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'module_number' => $moduleNumber,
                    ],
                    [
                        'last_card' => 1,
                        'furthest_card' => 1,
                        'status' => 'in_progress',
                    ],
                );

                $progress = ModuleProgress::query()
                    ->whereKey($progress->id)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $isCompleted = $progress->status === 'completed';

            if (! $isCompleted && $cardNumber > $progress->furthest_card + 1) {
                throw ValidationException::withMessages([
                    'card_number' => 'Baca kartu materi secara berurutan ya, jangan melompati kartu.',
                ]);
            }

            $progress->forceFill([
                'last_card' => $cardNumber,
                'furthest_card' => max((int) $progress->furthest_card, $cardNumber),
            ])->save();

            return [
                'saved' => true,
                'last_card' => $progress->last_card,
                'furthest_card' => $progress->furthest_card,
                'can_start_quiz' => $isCompleted || $progress->furthest_card >= $totalCards,
            ];
        });
    }

    /**
     * Kuis modul kini berupa TTS: boleh dimulai setelah seluruh kartu materi terbaca.
     */
    public function canStartQuiz(User $user, int $moduleNumber): bool
    {
        $module = Module::query()
            ->where('module_number', $moduleNumber)
            ->withCount('cards')
            ->firstOrFail();

        $totalCards = (int) $module->cards_count;
        if ($totalCards === 0) {
            return false;
        }

        $progress = ModuleProgress::query()
            ->where('user_id', $user->id)
            ->where('module_number', $moduleNumber)
            ->first();

        if ($progress === null) {
            return false;
        }

        return $progress->status === 'completed' || $progress->furthest_card >= $totalCards;
    }

    /**
     * Ambang penyelesaian kuis TTS (persen kata benar). Diatur admin, bawaan 80%.
     */
    public function passingPercent(): int
    {
        return max(1, min(100, Setting::int(Setting::KEY_TTS_PASSING_PERCENT, 80)));
    }

    /**
     * Menyimpan satu percobaan kuis TTS dan menandai modul selesai bila ambang tercapai.
     *
     * @return array{passed: bool, score: int, total: int, percent: int, passingPercent: int, moduleCompleted: bool}
     */
    public function recordCrosswordQuiz(User $user, int $moduleNumber, int $correctWords, int $totalWords): array
    {
        $module = Module::query()
            ->where('module_number', $moduleNumber)
            ->withCount('cards')
            ->firstOrFail();

        $totalCards = (int) $module->cards_count;
        $passing = $this->passingPercent();

        if ($totalWords < 1) {
            throw ValidationException::withMessages([
                'quiz' => 'Soal kuis TTS untuk modul ini belum tersedia.',
            ]);
        }

        $percent = (int) round($correctWords / $totalWords * 100);
        $passed = $percent >= $passing;

        return DB::transaction(function () use ($user, $moduleNumber, $correctWords, $totalWords, $percent, $passed, $passing, $totalCards): array {
            $progress = ModuleProgress::query()
                ->where('user_id', $user->id)
                ->where('module_number', $moduleNumber)
                ->lockForUpdate()
                ->first();

            if ($progress === null) {
                $progress = ModuleProgress::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'module_number' => $moduleNumber,
                    ],
                    [
                        'last_card' => 1,
                        'furthest_card' => 1,
                        'status' => 'in_progress',
                    ],
                );

                $progress = ModuleProgress::query()
                    ->whereKey($progress->id)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $isAlreadyCompleted = $progress->status === 'completed';

            if (! $isAlreadyCompleted && $progress->furthest_card < $totalCards) {
                abort(403, 'Selesaikan membaca seluruh kartu materi sebelum mengirim kuis TTS.');
            }

            // Skor percobaan selalu dicatat, tetapi modul selesai hanya bila lulus ambang.
            QuizAttempt::create([
                'user_id' => $user->id,
                'module_number' => $moduleNumber,
                'score' => $correctWords,
                'total_questions' => $totalWords,
                'answers' => ['score_percent' => $percent, 'passed' => $passed],
                'attempted_at' => now(),
            ]);

            if ($passed && ! $isAlreadyCompleted) {
                $progress->forceFill([
                    'status' => 'completed',
                    'last_card' => max($totalCards, (int) $progress->last_card),
                    'furthest_card' => max($totalCards, (int) $progress->furthest_card),
                    'completed_at' => now(),
                ])->save();
            }

            return [
                'passed' => $passed,
                'score' => $correctWords,
                'total' => $totalWords,
                'percent' => $percent,
                'passingPercent' => $passing,
                'moduleCompleted' => $progress->status === 'completed',
            ];
        });
    }

    /**
     * Mengembalikan hasil percobaan TERAKHIR milik pengguna untuk modul tertentu.
     *
     * @return array<string, mixed>|null
     */
    public function getQuizResultData(User $user, int $moduleNumber): ?array
    {
        $attempts = QuizAttempt::query()
            ->where('user_id', $user->id)
            ->where('module_number', $moduleNumber)
            ->orderBy('attempted_at')
            ->orderBy('id')
            ->get();

        if ($attempts->isEmpty()) {
            return null;
        }

        $module = Module::query()->where('module_number', $moduleNumber)->firstOrFail();
        $latest = $attempts->last();
        $passing = $this->passingPercent();
        $percent = (int) round((int) $latest->score / max(1, (int) $latest->total_questions) * 100);

        $progress = ModuleProgress::query()
            ->where('user_id', $user->id)
            ->where('module_number', $moduleNumber)
            ->first();

        $nextModuleNumber = $moduleNumber < JourneyService::TOTAL_MODULES ? $moduleNumber + 1 : null;

        return [
            'moduleNumber' => $module->module_number,
            'moduleTitle' => $module->title,
            'score' => (int) $latest->score,
            'totalWords' => (int) $latest->total_questions,
            'percent' => $percent,
            'passingPercent' => $passing,
            'passed' => $percent >= $passing,
            'bestScore' => (int) $attempts->max('score'),
            'attemptCount' => $attempts->count(),
            'nextModuleNumber' => $nextModuleNumber,
            'moduleCompleted' => $progress?->status === 'completed',
        ];
    }
}
