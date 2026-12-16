<?php

namespace App\Services;

use App\Models\Module;
use App\Models\ModuleCard;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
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
            'questionCount' => $module->quizQuestions->count(),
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
     * Mengembalikan soal kuis TANPA indeks jawaban benar dan TANPA penjelasan.
     *
     * @return array<string, mixed>
     */
    public function getQuizData(User $user, int $moduleNumber): array
    {
        $module = Module::query()
            ->where('module_number', $moduleNumber)
            ->with(['quizQuestions' => function ($query): void {
                $query->select(['id', 'module_id', 'question_number', 'question', 'options'])
                    ->orderBy('question_number');
            }])
            ->firstOrFail();

        $progress = ModuleProgress::query()
            ->where('user_id', $user->id)
            ->where('module_number', $moduleNumber)
            ->first();

        return [
            'moduleNumber' => $module->module_number,
            'moduleTitle' => $module->title,
            'isCompleted' => $progress?->status === 'completed',
            'questions' => $module->quizQuestions->values()->map(fn (QuizQuestion $q): array => [
                'id' => $q->id,
                'question_number' => $q->question_number,
                'question' => $q->question,
                'options' => $q->options,
            ])->all(),
        ];
    }

    /**
     * Menilai kuis di server, menyimpan percobaan baru, dan menandai modul selesai pada percobaan pertama.
     *
     * @param  array<int|string, mixed>  $submittedAnswers
     */
    public function submitQuiz(User $user, int $moduleNumber, array $submittedAnswers): QuizAttempt
    {
        $module = Module::query()
            ->where('module_number', $moduleNumber)
            ->with(['cards:id,module_id', 'quizQuestions'])
            ->firstOrFail();

        $totalCards = $module->cards->count();
        $questions = $module->quizQuestions;

        if ($questions->isEmpty()) {
            throw ValidationException::withMessages([
                'answers' => 'Soal kuis untuk modul ini belum tersedia.',
            ]);
        }

        $score = 0;
        $normalizedAnswers = [];

        foreach ($questions as $question) {
            $rawChoice = $submittedAnswers[$question->id]
                ?? $submittedAnswers[(string) $question->id]
                ?? null;

            if (
                $rawChoice === null
                || is_bool($rawChoice)
                || is_array($rawChoice)
                || (is_float($rawChoice) && floor($rawChoice) !== $rawChoice)
                || (! is_int($rawChoice) && ! (is_string($rawChoice) && ctype_digit($rawChoice)))
            ) {
                throw ValidationException::withMessages([
                    'answers' => 'Pastikan semua soal kuis sudah dijawab sebelum mengirim.',
                ]);
            }

            $selectedIndex = (int) $rawChoice;
            $optionCount = count($question->options);

            if ($selectedIndex < 0 || $selectedIndex >= $optionCount) {
                throw ValidationException::withMessages([
                    'answers' => 'Ada pilihan jawaban kuis yang tidak valid.',
                ]);
            }

            $normalizedAnswers[$question->id] = $selectedIndex;

            if ($selectedIndex === (int) $question->correct_index) {
                $score++;
            }
        }

        return DB::transaction(function () use (
            $user,
            $moduleNumber,
            $totalCards,
            $score,
            $questions,
            $normalizedAnswers,
        ): QuizAttempt {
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
                abort(403, 'Selesaikan membaca seluruh kartu materi sebelum mengirim kuis.');
            }

            $attempt = QuizAttempt::create([
                'user_id' => $user->id,
                'module_number' => $moduleNumber,
                'score' => $score,
                'total_questions' => $questions->count(),
                'answers' => $normalizedAnswers,
                'attempted_at' => now(),
            ]);

            if (! $isAlreadyCompleted) {
                $progress->forceFill([
                    'status' => 'completed',
                    'last_card' => max($totalCards, (int) $progress->last_card),
                    'furthest_card' => max($totalCards, (int) $progress->furthest_card),
                    'completed_at' => now(),
                ])->save();
            }

            return $attempt;
        });
    }

    /**
     * Mengembalikan hasil percobaan TERAKHIR milik pengguna untuk modul tertentu.
     *
     * @return array<string, mixed>|null
     */
    public function getQuizResultData(User $user, int $moduleNumber): ?array
    {
        $latestAttempt = QuizAttempt::query()
            ->where('user_id', $user->id)
            ->where('module_number', $moduleNumber)
            ->orderByDesc('attempted_at')
            ->orderByDesc('id')
            ->first();

        if ($latestAttempt === null) {
            return null;
        }

        $module = Module::query()
            ->where('module_number', $moduleNumber)
            ->with('quizQuestions')
            ->firstOrFail();

        $allAttempts = QuizAttempt::query()
            ->where('user_id', $user->id)
            ->where('module_number', $moduleNumber)
            ->orderBy('attempted_at')
            ->orderBy('id')
            ->get();

        $bestScore = (int) $allAttempts->max('score');
        $firstScore = (int) ($allAttempts->first()->score ?? $latestAttempt->score);

        $savedAnswers = $latestAttempt->answers ?? [];

        $questionsBreakdown = $module->quizQuestions->values()->map(function (QuizQuestion $question) use ($savedAnswers): array {
            $rawSelected = $savedAnswers[$question->id] ?? $savedAnswers[(string) $question->id] ?? null;
            $userAnswerIndex = $rawSelected !== null ? (int) $rawSelected : null;
            $correctIndex = (int) $question->correct_index;

            return [
                'id' => $question->id,
                'question_number' => $question->question_number,
                'question' => $question->question,
                'options' => $question->options,
                'user_answer_index' => $userAnswerIndex,
                'correct_index' => $correctIndex,
                'is_correct' => $userAnswerIndex === $correctIndex,
                'explanation' => $question->explanation,
            ];
        })->all();

        $completedModulesCount = ModuleProgress::query()
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $nextModuleNumber = $moduleNumber < JourneyService::TOTAL_MODULES
            ? $moduleNumber + 1
            : null;

        return [
            'moduleNumber' => $module->module_number,
            'moduleTitle' => $module->title,
            'score' => $latestAttempt->score,
            'totalQuestions' => $latestAttempt->total_questions > 0
                ? $latestAttempt->total_questions
                : $module->quizQuestions->count(),
            'bestScore' => $bestScore,
            'firstScore' => $firstScore,
            'attemptCount' => $allAttempts->count(),
            'questions' => $questionsBreakdown,
            'nextModuleNumber' => $nextModuleNumber,
            'ttsUnlocked' => $completedModulesCount === JourneyService::TOTAL_MODULES,
        ];
    }
}
