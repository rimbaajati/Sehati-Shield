<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResetParticipantPasswordRequest;
use App\Models\Assessment;
use App\Models\AssessmentItem;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\Admin\AuditLogger;
use App\Services\Admin\ExportService;
use App\Services\JourneyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class ParticipantController extends Controller
{
    public function __construct(
        private readonly JourneyService $journeyService,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function index(Request $request): Response
    {
        $search = trim($request->string('q')->toString());
        $classId = $request->integer('class_id') ?: null;
        $sort = $request->string('sort')->toString() === 'progres' ? 'progres' : 'terbaru';

        $participants = User::query()
            ->where('role', User::ROLE_PESERTA)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('username', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when($classId !== null, fn ($q) => $q->where('class_id', $classId))
            ->with(['schoolClass:id,name', 'latestConsent'])
            ->orderBy('created_at', 'desc')
            ->paginate(25)
            ->withQueryString();

        $ids = collect($participants->items())->pluck('id');

        $pretest = Assessment::query()
            ->whereIn('user_id', $ids)
            ->where('type', 'pre')->where('status', 'submitted')
            ->pluck('user_id');

        $posttest = Assessment::query()
            ->whereIn('user_id', $ids)
            ->where('type', 'post')->where('status', 'submitted')
            ->pluck('user_id');

        $moduleCounts = ModuleProgress::query()
            ->whereIn('user_id', $ids)
            ->where('status', 'completed')
            ->selectRaw('user_id, COUNT(*) as jumlah')
            ->groupBy('user_id')
            ->pluck('jumlah', 'user_id');

        $crossword = DB::table('game_progress')
            ->whereIn('user_id', $ids)
            ->where('game_type', 'crossword')
            ->where('is_completed', true)
            ->pluck('user_id');

        $rows = collect($participants->items())->map(function (User $user) use ($pretest, $posttest, $moduleCounts, $crossword) {
            $modulesDone = (int) ($moduleCounts[$user->id] ?? 0);
            $percent = (
                ($pretest->contains($user->id) ? 1 : 0)
                + ($modulesDone / JourneyService::TOTAL_MODULES)
                + ($crossword->contains($user->id) ? 1 : 0)
                + ($posttest->contains($user->id) ? 1 : 0)
            ) / 4 * 100;

            return [
                'id' => $user->id,
                'kode' => ExportService::anonymizedCode((int) $user->id),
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
        })->values()->all();

        if ($sort === 'progres') {
            usort($rows, fn ($a, $b) => $b['progres'] <=> $a['progres']);
        }

        return Inertia::render('Admin/Participants/Index', [
            'participants' => [
                'data' => $rows,
                'links' => $participants->linkCollection()->toArray(),
                'total' => $participants->total(),
                'from' => $participants->firstItem(),
                'to' => $participants->lastItem(),
            ],
            'classes' => SchoolClass::query()->orderBy('name')->get(['id', 'name']),
            'filters' => ['q' => $search, 'class_id' => $classId, 'sort' => $sort],
        ]);
    }

    public function show(User $user): Response
    {
        abort_unless($user->isParticipant(), 404);

        $user->loadMissing(['schoolClass:id,name', 'latestConsent']);

        $journey = $this->journeyService->forUser($user);

        $assessments = Assessment::query()
            ->where('user_id', $user->id)
            ->with('answers')
            ->get()
            ->keyBy('type');

        $items = AssessmentItem::query()
            ->orderBy('item_number')
            ->get();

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

        return Inertia::render('Admin/Participants/Show', [
            'participant' => [
                'id' => $user->id,
                'kode' => ExportService::anonymizedCode((int) $user->id),
                'username' => $user->username,
                'nickname' => $user->name,
                'kelas' => $user->schoolClass?->name,
                'riwayat_vaksinasi_hpv' => $user->hpv_vaccination_history,
                'terdaftar' => $user->created_at?->toDateTimeString(),
                'consent' => $user->latestConsent !== null
                    ? [
                        'text_version' => $user->latestConsent->text_version,
                        'parental_consent_status' => $user->latestConsent->parental_consent_status,
                        'consented_at' => $user->latestConsent->consented_at?->toDateTimeString(),
                    ]
                    : null,
            ],
            'journey' => $journey->toArray(),
            'assessments' => [
                'pre' => $this->assessmentPayload($assessments->get('pre')),
                'post' => $this->assessmentPayload($assessments->get('post')),
            ],
            'questionnaireAnswers' => $this->questionnaireAnswerRows(
                $items,
                $assessments->get('pre'),
                $assessments->get('post'),
            ),
            'quizRows' => $quizRows,
            'crossword' => [
                'selesai' => (bool) $game?->is_completed,
                'hint' => $game !== null ? (int) $game->hints_used : 0,
                'revealed' => (bool) $game?->revealed,
                'waktu' => $game?->completed_at?->toDateTimeString(),
            ],
        ]);
    }

    public function resetPassword(ResetParticipantPasswordRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->isParticipant(), 404);

        $user->forceFill(['password' => Hash::make((string) $request->validated('password'))])->save();

        // Kata sandi baru tidak pernah dicatat di jejak audit.
        $this->auditLogger->record('participant.password_reset', $user, [
            'kode' => ExportService::anonymizedCode((int) $user->id),
        ]);

        return back()->with('status', "Kata sandi {$user->username} berhasil direset.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isParticipant(), 404);

        $username = $user->username;
        $code = ExportService::anonymizedCode((int) $user->id);

        DB::transaction(function () use ($user): void {
            $user->delete();
        });

        $this->auditLogger->record('participant.delete', null, [
            'kode' => $code,
            'username' => $username,
            'alasan' => $request->string('reason')->toString() ?: null,
        ]);

        return redirect()->route('admin.participants.index')
            ->with('status', "Akun {$username} dan seluruh datanya sudah dihapus permanen.");
    }

    /**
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
            'versi_instrumen' => $assessment->instrument_version,
        ];
    }

    /**
     * @param  Collection<int, AssessmentItem>  $items
     * @return list<array{
     *     item_number: int,
     *     statement: string,
     *     is_reverse: bool,
     *     pre_value: int|null,
     *     pre_label: string|null,
     *     pre_score: int|null,
     *     post_value: int|null,
     *     post_label: string|null,
     *     post_score: int|null
     * }>
     */
    private function questionnaireAnswerRows(Collection $items, ?Assessment $pre, ?Assessment $post): array
    {
        $preAnswers = $pre?->answers->keyBy('item_number') ?? collect();
        $postAnswers = $post?->answers->keyBy('item_number') ?? collect();
        $defaultScale = AssessmentItem::defaultScale();

        $rows = [];
        $seenNumbers = [];

        foreach ($items as $item) {
            $number = (int) $item->item_number;
            $seenNumbers[$number] = true;
            $preRaw = $preAnswers->get($number)?->value;
            $postRaw = $postAnswers->get($number)?->value;

            $rows[] = [
                'item_number' => $number,
                'statement' => $item->statement,
                'is_reverse' => (bool) $item->is_reverse,
                'pre_value' => $preRaw !== null ? (int) $preRaw : null,
                'pre_label' => $this->scaleLabel($preRaw, $item->scale_min, $item->scale_labels),
                'pre_score' => $this->scoredValue($preRaw, $item->scale_min, $item->scale_max, (bool) $item->is_reverse),
                'post_value' => $postRaw !== null ? (int) $postRaw : null,
                'post_label' => $this->scaleLabel($postRaw, $item->scale_min, $item->scale_labels),
                'post_score' => $this->scoredValue($postRaw, $item->scale_min, $item->scale_max, (bool) $item->is_reverse),
            ];
        }

        $extraNumbers = $preAnswers->keys()
            ->merge($postAnswers->keys())
            ->map(fn ($no) => (int) $no)
            ->unique()
            ->sort();

        foreach ($extraNumbers as $number) {
            if (isset($seenNumbers[$number])) {
                continue;
            }

            $preRaw = $preAnswers->get($number)?->value;
            $postRaw = $postAnswers->get($number)?->value;

            $rows[] = [
                'item_number' => $number,
                'statement' => "Butir #{$number} (tidak ada di daftar instrumen aktif)",
                'is_reverse' => false,
                'pre_value' => $preRaw !== null ? (int) $preRaw : null,
                'pre_label' => $this->scaleLabel($preRaw, $defaultScale['min'], $defaultScale['labels']),
                'pre_score' => $preRaw !== null ? (int) $preRaw : null,
                'post_value' => $postRaw !== null ? (int) $postRaw : null,
                'post_label' => $this->scaleLabel($postRaw, $defaultScale['min'], $defaultScale['labels']),
                'post_score' => $postRaw !== null ? (int) $postRaw : null,
            ];
        }

        return $rows;
    }

    /**
     * @param  list<string>  $labels
     */
    private function scaleLabel(?int $value, int $min, array $labels): ?string
    {
        if ($value === null) {
            return null;
        }

        return $labels[$value - $min] ?? null;
    }

    private function scoredValue(?int $value, int $min, int $max, bool $isReverse): ?int
    {
        if ($value === null) {
            return null;
        }

        return $isReverse ? ($min + $max) - $value : $value;
    }
}
