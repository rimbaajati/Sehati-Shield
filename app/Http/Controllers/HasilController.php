<?php

namespace App\Http\Controllers;

use App\Services\JourneyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HasilController extends Controller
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

        return Inertia::render('Hasil', [
            'journeyStatus' => $journey->toArray(),
        ]);
    }
}
