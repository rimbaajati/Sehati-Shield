<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Services\Admin\AdminMetricsService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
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

        return Inertia::render('Admin/Reports/Index', [
            'perClass' => $this->metrics->perClass($filters),
            'perModule' => $this->metrics->perModule($filters),
            'selfEfficacy' => $this->metrics->selfEfficacy($filters),
            'efficacy' => $this->metrics->efficacyDistribution($filters),
            'crossword' => $this->metrics->crosswordStats($filters),
            'classes' => SchoolClass::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }
}
