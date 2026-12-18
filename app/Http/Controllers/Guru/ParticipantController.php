<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\Admin\AuditLogger;
use App\Services\Admin\ExportService;
use App\Services\Guru\GuruScope;
use App\Services\JourneyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Data peserta untuk guru, selalu dibatasi ke kelas yang ia ajar (PRD D-03).
 * Guru menerima agregat dan skor, tidak pernah jawaban butir per butir.
 */
class ParticipantController extends Controller
{
    public function __construct(
        private readonly GuruScope $scope,
        private readonly JourneyService $journeyService,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function index(Request $request): Response
    {
        $teacher = $request->user();
        $classIds = $this->scope->classIds($teacher);

        $search = trim($request->string('q')->toString());
        $classId = $request->integer('class_id') ?: null;

        // Filter kelas dari URL tidak boleh keluar dari kelas milik guru.
        if ($classId !== null && ! in_array($classId, $classIds, true)) {
            abort(403, 'Kelas ini bukan kelas yang Anda ajar.');
        }

        $participants = User::query()
            ->where('role', User::ROLE_PESERTA)
            ->whereIn('class_id', $classIds)
            ->when($classId !== null, fn ($q) => $q->where('class_id', $classId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('username', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->with(['schoolClass:id,name', 'latestConsent:id,user_id,consented_at'])
            ->orderBy('username')
            ->paginate(25)
            ->withQueryString();

        $ids = collect($participants->items())->pluck('id');

        $pretest = Assessment::query()
            ->whereIn('user_id', $ids)->where('type', 'pre')->where('status', 'submitted')
            ->pluck('user_id');

        $posttest = Assessment::query()
            ->whereIn('user_id', $ids)->where('type', 'post')->where('status', 'submitted')
            ->pluck('user_id');

        $moduleCounts = ModuleProgress::query()
            ->whereIn('user_id', $ids)->where('status', 'completed')
            ->selectRaw('user_id, COUNT(*) as jumlah')
            ->groupBy('user_id')
            ->pluck('jumlah', 'user_id');

        $crossword = DB::table('game_progress')
            ->whereIn('user_id', $ids)->where('game_type', 'crossword')->where('is_completed', true)
            ->pluck('user_id');

        $rows = collect($participants->items())
            ->map(function (User $user) use ($pretest, $posttest, $moduleCounts, $crossword): array {
                $modulesDone = (int) ($moduleCounts[$user->id] ?? 0);

                $percent = (
                    ($pretest->contains($user->id) ? 1 : 0)
                    + ($modulesDone / JourneyService::TOTAL_MODULES)
                    + ($crossword->contains($user->id) ? 1 : 0)
                    + ($posttest->contains($user->id) ? 1 : 0)
                ) / 4 * 100;

                return [
                    'id' => $user->id,
                    'username' => $user->username,
                    'nickname' => $user->name,
                    'kelas' => $user->schoolClass?->name,
                    'terdaftar' => $user->created_at?->toDateString(),
                    'consent' => $user->latestConsent !== null,
                    'progres' => (int) round($percent),
                    'pretest' => $pretest->contains($user->id),
                    'modul_selesai' => $modulesDone,
                    'tts' => $crossword->contains($user->id),
                    'posttest' => $posttest->contains($user->id),
                ];
            })
            ->values()
            ->all();

        return Inertia::render('Guru/Participants/Index', [
            'participants' => [
                'data' => $rows,
                'links' => $participants->linkCollection()->toArray(),
                'total' => $participants->total(),
                'from' => $participants->firstItem(),
                'to' => $participants->lastItem(),
            ],
            'classes' => SchoolClass::query()
                ->whereIn('id', $classIds)
                ->orderBy('name')
                ->get(['id', 'name'])
                ->all(),
            'filters' => ['q' => $search, 'class_id' => $classId],
        ]);
    }

    public function show(Request $request, User $user): Response
    {
        abort_unless($this->scope->ownsParticipant($request->user(), $user), 403, 'Peserta ini bukan anggota kelas Anda.');

        $user->loadMissing(['schoolClass:id,name', 'latestConsent']);

        $journey = $this->journeyService->forUser($user);

        $assessments = Assessment::query()
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('type');

        $attempts = QuizAttempt::query()
            ->where('user_id', $user->id)
            ->orderBy('attempted_at')
            ->orderBy('id')
            ->get()
            ->groupBy('module_number');

        $quizRows = [];

        foreach ($attempts as $moduleNumber => $moduleAttempts) {
            $first = $moduleAttempts->first();

            $quizRows[] = [
                'modul' => (int) $moduleNumber,
                'percobaan' => $moduleAttempts->count(),
                'skor_pertama' => (int) $first->score,
                'total_soal' => (int) $first->total_questions,
                'skor_terbaik' => (int) $moduleAttempts->max('score'),
            ];
        }

        $game = $user->gameProgress()->where('game_type', 'crossword')->first();

        return Inertia::render('Guru/Participants/Show', [
            'participant' => [
                'id' => $user->id,
                'username' => $user->username,
                'nickname' => $user->name,
                'kelas' => $user->schoolClass?->name,
                'terdaftar' => $user->created_at?->toDateTimeString(),
                'consent' => $user->latestConsent?->consented_at?->toDateTimeString(),
            ],
            'journey' => $journey->toArray(),
            'assessments' => [
                'pre' => $this->assessmentPayload($assessments->get('pre')),
                'post' => $this->assessmentPayload($assessments->get('post')),
            ],
            'quizRows' => $quizRows,
            'crossword' => [
                'selesai' => (bool) $game?->is_completed,
                'hint' => $game !== null ? (int) $game->hints_used : 0,
                'revealed' => (bool) $game?->revealed,
                'waktu' => $game?->completed_at?->toDateTimeString(),
            ],
        ]);
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        abort_unless($this->scope->ownsParticipant($request->user(), $user), 403, 'Peserta ini bukan anggota kelas Anda.');

        /** @var array{password: string} $validated */
        $validated = $request->validate(
            [
                'password' => ['required', 'string', Password::min(8), 'confirmed'],
            ],
            [
                'password.required' => 'Kata sandi baru wajib diisi.',
                'password.min' => 'Kata sandi baru minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            ],
        );

        $user->forceFill(['password' => Hash::make($validated['password'])])->save();

        // Kata sandi baru tidak pernah dicatat di jejak audit.
        $this->auditLogger->record('participant.password_reset', $user, [
            'cakupan' => 'guru',
            'kode' => ExportService::anonymizedCode((int) $user->id),
        ]);

        return back()->with('status', "Kata sandi {$user->username} berhasil direset.");
    }

    /**
     * Skor agregat; guru tidak menerima jawaban butir per butir.
     *
     * @return array<string, mixed>|null
     */
    private function assessmentPayload(?Assessment $assessment): ?array
    {
        if ($assessment === null) {
            return null;
        }

        return [
            'status' => $assessment->status,
            'total' => $assessment->total_score,
            'rata' => $assessment->average_score !== null ? (float) $assessment->average_score : null,
            'waktu' => $assessment->submitted_at?->toDateTimeString(),
        ];
    }
}
