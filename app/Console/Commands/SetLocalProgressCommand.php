<?php

namespace App\Console\Commands;

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\AssessmentItem;
use App\Models\Module;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\CrosswordService;
use App\Services\JourneyService;
use App\Services\ModuleService;
use App\Services\SelfEfficacyScorer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SetLocalProgressCommand extends Command
{
    protected $signature = 'sehati:progres
        {username : Username peserta}
        {langkah : Titik perjalanan (baru|pretest|modul|modul:1..5|tts|posttest)}';

    protected $description = 'Mengatur data progres uji seorang peserta ke titik perjalanan tertentu (khusus lingkungan local)';

    public function handle(
        JourneyService $journeyService,
        SelfEfficacyScorer $scorer,
        ModuleService $moduleService,
        CrosswordService $crosswordService,
    ): int {
        if (! app()->environment('local')) {
            $this->error('Perintah sehati:progres hanya boleh dijalankan pada lingkungan local (APP_ENV=local).');

            return self::FAILURE;
        }

        $username = trim((string) $this->argument('username'));
        $stepArg = Str::lower(trim((string) $this->argument('langkah')));

        $user = User::query()
            ->whereRaw('LOWER(username) = ?', [Str::lower($username)])
            ->first();

        if (! $user) {
            $this->error("Pengguna dengan username \"{$username}\" tidak ditemukan.");

            return self::FAILURE;
        }

        if (! $user->isParticipant()) {
            $this->error('Hanya akun peserta yang memiliki progres perjalanan belajar.');

            return self::FAILURE;
        }

        $targetModule = null;
        if (preg_match('/^modul:([1-5])$/', $stepArg, $matches) === 1) {
            $targetModule = (int) $matches[1];
        } elseif (! in_array($stepArg, ['baru', 'pretest', 'modul', 'tts', 'posttest'], true)) {
            $this->error('Nilai langkah tidak valid. Gunakan: baru, pretest, modul, modul:1 sampai modul:5, tts, atau posttest.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($user, $stepArg, $targetModule, $scorer, $moduleService): void {
            $this->clearUserProgress($user);

            if ($stepArg === 'baru') {
                return;
            }

            $this->seedSubmittedAssessment($user, 'pre', $scorer);

            if ($stepArg === 'pretest') {
                return;
            }

            $modulesToComplete = $targetModule ?? JourneyService::TOTAL_MODULES;
            for ($moduleNumber = 1; $moduleNumber <= $modulesToComplete; $moduleNumber++) {
                $this->seedCompletedModule($user, $moduleNumber, $moduleService);
            }

            // "modul" dan "modul:N" berhenti tepat setelah kelima modul (kuis TTS) selesai.
            if ($targetModule !== null || $stepArg === 'modul') {
                return;
            }

            if ($stepArg === 'tts') {
                // Alias lama: seluruh modul (termasuk kuis TTS) sudah selesai.
                return;
            }

            $this->seedSubmittedAssessment($user, 'post', $scorer);
        });

        $journey = $journeyService->forUser($user->fresh() ?? $user);

        $this->info("Progres \"{$user->username}\" diatur ke langkah \"{$stepArg}\" ({$journey->progressPercent}%).");

        return self::SUCCESS;
    }

    private function clearUserProgress(User $user): void
    {
        $user->assessments()->delete();
        $user->moduleProgress()->delete();
        $user->quizAttempts()->delete();
        $user->gameProgress()->delete();
    }

    private function seedCompletedModule(User $user, int $moduleNumber, ModuleService $moduleService): void
    {
        $module = Module::query()
            ->where('module_number', $moduleNumber)
            ->with(['cards:id,module_id'])
            ->first();

        if ($module !== null && $module->cards->isNotEmpty()) {
            $totalCards = $module->cards->count();
            for ($cardNumber = 1; $cardNumber <= $totalCards; $cardNumber++) {
                $moduleService->savePosition($user, $moduleNumber, $cardNumber);
            }

            // Kuis modul kini berupa TTS: selesaikan papannya lewat CrosswordService.
            $this->seedCrosswordForModule($user, $moduleNumber);

            return;
        }

        ModuleProgress::create([
            'user_id' => $user->id,
            'module_number' => $moduleNumber,
            'last_card' => 3,
            'furthest_card' => 3,
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        QuizAttempt::create([
            'user_id' => $user->id,
            'module_number' => $moduleNumber,
            'score' => 3,
            'total_questions' => 3,
            'answers' => [1 => 0, 2 => 0, 3 => 0],
            'attempted_at' => now(),
        ]);
    }

    /**
     * Menyelesaikan papan TTS modul lalu mencatat kuisnya sebagai lulus.
     */
    private function seedCrosswordForModule(User $user, int $moduleNumber): void
    {
        /** @var CrosswordService $crossword */
        $crossword = app(CrosswordService::class);
        $crossword->seedCompletedForUser($user, $moduleNumber);

        $checked = $crossword->checkEntries($user, $moduleNumber);

        app(ModuleService::class)->recordCrosswordQuiz(
            $user,
            $moduleNumber,
            $checked['correctWords'],
            $checked['totalWords'],
        );
    }

    private function seedSubmittedAssessment(User $user, string $type, SelfEfficacyScorer $scorer): void
    {
        $items = AssessmentItem::query()->orderBy('item_number')->get();

        if ($items->isEmpty()) {
            $scale = AssessmentItem::defaultScale();
            $items = collect([1, 2, 3])->map(fn (int $no) => new AssessmentItem([
                'item_number' => $no,
                'statement' => "[BUTIR PLACEHOLDER {$no}]",
                'is_reverse' => false,
                'scale_min' => $scale['min'],
                'scale_max' => $scale['max'],
                'scale_labels' => $scale['labels'],
            ]));
        }

        $answersMap = [];
        foreach ($items as $item) {
            $answersMap[$item->item_number] = $type === 'post'
                ? min($item->scale_max, $item->scale_min + 3)
                : min($item->scale_max, $item->scale_min + 2);
        }

        $scoreResult = $scorer->score($items, $answersMap);

        $assessment = Assessment::create([
            'user_id' => $user->id,
            'type' => $type,
            'instrument_version' => (string) config('sehati.instrument_version', 'placeholder-0'),
            'status' => 'submitted',
            'total_score' => $scoreResult->totalScore,
            'average_score' => $scoreResult->averageScore,
            'submitted_at' => now(),
        ]);

        foreach ($answersMap as $itemNumber => $value) {
            AssessmentAnswer::create([
                'assessment_id' => $assessment->id,
                'item_number' => $itemNumber,
                'value' => $value,
            ]);
        }
    }
}
