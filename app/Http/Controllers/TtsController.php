<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestCrosswordHintRequest;
use App\Http\Requests\SaveCrosswordEntriesRequest;
use App\Services\CrosswordService;
use App\Services\JourneyService;
use App\Services\ModuleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * TTS kini berjalan sebagai kuis di akhir tiap modul, bukan satu papan besar
 * pada langkah tersendiri. Seluruh aturan tetap dinilai di server.
 */
class TtsController extends Controller
{
    public function __construct(
        private readonly JourneyService $journeyService,
        private readonly CrosswordService $crosswordService,
        private readonly ModuleService $moduleService,
    ) {}

    /**
     * Tab TTS menjadi pintu masuk ke kuis TTS tiap modul.
     */
    public function index(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        $journey = $this->journeyService->forUser($user);

        return Inertia::render('Tts/Index', [
            'modules' => $journey->toArray()['modules'],
            'passingPercent' => $this->moduleService->passingPercent(),
        ]);
    }

    public function show(Request $request, string $no): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        $moduleNumber = (int) $no;

        if (! $this->moduleService->canStartQuiz($user, $moduleNumber)) {
            return redirect()
                ->route('belajar.show', ['no' => $moduleNumber])
                ->with('journey_lock', 'Baca semua kartu materi sampai kartu terakhir dulu sebelum memainkan kuis TTS.');
        }

        $board = $this->crosswordService->getBoardData($user, $moduleNumber);

        return Inertia::render('Tts/Show', [
            'moduleNumber' => $moduleNumber,
            'totalModules' => JourneyService::TOTAL_MODULES,
            'passingPercent' => $this->moduleService->passingPercent(),
            'board' => $board,
        ]);
    }

    public function fill(SaveCrosswordEntriesRequest $request, string $no): JsonResponse|RedirectResponse
    {
        /** @var array<string, string|null> $entries */
        $entries = $request->validated('entries');
        $moduleNumber = (int) $no;

        $result = $this->crosswordService->saveEntries($request->user(), $moduleNumber, $entries);

        // Bila ketikan terakhir melengkapi papan, langsung catat kuis dan buka modul berikutnya.
        if ($result['selesai']) {
            $checked = $this->crosswordService->checkEntries($request->user(), $moduleNumber);

            $result['quiz'] = $this->moduleService->recordCrosswordQuiz(
                $request->user(),
                $moduleNumber,
                $checked['correctWords'],
                $checked['totalWords'],
            );
        }

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    /**
     * Periksa papan lalu catat percobaan kuis modul bila papan selesai.
     */
    public function check(Request $request, string $no): JsonResponse|RedirectResponse
    {
        if (! $request->user()?->isParticipant()) {
            abort(403);
        }

        $moduleNumber = (int) $no;
        $result = $this->crosswordService->checkEntries($request->user(), $moduleNumber);

        $quiz = null;

        if ($result['correctWords'] === $result['totalWords']) {
            $quiz = $this->moduleService->recordCrosswordQuiz(
                $request->user(),
                $moduleNumber,
                $result['correctWords'],
                $result['totalWords'],
            );
        }

        $result['quiz'] = $quiz;

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    public function hint(RequestCrosswordHintRequest $request, string $no): JsonResponse|RedirectResponse
    {
        $cellKey = (string) $request->validated('cell');
        $moduleNumber = (int) $no;

        $result = $this->crosswordService->useHint($request->user(), $moduleNumber, $cellKey);

        // Hint yang melengkapi papan juga menyelesaikan kuis modul.
        if ($result['selesai']) {
            $checked = $this->crosswordService->checkEntries($request->user(), $moduleNumber);

            $result['quiz'] = $this->moduleService->recordCrosswordQuiz(
                $request->user(),
                $moduleNumber,
                $checked['correctWords'],
                $checked['totalWords'],
            );
        }

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    public function reveal(Request $request, string $no): JsonResponse|RedirectResponse
    {
        if (! $request->user()?->isParticipant()) {
            abort(403);
        }

        $result = $this->crosswordService->revealAnswers($request->user(), (int) $no);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }

    public function reset(Request $request, string $no): JsonResponse|RedirectResponse
    {
        if (! $request->user()?->isParticipant()) {
            abort(403);
        }

        $result = $this->crosswordService->resetBoard($request->user(), (int) $no);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back();
    }
}
