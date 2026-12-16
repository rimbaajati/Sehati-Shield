<?php

namespace App\Http\Controllers;

use App\Services\JourneyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BelajarController extends Controller
{
    public function __construct(
        private readonly JourneyService $journeyService,
    ) {}

    public function index(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        $journey = $this->journeyService->forUser($user);
        $modulStep = $journey->step('modul');

        if ($modulStep === null || $modulStep->status === JourneyService::STATUS_TERKUNCI) {
            return Inertia::render('Belajar', [
                'locked' => true,
                'lockedReason' => $modulStep->lockedReason ?? 'Selesaikan pretest dulu untuk membuka modul belajar.',
                'modules' => [],
            ]);
        }

        return Inertia::render('Belajar', [
            'locked' => false,
            'lockedReason' => null,
            'modules' => $journey->toArray()['modules'],
        ]);
    }

    public function show(Request $request, string $no): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        $moduleNumber = (int) $no;
        $journey = $this->journeyService->forUser($user);
        $module = $journey->module($moduleNumber);

        return Inertia::render('Belajar/Show', [
            'module' => $module?->toArray() ?? [
                'number' => $moduleNumber,
                'title' => "Modul {$moduleNumber}",
                'status' => JourneyService::STATUS_BERJALAN,
                'bestQuizScore' => null,
                'lockedReason' => null,
                'href' => "/belajar/{$moduleNumber}",
            ],
        ]);
    }
}
