<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestCrosswordHintRequest;
use App\Http\Requests\SaveCrosswordEntriesRequest;
use App\Models\GameProgress;
use App\Models\User;
use App\Services\CrosswordService;
use App\Services\JourneyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GameController extends Controller
{
    public const TYPE_MYTH_FACT = 'myth_fact';

    public const TYPE_MEMORY_MATCH = 'memory_match';

    public const TYPE_HEALTHY_SHIELD = 'healthy_shield';

    /**
     * @var list<string>
     */
    private const MINI_GAME_TYPES = [
        self::TYPE_MYTH_FACT,
        self::TYPE_MEMORY_MATCH,
        self::TYPE_HEALTHY_SHIELD,
    ];

    public function __construct(
        private readonly JourneyService $journeyService,
        private readonly CrosswordService $crosswordService,
    ) {}

    /**
     * Halaman hub utama menu Game berisi TTS dan beberapa mini-game edukasi.
     */
    public function index(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user instanceof User || ! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        $journey = $this->journeyService->forUser($user)->toArray();
        $modules = $journey['modules'];
        $completedTts = count(array_filter(
            $modules,
            static fn (array $module): bool => $module['status'] === JourneyService::STATUS_SELESAI,
        ));

        $miniProgress = GameProgress::query()
            ->where('user_id', $user->id)
            ->whereIn('game_type', self::MINI_GAME_TYPES)
            ->where('module_number', 0)
            ->get()
            ->keyBy('game_type');

        $fullProgress = $this->crosswordService->findProgress($user, 0);
        $fullChecked = $fullProgress !== null
            ? $this->crosswordService->checkEntries($user, 0)
            : null;

        return Inertia::render('Game/Index', [
            'ttsSummary' => [
                'completedModules' => $completedTts,
                'totalModules' => count($modules),
                'lockedBeforePretest' => ! $journey['pretestTerkirim'],
            ],
            'crosswordFullSummary' => [
                'completed' => $fullProgress !== null && $fullProgress->is_completed,
                'correctWords' => $fullChecked['correctWords'] ?? 0,
                'totalWords' => $fullChecked['totalWords'] ?? 20,
            ],
            'stats' => [
                self::TYPE_MYTH_FACT => $this->formatStats($miniProgress->get(self::TYPE_MYTH_FACT)),
                self::TYPE_MEMORY_MATCH => $this->formatStats($miniProgress->get(self::TYPE_MEMORY_MATCH)),
                self::TYPE_HEALTHY_SHIELD => $this->formatStats($miniProgress->get(self::TYPE_HEALTHY_SHIELD)),
            ],
        ]);
    }

    /**
     * Papan Crossword Puzzle lengkap 20 kata resmi (1 poin per kata, saran waktu 10 menit).
     */
    public function crossword(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user instanceof User || ! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        $board = $this->crosswordService->getBoardData($user, 0);

        return Inertia::render('Tts/Show', [
            'moduleNumber' => 0,
            'isFullPuzzle' => true,
            'passingPercent' => 100,
            'durationSeconds' => $board['durationSeconds'],
            'board' => $board,
        ]);
    }

    public function crosswordFill(SaveCrosswordEntriesRequest $request): JsonResponse|RedirectResponse
    {
        /** @var array<string, string|null> $entries */
        $entries = $request->validated('entries');
        $result = $this->crosswordService->saveEntries($request->user(), 0, $entries);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    public function crosswordCheck(Request $request): JsonResponse|RedirectResponse
    {
        if (! $request->user()?->isParticipant()) {
            abort(403);
        }

        $result = $this->crosswordService->checkEntries(
            $request->user(),
            0,
            $request->boolean('timeout'),
        );
        $result['quiz'] = null;

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    public function crosswordHint(RequestCrosswordHintRequest $request): JsonResponse|RedirectResponse
    {
        $cellKey = (string) $request->validated('cell');
        $result = $this->crosswordService->useHint($request->user(), 0, $cellKey);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    public function crosswordReveal(Request $request): JsonResponse|RedirectResponse
    {
        if (! $request->user()?->isParticipant()) {
            abort(403);
        }

        $result = $this->crosswordService->revealAnswers($request->user(), 0);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    public function crosswordReset(Request $request): JsonResponse|RedirectResponse
    {
        if (! $request->user()?->isParticipant()) {
            abort(403);
        }

        $result = $this->crosswordService->resetBoard($request->user(), 0);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    /**
     * Mini-game Mitos vs Fakta seputar HPV dan pencegahan kanker serviks.
     */
    public function mythFact(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user instanceof User || ! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        return Inertia::render('Game/MythFact', [
            'items' => $this->mythFactItems(),
            'stats' => $this->formatStats($this->findMiniProgress($user, self::TYPE_MYTH_FACT)),
        ]);
    }

    /**
     * Mini-game Cocokkan Kartu (Memory Match) istilah dan maknanya.
     */
    public function memoryMatch(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user instanceof User || ! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        return Inertia::render('Game/MemoryMatch', [
            'pairs' => $this->memoryMatchPairs(),
            'stats' => $this->formatStats($this->findMiniProgress($user, self::TYPE_MEMORY_MATCH)),
        ]);
    }

    /**
     * Mini-game Perisai Sehat (pilihan kebiasaan sehat vs faktor risiko).
     */
    public function healthyShield(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user instanceof User || ! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        return Inertia::render('Game/HealthyShield', [
            'items' => $this->healthyShieldItems(),
            'stats' => $this->formatStats($this->findMiniProgress($user, self::TYPE_HEALTHY_SHIELD)),
        ]);
    }

    /**
     * Simpan capaian terbaik peserta untuk mini-game edukasi.
     */
    public function complete(Request $request, string $gameType): JsonResponse
    {
        $user = $request->user();

        if (! $user instanceof User || ! $user->isParticipant()) {
            abort(403);
        }

        if (! in_array($gameType, self::MINI_GAME_TYPES, true)) {
            abort(404);
        }

        $validated = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'total' => ['required', 'integer', 'min:1', 'max:100'],
            'moves' => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        $score = (int) $validated['score'];
        $total = (int) $validated['total'];
        $moves = isset($validated['moves']) ? (int) $validated['moves'] : null;

        $progress = $this->findMiniProgress($user, $gameType);
        $existing = is_array($progress?->saved_entries) ? $progress->saved_entries : [];

        $previousBestScore = isset($existing['best_score']) ? (int) $existing['best_score'] : 0;
        $previousBestMoves = isset($existing['best_moves']) ? (int) $existing['best_moves'] : null;
        $plays = (isset($existing['plays']) ? (int) $existing['plays'] : 0) + 1;

        $bestScore = max($previousBestScore, min($score, $total));
        $bestMoves = $moves === null
            ? $previousBestMoves
            : ($previousBestMoves === null ? $moves : min($previousBestMoves, $moves));

        $updated = GameProgress::updateOrCreate(
            [
                'user_id' => $user->id,
                'game_type' => $gameType,
                'module_number' => 0,
            ],
            [
                'saved_entries' => [
                    'best_score' => $bestScore,
                    'total' => $total,
                    'best_moves' => $bestMoves,
                    'plays' => $plays,
                ],
                'is_completed' => true,
                'completed_at' => $progress !== null && $progress->completed_at !== null
                    ? $progress->completed_at
                    : now(),
            ],
        );

        return response()->json($this->formatStats($updated));
    }

    private function findMiniProgress(User $user, string $gameType): ?GameProgress
    {
        return GameProgress::query()
            ->where('user_id', $user->id)
            ->where('game_type', $gameType)
            ->where('module_number', 0)
            ->first();
    }

    /**
     * @return array{completed: bool, bestScore: int|null, total: int|null, bestMoves: int|null, plays: int}
     */
    private function formatStats(?GameProgress $progress): array
    {
        $entries = is_array($progress?->saved_entries) ? $progress->saved_entries : [];

        return [
            'completed' => (bool) $progress?->is_completed,
            'bestScore' => isset($entries['best_score']) ? (int) $entries['best_score'] : null,
            'total' => isset($entries['total']) ? (int) $entries['total'] : null,
            'bestMoves' => isset($entries['best_moves']) ? (int) $entries['best_moves'] : null,
            'plays' => isset($entries['plays']) ? (int) $entries['plays'] : 0,
        ];
    }

    /**
     * @return list<array{id: int, statement: string, isFact: bool, explanation: string, category: string}>
     */
    private function mythFactItems(): array
    {
        return [
            [
                'id' => 1,
                'statement' => 'Kanker serviks hanya bisa dicegah setelah dewasa dan menikah.',
                'isFact' => false,
                'explanation' => 'Mitos! Pencegahan melalui edukasi, pola hidup sehat, dan vaksinasi HPV justru sangat efektif dimulai sejak usia remaja.',
                'category' => 'Vaksinasi HPV',
            ],
            [
                'id' => 2,
                'statement' => 'Sebagian besar kasus kanker serviks berkaitan dengan infeksi virus HPV (Human Papillomavirus).',
                'isFact' => true,
                'explanation' => 'Fakta! Infeksi HPV tipe risiko tinggi yang menetap dalam jangka panjang merupakan penyebab utama kanker serviks.',
                'category' => 'Mengenal HPV',
            ],
            [
                'id' => 3,
                'statement' => 'Infeksi HPV selalu langsung menimbulkan gejala nyeri atau keluhan yang mudah dirasakan.',
                'isFact' => false,
                'explanation' => 'Mitos! Infeksi HPV sering kali tidak bergejala pada tahap awal, sehingga pencegahan dan skrining dini sangat penting.',
                'category' => 'Skrining Dini',
            ],
            [
                'id' => 4,
                'statement' => 'Menjaga daya tahan tubuh dengan gizi seimbang dan tidak merokok membantu menurunkan risiko kanker serviks.',
                'isFact' => true,
                'explanation' => 'Fakta! Sistem imun yang baik membantu tubuh melawan infeksi virus, sedangkan paparan asap rokok meningkatkan risiko.',
                'category' => 'Gaya Hidup Sehat',
            ],
            [
                'id' => 5,
                'statement' => 'Vaksinasi HPV bermanfaat untuk melindungi tubuh dari tipe HPV penyebab utama kanker serviks.',
                'isFact' => true,
                'explanation' => 'Fakta! Vaksin HPV bekerja melatih sistem imun membentuk perlindungan sebelum terpapar virus.',
                'category' => 'Vaksinasi HPV',
            ],
            [
                'id' => 6,
                'statement' => 'Kanker serviks adalah penyakit keturunan yang pasti diturunkan dari orang tua ke anak.',
                'isFact' => false,
                'explanation' => 'Mitos! Kanker serviks terutama dipicu oleh infeksi HPV dan faktor risiko lain, bukan semata-mata penyakit keturunan.',
                'category' => 'Faktor Risiko',
            ],
            [
                'id' => 7,
                'statement' => 'Deteksi dini seperti IVA atau Pap smear membantu menemukan perubahan sel sejak awal sebelum berkembang lebih jauh.',
                'isFact' => true,
                'explanation' => 'Fakta! Semakin dini perubahan sel terdeteksi, semakin besar peluang penanganan yang berhasil.',
                'category' => 'Skrining Dini',
            ],
            [
                'id' => 8,
                'statement' => 'Jika sudah menerima vaksin HPV, pola hidup sehat tidak lagi diperlukan.',
                'isFact' => false,
                'explanation' => 'Mitos! Vaksinasi perlu tetap didampingi pola hidup bersih, gizi seimbang, bebas rokok, dan edukasi kesehatan berkelanjutan.',
                'category' => 'Pencegahan Terpadu',
            ],
        ];
    }

    /**
     * @return list<array{id: string, term: string, meaning: string}>
     */
    private function memoryMatchPairs(): array
    {
        return [
            [
                'id' => 'serviks',
                'term' => 'Serviks',
                'meaning' => 'Bagian leher rahim pada sistem reproduksi wanita',
            ],
            [
                'id' => 'hpv',
                'term' => 'Virus HPV',
                'meaning' => 'Virus penyebab utama infeksi pemicu kanker serviks',
            ],
            [
                'id' => 'vaksin',
                'term' => 'Vaksin HPV',
                'meaning' => 'Suntikan pencegahan agar tubuh kebal terhadap HPV',
            ],
            [
                'id' => 'skrining',
                'term' => 'Skrining Dini',
                'meaning' => 'Pemeriksaan awal seperti IVA atau Pap smear',
            ],
            [
                'id' => 'imun',
                'term' => 'Sistem Imun',
                'meaning' => 'Pertahanan tubuh untuk melawan infeksi virus',
            ],
            [
                'id' => 'rokok',
                'term' => 'Hindari Rokok',
                'meaning' => 'Langkah sehat untuk menekan risiko kerusakan sel',
            ],
        ];
    }

    /**
     * @return list<array{id: int, label: string, isShield: bool, explanation: string}>
     */
    private function healthyShieldItems(): array
    {
        return [
            [
                'id' => 1,
                'label' => 'Mengikuti program vaksinasi HPV sesuai anjuran tenaga kesehatan',
                'isShield' => true,
                'explanation' => 'Tepat! Vaksinasi HPV adalah salah satu perisai utama mencegah infeksi HPV risiko tinggi.',
            ],
            [
                'id' => 2,
                'label' => 'Merokok atau sering terpapar asap rokok setiap hari',
                'isShield' => false,
                'explanation' => 'Termasuk faktor risiko! Zat berbahaya pada asap rokok melemahkan daya tahan lokal dan merusak sel serviks.',
            ],
            [
                'id' => 3,
                'label' => 'Makan buah, sayur, dan makanan bergizi seimbang setiap hari',
                'isShield' => true,
                'explanation' => 'Tepat! Nutrisi seimbang mendukung sistem imun agar lebih kuat melawan infeksi.',
            ],
            [
                'id' => 4,
                'label' => 'Mengabaikan keluhan kesehatan reproduksi dan malu bertanya ke tenaga kesehatan',
                'isShield' => false,
                'explanation' => 'Termasuk risiko! Segera berkonsultasi ke dokter atau puskesmas bila ada keluhan yang tidak biasa.',
            ],
            [
                'id' => 5,
                'label' => 'Menjaga kebersihan organ reproduksi dengan cara yang aman dan tepat',
                'isShield' => true,
                'explanation' => 'Tepat! Kebersihan diri yang baik membantu menjaga kesehatan reproduksi remaja.',
            ],
            [
                'id' => 6,
                'label' => 'Mempercayai informasi hoaks kesehatan tanpa memeriksa sumber tepercaya',
                'isShield' => false,
                'explanation' => 'Termasuk risiko! Selalu rujuk materi edukasi resmi seperti SEHATI, sekolah, atau tenaga kesehatan.',
            ],
            [
                'id' => 7,
                'label' => 'Berolahraga rutin dan tidur cukup untuk menjaga imunitas tubuh',
                'isShield' => true,
                'explanation' => 'Tepat! Aktivitas fisik teratur dan istirahat cukup menjaga kebugaran dan daya tahan tubuh.',
            ],
            [
                'id' => 8,
                'label' => 'Menunda skrining atau pemeriksaan saat sudah memasuki usia anjuran',
                'isShield' => false,
                'explanation' => 'Termasuk risiko! Skrining dini membantu mendeteksi masalah lebih cepat sebelum terlambat.',
            ],
        ];
    }
}
