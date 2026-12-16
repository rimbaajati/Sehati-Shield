<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveModulePositionRequest;
use App\Http\Requests\SubmitModuleQuizRequest;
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

    public function quiz(Request $request, string $no): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        $moduleNumber = (int) $no;

        if (! $this->moduleService->canStartQuiz($user, $moduleNumber)) {
            return redirect()
                ->route('belajar.show', ['no' => $moduleNumber])
                ->with('journey_lock', 'Baca semua kartu materi sampai kartu terakhir dulu sebelum memulai kuis.');
        }

        return Inertia::render('Belajar/Quiz', $this->moduleService->getQuizData($user, $moduleNumber));
    }

    public function submitQuiz(SubmitModuleQuizRequest $request, string $no): RedirectResponse
    {
        $moduleNumber = (int) $no;

        $this->moduleService->submitQuiz(
            user: $request->user(),
            moduleNumber: $moduleNumber,
            submittedAnswers: $request->validated('answers'),
        );

        return redirect()->route('belajar.quiz.result', ['no' => $moduleNumber]);
    }

    public function quizResult(Request $request, string $no): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        $moduleNumber = (int) $no;
        $result = $this->moduleService->getQuizResultData($user, $moduleNumber);

        if ($result === null) {
            return redirect()->route('belajar.show', ['no' => $moduleNumber]);
        }

        return Inertia::render('Belajar/QuizResult', $result);
    }
}
