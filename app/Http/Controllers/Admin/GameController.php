<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\GameController as ParticipantGameController;
use App\Http\Requests\Admin\SaveMiniGameItemRequest;
use App\Http\Requests\Admin\UpdateGameSettingsRequest;
use App\Models\CrosswordFact;
use App\Models\CrosswordWord;
use App\Models\GameProgress;
use App\Models\MiniGameItem;
use App\Models\Setting;
use App\Models\User;
use App\Services\Admin\AuditLogger;
use App\Services\CrosswordLayout;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class GameController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {}

    /**
     * Halaman manajemen terpadu Game untuk Admin:
     * pengaturan waktu/aturan, toggle arena, ringkasan agregat TTS, dan CRUD item 3 mini-game.
     */
    public function index(): Response
    {
        $participantIds = User::query()
            ->where('role', User::ROLE_PESERTA)
            ->select('id');

        $progressRows = GameProgress::query()
            ->whereIn('user_id', $participantIds)
            ->get(['user_id', 'game_type', 'module_number', 'is_completed', 'saved_entries']);

        $ttsModuleCompletedUsers = $progressRows
            ->where('game_type', 'crossword')
            ->where('module_number', '>', 0)
            ->where('is_completed', true)
            ->count();

        $ttsFullCompletedUsers = $progressRows
            ->where('game_type', 'crossword')
            ->where('module_number', 0)
            ->where('is_completed', true)
            ->count();

        $miniStats = [];
        foreach (MiniGameItem::TYPES as $type) {
            $rows = $progressRows
                ->where('game_type', $type)
                ->where('module_number', 0);

            $totalPlays = 0;
            foreach ($rows as $row) {
                $entries = is_array($row->saved_entries) ? $row->saved_entries : [];
                $totalPlays += isset($entries['plays']) ? (int) $entries['plays'] : ($row->is_completed ? 1 : 0);
            }

            $miniStats[$type] = [
                'completedUsers' => $rows->where('is_completed', true)->pluck('user_id')->unique()->count(),
                'totalPlays' => $totalPlays,
            ];
        }

        $words = CrosswordWord::query()
            ->orderBy('module_number')
            ->orderBy('number')
            ->get();

        $ttsModules = [];
        foreach ([1, 2, 3, 4, 5, 6] as $moduleNo) {
            $group = $words->where('module_number', $moduleNo)->values();
            $valid = false;
            if ($group->isNotEmpty()) {
                try {
                    CrosswordLayout::fromWords($group);
                    $valid = true;
                } catch (Throwable) {
                    $valid = false;
                }
            }
            $ttsModules[] = [
                'moduleNumber' => $moduleNo,
                'wordCount' => $group->count(),
                'valid' => $valid,
            ];
        }

        $allItems = MiniGameItem::query()
            ->orderBy('game_type')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (MiniGameItem $item): array => [
                'id' => $item->id,
                'game_type' => $item->game_type,
                'sort_order' => $item->sort_order,
                'prompt' => $item->prompt,
                'answer_bool' => $item->answer_bool,
                'secondary_text' => $item->secondary_text,
                'category' => $item->category,
                'is_active' => $item->is_active,
            ]);

        return Inertia::render('Admin/Game/Index', [
            'overview' => [
                'ttsModuleCompletions' => $ttsModuleCompletedUsers,
                'ttsFullCompletions' => $ttsFullCompletedUsers,
                'ttsWordsTotal' => $words->count(),
                'ttsFactsTotal' => CrosswordFact::query()->count(),
                'miniStats' => $miniStats,
            ],
            'ttsModules' => $ttsModules,
            'settings' => [
                Setting::KEY_TTS_MODULE_DURATION_SECONDS => Setting::int(
                    Setting::KEY_TTS_MODULE_DURATION_SECONDS,
                    (int) config('sehati.tts_module_duration_seconds', 180),
                ),
                Setting::KEY_TTS_FULL_DURATION_SECONDS => Setting::int(
                    Setting::KEY_TTS_FULL_DURATION_SECONDS,
                    600,
                ),
                Setting::KEY_TTS_HINT_LIMIT => Setting::int(
                    Setting::KEY_TTS_HINT_LIMIT,
                    (int) config('sehati.tts_hint_limit', 3),
                ),
                Setting::KEY_TTS_PASSING_PERCENT => Setting::int(
                    Setting::KEY_TTS_PASSING_PERCENT,
                    80,
                ),
                Setting::KEY_GAME_CROSSWORD_FULL_ENABLED => Setting::bool(
                    Setting::KEY_GAME_CROSSWORD_FULL_ENABLED,
                    true,
                ),
                Setting::KEY_GAME_MYTH_FACT_ENABLED => Setting::bool(
                    Setting::KEY_GAME_MYTH_FACT_ENABLED,
                    true,
                ),
                Setting::KEY_GAME_MEMORY_MATCH_ENABLED => Setting::bool(
                    Setting::KEY_GAME_MEMORY_MATCH_ENABLED,
                    true,
                ),
                Setting::KEY_GAME_HEALTHY_SHIELD_ENABLED => Setting::bool(
                    Setting::KEY_GAME_HEALTHY_SHIELD_ENABLED,
                    true,
                ),
            ],
            'items' => [
                ParticipantGameController::TYPE_MYTH_FACT => $allItems
                    ->where('game_type', ParticipantGameController::TYPE_MYTH_FACT)
                    ->values()
                    ->all(),
                ParticipantGameController::TYPE_MEMORY_MATCH => $allItems
                    ->where('game_type', ParticipantGameController::TYPE_MEMORY_MATCH)
                    ->values()
                    ->all(),
                ParticipantGameController::TYPE_HEALTHY_SHIELD => $allItems
                    ->where('game_type', ParticipantGameController::TYPE_HEALTHY_SHIELD)
                    ->values()
                    ->all(),
            ],
        ]);
    }

    public function updateSettings(UpdateGameSettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $actorId = $request->user()?->id;

        Setting::put(
            Setting::KEY_TTS_MODULE_DURATION_SECONDS,
            (string) $data[Setting::KEY_TTS_MODULE_DURATION_SECONDS],
            'int',
            $actorId,
        );
        Setting::put(
            Setting::KEY_TTS_FULL_DURATION_SECONDS,
            (string) $data[Setting::KEY_TTS_FULL_DURATION_SECONDS],
            'int',
            $actorId,
        );
        Setting::put(
            Setting::KEY_TTS_HINT_LIMIT,
            (string) $data[Setting::KEY_TTS_HINT_LIMIT],
            'int',
            $actorId,
        );
        Setting::put(
            Setting::KEY_TTS_PASSING_PERCENT,
            (string) $data[Setting::KEY_TTS_PASSING_PERCENT],
            'int',
            $actorId,
        );
        Setting::put(
            Setting::KEY_GAME_CROSSWORD_FULL_ENABLED,
            $data[Setting::KEY_GAME_CROSSWORD_FULL_ENABLED] ? '1' : '0',
            'bool',
            $actorId,
        );
        Setting::put(
            Setting::KEY_GAME_MYTH_FACT_ENABLED,
            $data[Setting::KEY_GAME_MYTH_FACT_ENABLED] ? '1' : '0',
            'bool',
            $actorId,
        );
        Setting::put(
            Setting::KEY_GAME_MEMORY_MATCH_ENABLED,
            $data[Setting::KEY_GAME_MEMORY_MATCH_ENABLED] ? '1' : '0',
            'bool',
            $actorId,
        );
        Setting::put(
            Setting::KEY_GAME_HEALTHY_SHIELD_ENABLED,
            $data[Setting::KEY_GAME_HEALTHY_SHIELD_ENABLED] ? '1' : '0',
            'bool',
            $actorId,
        );

        $this->auditLogger->record('game.settings.update', null, [
            Setting::KEY_TTS_MODULE_DURATION_SECONDS => (int) $data[Setting::KEY_TTS_MODULE_DURATION_SECONDS],
            Setting::KEY_TTS_FULL_DURATION_SECONDS => (int) $data[Setting::KEY_TTS_FULL_DURATION_SECONDS],
            Setting::KEY_TTS_HINT_LIMIT => (int) $data[Setting::KEY_TTS_HINT_LIMIT],
            Setting::KEY_TTS_PASSING_PERCENT => (int) $data[Setting::KEY_TTS_PASSING_PERCENT],
            Setting::KEY_GAME_CROSSWORD_FULL_ENABLED => (bool) $data[Setting::KEY_GAME_CROSSWORD_FULL_ENABLED],
            Setting::KEY_GAME_MYTH_FACT_ENABLED => (bool) $data[Setting::KEY_GAME_MYTH_FACT_ENABLED],
            Setting::KEY_GAME_MEMORY_MATCH_ENABLED => (bool) $data[Setting::KEY_GAME_MEMORY_MATCH_ENABLED],
            Setting::KEY_GAME_HEALTHY_SHIELD_ENABLED => (bool) $data[Setting::KEY_GAME_HEALTHY_SHIELD_ENABLED],
        ]);

        return back()->with('status', 'Pengaturan game berhasil disimpan.');
    }

    public function storeItem(SaveMiniGameItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? true);

        if ($data['game_type'] === MiniGameItem::TYPE_MEMORY_MATCH) {
            $data['answer_bool'] = null;
        }

        $item = MiniGameItem::query()->create($data);

        $this->auditLogger->record('game.item.create', $item, [
            'game_type' => $item->game_type,
            'sort_order' => $item->sort_order,
        ]);

        return back()->with('status', 'Item game berhasil ditambahkan.');
    }

    public function updateItem(SaveMiniGameItemRequest $request, MiniGameItem $item): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? $item->is_active);

        if ($data['game_type'] === MiniGameItem::TYPE_MEMORY_MATCH) {
            $data['answer_bool'] = null;
        }

        $item->update($data);

        $this->auditLogger->record('game.item.update', $item, [
            'game_type' => $item->game_type,
            'is_active' => $item->is_active,
        ]);

        return back()->with('status', 'Item game berhasil diperbarui.');
    }

    public function destroyItem(MiniGameItem $item): RedirectResponse
    {
        $gameType = $item->game_type;
        $sortOrder = $item->sort_order;
        $item->delete();

        $this->auditLogger->record('game.item.delete', null, [
            'game_type' => $gameType,
            'sort_order' => $sortOrder,
        ]);

        return back()->with('status', 'Item game berhasil dihapus.');
    }
}
