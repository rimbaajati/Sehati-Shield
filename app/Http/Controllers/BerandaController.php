<?php

namespace App\Http\Controllers;

use App\Services\JourneyService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BerandaController extends Controller
{
    public function __construct(
        private readonly JourneyService $journeyService,
    ) {}

    /**
     * Menampilkan Beranda peserta atau halaman sementara untuk guru/admin.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        if (! $user->isParticipant()) {
            return Inertia::render('RolePlaceholder', [
                'role' => $user->role,
            ]);
        }

        $user->loadMissing('schoolClass');
        $journey = $this->journeyService->forUser($user);

        return Inertia::render('Beranda', [
            'className' => $user->schoolClass?->name,
            'journeyStatus' => $journey->toArray(),
        ]);
    }
}
