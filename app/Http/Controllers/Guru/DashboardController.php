<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Services\Guru\GuruMetricsService;
use App\Services\Guru\GuruScope;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        private readonly GuruMetricsService $metrics,
        private readonly GuruScope $scope,
    ) {}

    public function index(Request $request): Response
    {
        $teacher = $request->user();
        $range = [
            'from' => $request->string('from')->toString() ?: null,
            'to' => $request->string('to')->toString() ?: null,
        ];

        $classes = $this->metrics->classes($teacher);

        return Inertia::render('Guru/Dashboard', [
            'classes' => collect($classes)->map(fn ($class): array => [
                'id' => $class->id,
                'name' => $class->name,
                'class_code' => $class->class_code,
                'jumlah_peserta' => $class->students_count,
            ])->all(),
            'scopeClassIds' => $this->scope->classIds($teacher),
            'overview' => $this->metrics->overview($teacher, $range),
            'funnel' => $this->metrics->funnel($teacher, $range),
            'selfEfficacy' => $this->metrics->selfEfficacy($teacher, $range),
            'perClass' => $this->metrics->perClass($teacher, $range),
            'perModule' => $this->metrics->perModule($teacher, $range),
            'crossword' => $this->metrics->crosswordStats($teacher, $range),
            'filters' => $range,
        ]);
    }
}
