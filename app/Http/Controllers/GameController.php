<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestCrosswordHintRequest;
use App\Http\Requests\SaveCrosswordEntriesRequest;
use App\Models\GameProgress;
use App\Models\MiniGameItem;
use App\Models\Setting;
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
            'fullDurationSeconds' => $this->crosswordService->durationSeconds(0),
            'enabledGames' => [
                'crossword_full' => $this->isGameEnabled('crossword_full'),
                self::TYPE_MYTH_FACT => $this->isGameEnabled(self::TYPE_MYTH_FACT),
                self::TYPE_MEMORY_MATCH => $this->isGameEnabled(self::TYPE_MEMORY_MATCH),
                self::TYPE_HEALTHY_SHIELD => $this->isGameEnabled(self::TYPE_HEALTHY_SHIELD),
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

        if (! $this->isGameEnabled('crossword_full')) {
            return redirect()
                ->route('game.index')
                ->with('journey_lock', 'Arena Crossword 20 Soal sedang dinonaktifkan sementara oleh Admin.');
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
        if (! $this->isGameEnabled('crossword_full')) {
            abort(403, 'Arena game ini sedang dinonaktifkan sementara oleh Admin.');
        }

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

        if (! $this->isGameEnabled('crossword_full')) {
            abort(403, 'Arena game ini sedang dinonaktifkan sementara oleh Admin.');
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
        if (! $this->isGameEnabled('crossword_full')) {
            abort(403, 'Arena game ini sedang dinonaktifkan sementara oleh Admin.');
        }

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

        if (! $this->isGameEnabled('crossword_full')) {
            abort(403, 'Arena game ini sedang dinonaktifkan sementara oleh Admin.');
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

        if (! $this->isGameEnabled('crossword_full')) {
            abort(403, 'Arena game ini sedang dinonaktifkan sementara oleh Admin.');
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

        if (! $this->isGameEnabled(self::TYPE_MYTH_FACT)) {
            return redirect()
                ->route('game.index')
                ->with('journey_lock', 'Arena Mitos vs Fakta sedang dinonaktifkan sementara oleh Admin.');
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

        if (! $this->isGameEnabled(self::TYPE_MEMORY_MATCH)) {
            return redirect()
                ->route('game.index')
                ->with('journey_lock', 'Arena Cocokkan Kartu sedang dinonaktifkan sementara oleh Admin.');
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

        if (! $this->isGameEnabled(self::TYPE_HEALTHY_SHIELD)) {
            return redirect()
                ->route('game.index')
                ->with('journey_lock', 'Arena Perisai Sehat sedang dinonaktifkan sementara oleh Admin.');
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

        if (! $this->isGameEnabled($gameType)) {
            abort(403, 'Arena game ini sedang dinonaktifkan sementara oleh Admin.');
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

    private function isGameEnabled(string $gameKey): bool
    {
        return match ($gameKey) {
            'crossword_full' => Setting::bool(Setting::KEY_GAME_CROSSWORD_FULL_ENABLED, true),
            self::TYPE_MYTH_FACT => Setting::bool(Setting::KEY_GAME_MYTH_FACT_ENABLED, true),
            self::TYPE_MEMORY_MATCH => Setting::bool(Setting::KEY_GAME_MEMORY_MATCH_ENABLED, true),
            self::TYPE_HEALTHY_SHIELD => Setting::bool(Setting::KEY_GAME_HEALTHY_SHIELD_ENABLED, true),
            default => false,
        };
    }

    /**
     * @return list<array{id: int, statement: string, isFact: bool, explanation: string, category: string}>
     */
    private function mythFactItems(): array
    {
        return array_map(
            static fn (array $row): array => [
                'id' => $row['id'],
                'statement' => $row['prompt'],
                'isFact' => (bool) $row['answer_bool'],
                'explanation' => $row['secondary_text'],
                'category' => (string) ($row['category'] ?? 'Edukasi HPV'),
            ],
            $this->miniGameRows(self::TYPE_MYTH_FACT),
        );
    }

    /**
     * @return list<array{id: string, term: string, meaning: string}>
     */
    private function memoryMatchPairs(): array
    {
        return array_map(
            static fn (array $row): array => [
                'id' => (string) ($row['category'] ?? 'pair-'.$row['id']),
                'term' => $row['prompt'],
                'meaning' => $row['secondary_text'],
            ],
            $this->miniGameRows(self::TYPE_MEMORY_MATCH),
        );
    }

    /**
     * @return list<array{id: int, label: string, isShield: bool, explanation: string}>
     */
    private function healthyShieldItems(): array
    {
        return array_map(
            static fn (array $row): array => [
                'id' => $row['id'],
                'label' => $row['prompt'],
                'isShield' => (bool) $row['answer_bool'],
                'explanation' => $row['secondary_text'],
            ],
            $this->miniGameRows(self::TYPE_HEALTHY_SHIELD),
        );
    }

    /**
     * Mengambil item aktif dari database untuk satu jenis mini-game,
     * atau fallback bawaan bila tabel belum diisi seeder.
     *
     * @return list<array{id: int, prompt: string, answer_bool: bool|null, secondary_text: string, category: string|null}>
     */
    private function miniGameRows(string $gameType): array
    {
        if (! MiniGameItem::query()->where('game_type', $gameType)->exists()) {
            $defaults = array_values(array_filter(
                MiniGameItem::defaultSeedRows(),
                static fn (array $row): bool => $row['game_type'] === $gameType,
            ));

            return array_map(static fn (array $row): array => [
                'id' => $row['sort_order'],
                'prompt' => $row['prompt'],
                'answer_bool' => $row['answer_bool'],
                'secondary_text' => $row['secondary_text'],
                'category' => $row['category'],
            ], $defaults);
        }

        $rows = [];
        foreach (
            MiniGameItem::query()
                ->where('game_type', $gameType)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get() as $item
        ) {
            $rows[] = [
                'id' => $item->id,
                'prompt' => $item->prompt,
                'answer_bool' => $item->answer_bool,
                'secondary_text' => $item->secondary_text,
                'category' => $item->category !== '' ? $item->category : null,
            ];
        }

        return $rows;
    }
}
