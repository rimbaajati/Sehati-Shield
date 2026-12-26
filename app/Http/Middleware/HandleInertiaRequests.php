<?php

namespace App\Http\Middleware;

use App\Services\JourneyService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    public function __construct(
        private readonly JourneyService $journeyService,
    ) {}

    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $isParticipant = $user !== null && $user->isParticipant();
        $isAdmin = $user !== null && $user->isAdmin();
        $isTeacher = $user !== null && $user->isTeacher();

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'role' => $user->role,
                    'class_id' => $user->class_id,
                    'hpv_vaccination_history' => $user->hpv_vaccination_history,
                    'email' => $user->email,
                    'has_consent' => $user->hasRecordedConsent(),
                    'created_at' => $user->created_at?->toISOString(),
                    'updated_at' => $user->updated_at?->toISOString(),
                ] : null,
            ],
            'journey' => $isParticipant && $user->hasRecordedConsent()
                ? $this->journeyService->summaryForUser($user)
                : null,
            'guru' => $isTeacher ? [
                'nav' => [
                    ['key' => 'dashboard', 'label' => 'Dasbor Kelas', 'href' => '/guru', 'icon' => 'chart'],
                    ['key' => 'kelas', 'label' => 'Kelas', 'href' => '/guru/kelas', 'icon' => 'home'],
                    ['key' => 'peserta', 'label' => 'Peserta', 'href' => '/guru/peserta', 'icon' => 'user'],
                ],
            ] : null,
            'admin' => $isAdmin ? [
                'nav' => [
                    ['key' => 'dashboard', 'label' => 'Dasbor', 'href' => '/admin', 'icon' => 'chart'],
                    ['key' => 'peserta', 'label' => 'Peserta', 'href' => '/admin/peserta', 'icon' => 'user'],
                    ['key' => 'kelas', 'label' => 'Kelas', 'href' => '/admin/kelas', 'icon' => 'home'],
                    ['key' => 'rekap', 'label' => 'Rekap', 'href' => '/admin/rekap', 'icon' => 'book'],
                    ['key' => 'ekspor', 'label' => 'Ekspor', 'href' => '/admin/ekspor', 'icon' => 'award'],
                    ['key' => 'konten', 'label' => 'Konten', 'href' => '/admin/konten/modul', 'icon' => 'compass'],
                    ['key' => 'game', 'label' => 'Game', 'href' => '/admin/game', 'icon' => 'gamepad'],
                    ['key' => 'persetujuan', 'label' => 'Persetujuan', 'href' => '/admin/persetujuan', 'icon' => 'shield'],
                ],
            ] : null,
            'flash' => [
                'status' => fn () => $request->session()->get('status'),
                'journey_lock' => fn () => $request->session()->get('journey_lock'),
                'just_registered' => fn () => (bool) $request->session()->get('just_registered', false),
                'registered_username' => fn () => $request->session()->get('registered_username'),
            ],
            'research' => [
                'institution' => (string) config('sehati.institution', 'Universitas Muhammadiyah PKU Surakarta'),
                'institutionLogoUrl' => (string) config('sehati.institution_logo_url', '/storage/images/Logo%20Keperawatan%20UMPKU.png'),
                'researcher' => config('sehati.researcher', [
                    'name' => 'Nadia Anjilni Putri',
                    'nim' => '1202306048',
                ]),
                'examiners' => config('sehati.examiners', []),
            ],
        ];
    }
}
