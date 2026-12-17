<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Module;
use App\Models\Setting;
use App\Models\User;
use App\Services\Journey\JourneyStatus;
use App\Services\Journey\JourneyStep;
use App\Services\Journey\ModuleJourneyItem;
use App\Services\Journey\StepAccessDecision;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class JourneyService
{
    public const STATUS_SELESAI = 'selesai';

    public const STATUS_BERJALAN = 'berjalan';

    public const STATUS_TERKUNCI = 'terkunci';

    public const TOTAL_MODULES = 5;

    public function __construct(
        private readonly ModuleService $moduleService,
    ) {}

    /**
     * Menurunkan status lengkap perjalanan belajar seorang peserta langsung dari data di basis data.
     *
     * Rumus persentase progres (0-100):
     * ((pretest_terkirim ? 1 : 0) + (modul_selesai / 5) + (crossword_selesai ? 1 : 0) + (posttest_terkirim ? 1 : 0)) / 4 * 100,
     * lalu dibulatkan ke bilangan bulat terdekat.
     */
    public function forUser(User $user): JourneyStatus
    {
        $this->loadUserJourneyRelations($user, [
            'consents',
            'assessments',
            'moduleProgress',
            'quizAttempts',
            'gameProgress',
        ]);

        $hasConsent = $user->consents->whereNotNull('consented_at')->isNotEmpty();

        $pretestRecord = $user->assessments->firstWhere('type', 'pre');
        $pretestSubmitted = $pretestRecord?->status === 'submitted';

        $posttestSubmitted = $user->assessments
            ->firstWhere('type', 'post')?->status === 'submitted';

        $crosswordCompleted = (bool) $user->gameProgress
            ->firstWhere('game_type', 'crossword')?->is_completed;

        // Kuis modul kini berupa TTS: jumlah soal = jumlah kata, dihitung lewat withCount
        // agar tidak menambah query terpisah.
        $moduleRecords = Module::query()
            ->with(['cards', 'quizQuestions:id,module_id'])
            ->withCount('crosswordWords')
            ->orderBy('module_number')
            ->get()
            ->keyBy('module_number');

        // Pembelajaran dapat dilonggarkan lewat pengaturan (PRD bagian 6).
        $sequential = Setting::bool(Setting::KEY_MODULES_SEQUENTIAL, true);

        $progressByModule = $user->moduleProgress->keyBy('module_number');
        $attemptsByModule = $user->quizAttempts->groupBy('module_number');

        $modules = [];
        $completedModulesCount = 0;

        for ($number = 1; $number <= self::TOTAL_MODULES; $number++) {
            $moduleRecord = $moduleRecords->get($number);
            $progress = $progressByModule->get($number);
            $isCompleted = $progress?->status === 'completed';

            if ($isCompleted) {
                $completedModulesCount++;
            }

            $previousCompleted = ! $sequential
                || $number === 1
                || ($progressByModule->get($number - 1)?->status === 'completed');

            if (! $pretestSubmitted) {
                $moduleStatus = self::STATUS_TERKUNCI;
                $lockedReason = 'Selesaikan pretest dulu untuk membuka modul belajar.';
            } elseif ($isCompleted) {
                $moduleStatus = self::STATUS_SELESAI;
                $lockedReason = null;
            } elseif ($previousCompleted) {
                $moduleStatus = self::STATUS_BERJALAN;
                $lockedReason = null;
            } else {
                $moduleStatus = self::STATUS_TERKUNCI;
                $previousNumber = $number - 1;
                $lockedReason = "Selesaikan Modul {$previousNumber} dulu untuk membuka modul ini.";
            }

            $moduleAttempts = $attemptsByModule->get($number);
            $bestScore = $moduleAttempts !== null && $moduleAttempts->isNotEmpty()
                ? (int) $moduleAttempts->max('score')
                : null;
            $firstScore = $moduleAttempts !== null && $moduleAttempts->isNotEmpty()
                ? (int) $moduleAttempts->sortBy(fn ($a) => [$a->attempted_at->timestamp, $a->id])->first()->score
                : null;

            $cards = $moduleRecord->cards ?? collect();
            $cardsCount = $cards->count();
            $questionCount = (int) ($moduleRecord->crossword_words_count ?? 0);
            $readingMinutes = $moduleRecord !== null
                ? $this->moduleService->estimateReadingMinutes($cards)
                : 1;
            $position = $cardsCount > 0
                ? max(1, min($cardsCount, (int) ($progress->last_card ?? 1)))
                : 1;

            $modules[] = new ModuleJourneyItem(
                number: $number,
                title: (string) ($moduleRecord->title ?? "Modul {$number}"),
                status: $moduleStatus,
                bestQuizScore: $bestScore,
                lockedReason: $lockedReason,
                href: "/belajar/{$number}",
                durasiBacaMenit: $readingMinutes,
                posisi: $position,
                jumlahKartu: $cardsCount,
                jumlahSoal: $questionCount,
                skorTerbaik: $bestScore,
                skorPercobaanPertama: $firstScore,
            );
        }

        $allModulesCompleted = $completedModulesCount === self::TOTAL_MODULES;

        $pretestStep = new JourneyStep(
            key: 'pretest',
            label: 'Pretest Self-Efficacy',
            status: ! $hasConsent
                ? self::STATUS_TERKUNCI
                : ($pretestSubmitted ? self::STATUS_SELESAI : self::STATUS_BERJALAN),
            lockedReason: $hasConsent
                ? null
                : 'Setujui penggunaan data dulu sebelum memulai pretest.',
            href: '/pretest',
            progressText: $pretestSubmitted
                ? 'Selesai dikerjakan'
                : ($hasConsent ? 'Siap dikerjakan' : 'Menunggu persetujuan'),
        );

        $modulStep = new JourneyStep(
            key: 'modul',
            label: 'Belajar 5 Modul',
            status: ! $pretestSubmitted
                ? self::STATUS_TERKUNCI
                : ($allModulesCompleted ? self::STATUS_SELESAI : self::STATUS_BERJALAN),
            lockedReason: $pretestSubmitted
                ? null
                : 'Selesaikan pretest dulu untuk membuka 5 modul belajar.',
            href: '/belajar',
            progressText: "{$completedModulesCount} dari ".self::TOTAL_MODULES.' modul',
        );

        $posttestScheduleLock = $this->resolvePosttestScheduleLock($pretestRecord, $allModulesCompleted, $posttestSubmitted);

        $posttestLocked = ! $allModulesCompleted || $posttestScheduleLock !== null;

        $posttestStep = new JourneyStep(
            key: 'posttest',
            label: 'Posttest Self-Efficacy',
            status: $posttestSubmitted
                ? self::STATUS_SELESAI
                : ($posttestLocked ? self::STATUS_TERKUNCI : self::STATUS_BERJALAN),
            lockedReason: $posttestSubmitted
                ? null
                : (! $allModulesCompleted
                    ? 'Selesaikan kelima modul (termasuk kuis TTS tiap modul) dulu untuk membuka posttest.'
                    : ($posttestScheduleLock['reason'] ?? null)),
            href: '/posttest',
            progressText: $posttestSubmitted
                ? 'Selesai dikerjakan'
                : (! $allModulesCompleted
                    ? 'Menunggu 5 modul'
                    : ($posttestScheduleLock['progressText'] ?? 'Siap dikerjakan')),
        );

        // Langkah perjalanan kini: pretest, 5 modul (kuis TTS termasuk di dalamnya), posttest.
        $rawProgress = (
            ($pretestSubmitted ? 1 : 0)
            + ($completedModulesCount / self::TOTAL_MODULES)
            + ($posttestSubmitted ? 1 : 0)
        ) / 3 * 100;

        $progressPercent = (int) round($rawProgress);

        return new JourneyStatus(
            steps: [$pretestStep, $modulStep, $posttestStep],
            modules: $modules,
            progressPercent: $progressPercent,
            pretestTerkirim: $pretestSubmitted,
            posttestTerkirim: $posttestSubmitted,
            semuaModulSelesai: $allModulesCompleted,
            crosswordSelesai: $crosswordCompleted,
        );
    }

    /**
     * Ringkasan status perjalanan tanpa query tabel konten modules (hemat query untuk shared props).
     *
     * @return array{
     *     progressPercent: int,
     *     pretestTerkirim: bool,
     *     posttestTerkirim: bool,
     *     semuaModulSelesai: bool,
     *     crosswordSelesai: bool
     * }
     */
    public function summaryForUser(User $user): array
    {
        $this->loadUserJourneyRelations($user, [
            'assessments',
            'moduleProgress',
            'gameProgress',
        ]);

        $pretestRecord = $user->assessments->firstWhere('type', 'pre');
        $pretestSubmitted = $pretestRecord?->status === 'submitted';

        $posttestSubmitted = $user->assessments
            ->firstWhere('type', 'post')?->status === 'submitted';

        $crosswordCompleted = (bool) $user->gameProgress
            ->firstWhere('game_type', 'crossword')?->is_completed;

        $completedModulesCount = $user->moduleProgress
            ->where('status', 'completed')
            ->count();

        $rawProgress = (
            ($pretestSubmitted ? 1 : 0)
            + ($completedModulesCount / self::TOTAL_MODULES)
            + ($posttestSubmitted ? 1 : 0)
        ) / 3 * 100;

        return [
            'progressPercent' => (int) round($rawProgress),
            'pretestTerkirim' => $pretestSubmitted,
            'posttestTerkirim' => $posttestSubmitted,
            'semuaModulSelesai' => $completedModulesCount === self::TOTAL_MODULES,
            'crosswordSelesai' => $crosswordCompleted,
        ];
    }

    /**
     * Memeriksa izin akses langkah perjalanan (sumber kebenaran tunggal untuk middleware).
     */
    public function authorizeStep(User $user, string $step, ?int $moduleNumber = null): StepAccessDecision
    {
        if (! $user->isParticipant()) {
            return new StepAccessDecision(
                allowed: false,
                redirectRoute: 'beranda',
                reason: 'Halaman belajar ini hanya untuk peserta.',
                statusCode: 403,
            );
        }

        $journey = $this->forUser($user);

        return match ($step) {
            'pretest' => $this->authorizePretest($journey),
            'modul' => $this->authorizeModule($journey, $moduleNumber),
            'tts' => $this->authorizeCrossword($journey),
            'posttest' => $this->authorizePosttest($journey),
            default => new StepAccessDecision(
                allowed: false,
                redirectRoute: 'beranda',
                reason: 'Langkah belajar tidak dikenali.',
                statusCode: 403,
            ),
        };
    }

    private function authorizePretest(JourneyStatus $journey): StepAccessDecision
    {
        $step = $journey->step('pretest');

        if ($step === null || $step->status === self::STATUS_TERKUNCI) {
            return new StepAccessDecision(
                allowed: false,
                redirectRoute: 'consent.show',
                reason: $step->lockedReason ?? 'Setujui penggunaan data dulu sebelum memulai pretest.',
                statusCode: 403,
            );
        }

        if ($journey->pretestTerkirim) {
            return new StepAccessDecision(
                allowed: false,
                redirectRoute: 'hasil.show',
                reason: 'Pretest sudah dikirim dan tidak dapat dikerjakan ulang.',
                statusCode: 403,
            );
        }

        return new StepAccessDecision(allowed: true);
    }

    private function authorizeModule(JourneyStatus $journey, ?int $moduleNumber): StepAccessDecision
    {
        if ($moduleNumber === null) {
            $step = $journey->step('modul');

            if ($step === null || $step->status === self::STATUS_TERKUNCI) {
                return new StepAccessDecision(
                    allowed: false,
                    redirectRoute: 'beranda',
                    reason: $step->lockedReason ?? 'Selesaikan pretest dulu untuk membuka modul.',
                    statusCode: 403,
                );
            }

            return new StepAccessDecision(allowed: true);
        }

        if ($moduleNumber < 1 || $moduleNumber > self::TOTAL_MODULES) {
            return new StepAccessDecision(
                allowed: false,
                redirectRoute: null,
                reason: 'Modul tidak ditemukan.',
                statusCode: 404,
            );
        }

        $module = $journey->module($moduleNumber);

        if ($module === null || $module->status === self::STATUS_TERKUNCI) {
            return new StepAccessDecision(
                allowed: false,
                redirectRoute: 'beranda',
                reason: $module->lockedReason ?? 'Modul ini masih terkunci.',
                statusCode: 403,
            );
        }

        return new StepAccessDecision(allowed: true);
    }

    private function authorizeCrossword(JourneyStatus $journey): StepAccessDecision
    {
        $step = $journey->step('crossword');

        if ($step === null || $step->status === self::STATUS_TERKUNCI) {
            return new StepAccessDecision(
                allowed: false,
                redirectRoute: 'beranda',
                reason: $step->lockedReason ?? 'Selesaikan kelima modul belajar dulu untuk membuka TTS.',
                statusCode: 403,
            );
        }

        return new StepAccessDecision(allowed: true);
    }

    private function authorizePosttest(JourneyStatus $journey): StepAccessDecision
    {
        $step = $journey->step('posttest');

        if ($step === null || $step->status === self::STATUS_TERKUNCI) {
            return new StepAccessDecision(
                allowed: false,
                redirectRoute: 'beranda',
                reason: $step->lockedReason ?? 'Selesaikan kelima modul dulu untuk membuka posttest.',
                statusCode: 403,
            );
        }

        if ($journey->posttestTerkirim) {
            return new StepAccessDecision(
                allowed: false,
                redirectRoute: 'hasil.show',
                reason: 'Posttest sudah dikirim dan tidak dapat dikerjakan ulang.',
                statusCode: 403,
            );
        }

        return new StepAccessDecision(allowed: true);
    }

    /**
     * Muat ulang relasi saat berganti objek Request agar data tetap segar di tiap permintaan HTTP,
     * namun hindari query ganda dalam satu permintaan yang sama.
     *
     * @param  list<string>  $relations
     */
    private function loadUserJourneyRelations(User $user, array $relations): void
    {
        $currentRequest = app()->bound('request') ? app('request') : null;

        if ($currentRequest instanceof Request) {
            /** @var array<int, list<string>> $loadedRelations */
            $loadedRelations = $currentRequest->attributes->get('_sehati_journey_relations', []);
            $userLoaded = $loadedRelations[$user->id] ?? [];

            if (
                $currentRequest->attributes->get('_sehati_consents_loaded_'.$user->id) === true
                && $user->relationLoaded('consents')
                && ! in_array('consents', $userLoaded, true)
            ) {
                $userLoaded[] = 'consents';
            }

            $missing = array_values(array_diff($relations, $userLoaded));

            if ($missing !== []) {
                $user->load($missing);
                $loadedRelations[$user->id] = array_values(array_unique([...$userLoaded, ...$missing]));
                $currentRequest->attributes->set('_sehati_journey_relations', $loadedRelations);
            }

            return;
        }

        $user->loadMissing($relations);
    }

    /**
     * Menghitung apakah jadwal admin masih menahan pembukaan Posttest (misal hari ke-7 atau tanggal tertentu).
     *
     * @return array{reason: string, progressText: string}|null
     */
    private function resolvePosttestScheduleLock(
        ?Assessment $pretestRecord,
        bool $allModulesCompleted,
        bool $posttestSubmitted,
    ): ?array {
        if (! $allModulesCompleted || $posttestSubmitted) {
            return null;
        }

        $now = now();
        $unlockAt = null;
        $hasTimeComponent = false;

        $openAtRaw = trim(Setting::str(Setting::KEY_POSTTEST_OPEN_AT, ''));
        if ($openAtRaw !== '') {
            try {
                $parsedOpenAt = Carbon::parse($openAtRaw);
                if ($now->lt($parsedOpenAt)) {
                    $unlockAt = $parsedOpenAt;
                    $hasTimeComponent = true;
                }
            } catch (\Throwable) {
                // Abaikan nilai tanggal tidak valid dari konfigurasi lama.
            }
        }

        $minDays = max(0, Setting::int(Setting::KEY_POSTTEST_MIN_DAYS, 0));
        if ($minDays > 0 && $pretestRecord?->submitted_at !== null) {
            $dayUnlock = $pretestRecord->submitted_at->copy()->addDays($minDays)->startOfDay();
            if ($now->lt($dayUnlock) && ($unlockAt === null || $dayUnlock->gt($unlockAt))) {
                $unlockAt = $dayUnlock;
                $hasTimeComponent = false;
            }
        }

        if ($unlockAt === null) {
            return null;
        }

        $formatted = $hasTimeComponent
            ? $unlockAt->format('d/m/Y H:i')
            : $unlockAt->format('d/m/Y');

        return [
            'reason' => "Posttest dijadwalkan terbuka pada {$formatted} sesuai pengaturan admin.",
            'progressText' => "Dibuka {$unlockAt->format('d/m/Y')}",
        ];
    }
}
