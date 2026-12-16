<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveModulePositionRequest;
use App\Services\JourneyService;
use App\Services\ModuleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BelajarController extends Controller
{
    public function __construct(
        private readonly JourneyService $journeyService,
        private readonly ModuleService $moduleService,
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

        return Inertia::render('Belajar/Show', [
            'module' => $this->moduleService->getReaderData($user, (int) $no),
        ]);
    }

    public function savePosition(SaveModulePositionRequest $request, string $no): JsonResponse|RedirectResponse
    {
        $result = $this->moduleService->savePosition(
            user: $request->user(),
            moduleNumber: (int) $no,
            cardNumber: (int) $request->validated('card_number'),
        );

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }
}
