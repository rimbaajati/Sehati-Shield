<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingRequest;
use App\Models\AuditLog;
use App\Models\Setting;
use App\Services\Admin\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {}

    /**
     * Halaman pengaturan sekaligus menampung tab "Log Aktivitas" agar tidak
     * menjadi menu tersendiri di navigasi atas.
     */
    public function edit(Request $request): Response
    {
        $action = $request->string('log_action')->toString();
        $search = trim($request->string('log_q')->toString());

        $logs = AuditLog::query()
            ->when($action !== '', fn ($q) => $q->where('action', $action))
            ->when($search !== '', fn ($q) => $q->where('actor_username', 'like', "%{$search}%"))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(50, ['*'], 'log_page')
            ->withQueryString();

        return Inertia::render('Admin/Settings/Edit', [
            'settings' => [
                Setting::KEY_MODULES_SEQUENTIAL => Setting::bool(Setting::KEY_MODULES_SEQUENTIAL, true),
                Setting::KEY_TTS_HINT_LIMIT => Setting::int(Setting::KEY_TTS_HINT_LIMIT, (int) config('sehati.tts_hint_limit', 3)),
                Setting::KEY_TTS_PASSING_PERCENT => Setting::int(Setting::KEY_TTS_PASSING_PERCENT, 80),
            ],
            'instrumentVersion' => (string) config('sehati.instrument_version'),
            'logs' => [
                'data' => collect($logs->items())->map(fn (AuditLog $log): array => [
                    'id' => $log->id,
                    'waktu' => $log->created_at->toDateTimeString(),
                    'aktor' => $log->actor_username ?? 'sistem',
                    'aksi' => $log->action,
                    'subjek' => $log->subject_type !== null
                        ? class_basename($log->subject_type).'#'.$log->subject_id
                        : null,
                    'konteks' => $log->context,
                    'ip' => $log->ip_address,
                ])->values()->all(),
                'links' => $logs->linkCollection()->toArray(),
                'total' => $logs->total(),
            ],
            'logActions' => AuditLog::query()
                ->select('action')
                ->distinct()
                ->orderBy('action')
                ->pluck('action')
                ->all(),
            'logFilters' => ['action' => $action ?: null, 'q' => $search],
        ]);
    }

    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Setting::put(
            Setting::KEY_MODULES_SEQUENTIAL,
            $data[Setting::KEY_MODULES_SEQUENTIAL] ? '1' : '0',
            'bool',
            $request->user()->id,
        );

        Setting::put(
            Setting::KEY_TTS_HINT_LIMIT,
            (string) $data[Setting::KEY_TTS_HINT_LIMIT],
            'int',
            $request->user()->id,
        );

        Setting::put(
            Setting::KEY_TTS_PASSING_PERCENT,
            (string) $data[Setting::KEY_TTS_PASSING_PERCENT],
            'int',
            $request->user()->id,
        );

        $this->auditLogger->record('setting.update', null, [
            'modules_sequential' => (bool) $data[Setting::KEY_MODULES_SEQUENTIAL],
            'tts_hint_limit' => (int) $data[Setting::KEY_TTS_HINT_LIMIT],
            'tts_passing_percent' => (int) $data[Setting::KEY_TTS_PASSING_PERCENT],
        ]);

        return back()->with('status', 'Pengaturan pembelajaran tersimpan.');
    }
}
