<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminMetricsService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        private readonly AdminMetricsService $metrics,
    ) {}

    public function index(Request $request): Response
    {
        $filters = [
            'from' => $request->string('from')->toString() ?: null,
            'to' => $request->string('to')->toString() ?: null,
            'class_id' => $request->integer('class_id') ?: null,
        ];

        return Inertia::render('Admin/Dashboard', [
            'overview' => $this->metrics->overview($filters),
            'funnel' => $this->metrics->funnel($filters),
            'selfEfficacy' => $this->metrics->selfEfficacy($filters),
            'perModule' => $this->metrics->perModule($filters),
            'crossword' => $this->metrics->crosswordStats($filters),
            'efficacy' => $this->metrics->efficacyDistribution($filters),
            'trend' => $this->metrics->registrationTrend(),
            'attention' => $this->metrics->attention(),
            'filters' => $filters,
        ]);
    }
}
