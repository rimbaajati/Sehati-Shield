<?php

namespace App\Console\Commands;

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\AssessmentItem;
use App\Models\GameProgress;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\JourneyService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SetLocalProgressCommand extends Command
{
    protected $signature = 'sehati:progres
        {username : Username peserta}
        {langkah : Titik perjalanan (baru|pretest|modul:1..5|tts|posttest)}';

    protected $description = 'Mengatur data progres uji seorang peserta ke titik perjalanan tertentu (khusus lingkungan local)';

    public function handle(JourneyService $journeyService): int
    {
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
        } elseif (! in_array($stepArg, ['baru', 'pretest', 'tts', 'posttest'], true)) {
            $this->error('Nilai langkah tidak valid. Gunakan: baru, pretest, modul:1 sampai modul:5, tts, atau posttest.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($user, $stepArg, $targetModule): void {
            $this->clearUserProgress($user);

            if ($stepArg === 'baru') {
                return;
            }

            $this->seedSubmittedAssessment($user, 'pre');

            if ($stepArg === 'pretest') {
                return;
            }

            $modulesToComplete = $targetModule ?? JourneyService::TOTAL_MODULES;
            for ($moduleNumber = 1; $moduleNumber <= $modulesToComplete; $moduleNumber++) {
                ModuleProgress::create([
                    'user_id' => $user->id,
                    'module_number' => $moduleNumber,
                    'last_card' => 3,
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);

                QuizAttempt::create([
                    'user_id' => $user->id,
                    'module_number' => $moduleNumber,
                    'score' => 3,
                    'answers' => [1 => 0, 2 => 0, 3 => 0],
                    'attempted_at' => now(),
                ]);
            }

            if ($targetModule !== null) {
                return;
            }

            GameProgress::create([
                'user_id' => $user->id,
                'game_type' => 'crossword',
                'saved_entries' => ['seeded' => true],
                'is_completed' => true,
                'completed_at' => now(),
            ]);

            if ($stepArg === 'tts') {
                return;
            }

            $this->seedSubmittedAssessment($user, 'post');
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

    private function seedSubmittedAssessment(User $user, string $type): void
    {
        $itemNumbers = AssessmentItem::query()
            ->orderBy('item_number')
            ->pluck('item_number')
            ->all();

        if ($itemNumbers === []) {
            $itemNumbers = [1, 2, 3];
        }

        $value = $type === 'post' ? 4 : 3;
        $totalScore = count($itemNumbers) * $value;
        $averageScore = round($totalScore / count($itemNumbers), 2);

        $assessment = Assessment::create([
            'user_id' => $user->id,
            'type' => $type,
            'status' => 'submitted',
            'total_score' => $totalScore,
            'average_score' => $averageScore,
            'submitted_at' => now(),
        ]);

        foreach ($itemNumbers as $itemNumber) {
            AssessmentAnswer::create([
                'assessment_id' => $assessment->id,
                'item_number' => (int) $itemNumber,
                'value' => $value,
            ]);
        }
    }
}
