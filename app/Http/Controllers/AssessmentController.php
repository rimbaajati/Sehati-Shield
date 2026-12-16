<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveAssessmentAnswerRequest;
use App\Services\AssessmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AssessmentController extends Controller
{
    public function __construct(
        private readonly AssessmentService $assessmentService,
    ) {}

    public function show(Request $request, string $type = 'pre'): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        return Inertia::render('Assessment', $this->assessmentService->getPageData($user, $type));
    }

    public function saveAnswer(SaveAssessmentAnswerRequest $request, string $type = 'pre'): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $result = $this->assessmentService->saveAnswer(
            user: $request->user(),
            type: $type,
            itemNumber: (int) $validated['item_number'],
            value: (int) $validated['value'],
        );

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back()->with('status', 'Jawaban tersimpan.');
    }

    public function submit(Request $request, string $type = 'pre'): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isParticipant()) {
            abort(403, 'Halaman ini hanya untuk peserta.');
        }

        $this->assessmentService->submit($user, $type);

        return redirect()->route($type === 'post' ? 'posttest.completed' : 'pretest.completed');
    }

    public function completed(Request $request, string $type = 'pre'): Response|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isParticipant()) {
            return redirect()->route('beranda');
        }

        if (! $this->assessmentService->isSubmitted($user, $type)) {
            return redirect()->route($type === 'post' ? 'posttest.show' : 'pretest.show');
        }

        return Inertia::render('AssessmentCompleted', [
            'kind' => $type === 'post' ? 'posttest' : 'pretest',
        ]);
    }
}
