<?php

namespace App\Http\Controllers;

use App\Services\JourneyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TtsController extends Controller
{
    public function __construct(
        private readonly JourneyService $journeyService,
    ) {}

    public function show(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        $journey = $this->journeyService->forUser($user);
        $ttsStep = $journey->step('crossword');

        if ($ttsStep === null || $ttsStep->status === JourneyService::STATUS_TERKUNCI) {
            return Inertia::render('Tts', [
                'locked' => true,
                'lockedReason' => $ttsStep->lockedReason ?? 'Selesaikan kelima modul belajar dulu untuk membuka TTS.',
                'completed' => false,
            ]);
        }

        return Inertia::render('Tts', [
            'locked' => false,
            'lockedReason' => null,
            'completed' => $journey->crosswordSelesai,
        ]);
    }
}
