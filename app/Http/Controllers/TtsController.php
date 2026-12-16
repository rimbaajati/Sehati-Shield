<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestCrosswordHintRequest;
use App\Http\Requests\SaveCrosswordEntriesRequest;
use App\Services\CrosswordService;
use App\Services\JourneyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TtsController extends Controller
{
    public function __construct(
        private readonly JourneyService $journeyService,
        private readonly CrosswordService $crosswordService,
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
                'board' => null,
            ]);
        }

        $board = $this->crosswordService->getBoardData($user);

        return Inertia::render('Tts', [
            'locked' => false,
            'lockedReason' => null,
            'completed' => $board['completed'],
            'board' => $board,
        ]);
    }

    public function fill(SaveCrosswordEntriesRequest $request): JsonResponse|RedirectResponse
    {
        /** @var array<string, string|null> $entries */
        $entries = $request->validated('entries');

        $result = $this->crosswordService->saveEntries($request->user(), $entries);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    public function check(Request $request): JsonResponse|RedirectResponse
    {
        if (! $request->user()?->isParticipant()) {
            abort(403);
        }

        $result = $this->crosswordService->checkEntries($request->user());

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    public function hint(RequestCrosswordHintRequest $request): JsonResponse|RedirectResponse
    {
        $cellKey = (string) $request->validated('cell');

        $result = $this->crosswordService->useHint($request->user(), $cellKey);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    public function reveal(Request $request): JsonResponse|RedirectResponse
    {
        if (! $request->user()?->isParticipant()) {
            abort(403);
        }

        $result = $this->crosswordService->revealAnswers($request->user());

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    public function reset(Request $request): JsonResponse|RedirectResponse
    {
        if (! $request->user()?->isParticipant()) {
            abort(403);
        }

        $result = $this->crosswordService->resetBoard($request->user());

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }
}
