<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Services\Admin\AdminMetricsService;
use App\Services\CrosswordService;
use App\Services\JourneyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HasilController extends Controller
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

        $pre = Assessment::query()
            ->where('user_id', $user->id)
            ->where('type', 'pre')
            ->where('status', 'submitted')
            ->first();

        $post = Assessment::query()
            ->where('user_id', $user->id)
            ->where('type', 'post')
            ->where('status', 'submitted')
            ->first();

        $fullProgress = $this->crosswordService->findProgress($user, 0);
        $fullCheck = $fullProgress !== null
            ? $this->crosswordService->checkEntries($user, 0)
            : null;

        $moduleCorrectTotal = 0;
        $moduleWordsTotal = 0;
        foreach ($journey->modules as $module) {
            $moduleWordsTotal += $module->jumlahSoal;
            if ($module->skorTerbaik !== null) {
                $moduleCorrectTotal += $module->skorTerbaik;
            }
        }

        $preData = $this->formatAssessment($pre);
        $postData = $this->formatAssessment($post);

        return Inertia::render('Hasil', [
            'journeyStatus' => $journey->toArray(),
            'selfEfficacySummary' => [
                'threshold' => AdminMetricsService::SELF_EFFICACY_THRESHOLD,
                'pre' => $preData,
                'post' => $postData,
                'delta' => $preData !== null && $postData !== null
                    ? $postData['totalScore'] - $preData['totalScore']
                    : null,
            ],
            'ttsSummary' => [
                'moduleScore' => $moduleCorrectTotal,
                'moduleTotal' => max(20, $moduleWordsTotal),
                'fullPuzzleScore' => $fullCheck['correctWords'] ?? 0,
                'fullPuzzleTotal' => $fullCheck['totalWords'] ?? 20,
                'fullPuzzleCompleted' => $fullProgress !== null && $fullProgress->is_completed,
            ],
        ]);
    }

    /**
     * @return array{totalScore: int, averageScore: float, category: 'tinggi'|'rendah', submittedAt: string|null}|null
     */
    private function formatAssessment(?Assessment $assessment): ?array
    {
        if ($assessment === null || $assessment->total_score === null) {
            return null;
        }

        $total = (int) $assessment->total_score;

        return [
            'totalScore' => $total,
            'averageScore' => (float) ($assessment->average_score ?? 0),
            'category' => $total >= AdminMetricsService::SELF_EFFICACY_THRESHOLD ? 'tinggi' : 'rendah',
            'submittedAt' => $assessment->submitted_at?->toISOString(),
        ];
    }
}
