<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consent;
use App\Models\User;
use App\Services\Admin\ExportService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ConsentController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->string('status')->toString();
        $search = trim($request->string('q')->toString());

        $consents = Consent::query()
            ->with(['user:id,username,name,role,class_id', 'user.schoolClass:id,name'])
            ->whereNotNull('consented_at')
            ->when(in_array($status, ['tercatat', 'belum_ditentukan'], true), fn ($q) => $q->where('parental_consent_status', $status))
            ->when($search !== '', fn ($q) => $q->whereHas('user', function ($inner) use ($search) {
                $inner->where('username', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%");
            }))
            ->orderBy('consented_at', 'desc')
            ->paginate(25)
            ->withQueryString();

        $rows = collect($consents->items())->map(fn (Consent $consent) => [
            'kode' => ExportService::anonymizedCode((int) $consent->user_id),
            'username' => $consent->user?->username,
            'nickname' => $consent->user?->name,
            'kelas' => $consent->user?->schoolClass?->name,
            'text_version' => $consent->text_version,
            'parental_consent_status' => $consent->parental_consent_status,
            'consented_at' => $consent->consented_at?->toDateTimeString(),
        ])->values()->all();

        $perVersion = Consent::query()
            ->whereNotNull('consented_at')
            ->selectRaw('text_version, COUNT(*) as jumlah')
            ->groupBy('text_version')
            ->orderBy('text_version')
            ->toBase()
            ->get()
            ->map(fn (object $row): array => ['text_version' => (string) $row->text_version, 'jumlah' => (int) $row->jumlah])
            ->all();

        $withoutConsent = User::query()
            ->where('role', User::ROLE_PESERTA)
            ->whereDoesntHave('consents', fn ($q) => $q->whereNotNull('consented_at'))
            ->count();

        return Inertia::render('Admin/Consents/Index', [
            'consents' => [
                'data' => $rows,
                'links' => $consents->linkCollection()->toArray(),
                'total' => $consents->total(),
            ],
            'perVersion' => $perVersion,
            'withoutConsent' => $withoutConsent,
            'filters' => ['status' => $status ?: null, 'q' => $search],
        ]);
    }
}
