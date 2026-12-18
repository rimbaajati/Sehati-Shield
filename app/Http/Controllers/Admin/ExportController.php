<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Services\Admin\AuditLogger;
use App\Services\Admin\ExportService;
use App\Services\Admin\ResearchWordReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class ExportController extends Controller
{
    public function __construct(
        private readonly ExportService $exportService,
        private readonly ResearchWordReportService $wordReportService,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function index(Request $request): InertiaResponse
    {
        $types = [];

        foreach (ExportService::TYPES as $type) {
            $types[] = [
                'key' => $type,
                'label' => ExportService::labelFor($type),
                'description' => ExportService::descriptionFor($type),
                'headers' => $this->exportService->build($type, [])['headers'],
            ];
        }

        return Inertia::render('Admin/Exports/Index', [
            'types' => $types,
            'classes' => SchoolClass::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function download(Request $request, string $jenis): SymfonyResponse
    {
        abort_unless(in_array($jenis, ExportService::TYPES, true), 404);

        $filters = [
            'from' => $request->string('from')->toString() ?: null,
            'to' => $request->string('to')->toString() ?: null,
            'class_id' => $request->integer('class_id') ?: null,
        ];

        $data = $this->exportService->build($jenis, $filters);
        $csv = $this->exportService->toCsv($data);
        $filename = $this->exportService->filename($jenis);

        // Jejak audit ditulis sebelum berkas dikirim (ADM-26).
        $this->auditLogger->record('export.download', null, [
            'jenis' => $jenis,
            'jumlah_baris' => count($data['rows']),
            'filter' => array_filter($filters, fn ($v) => $v !== null),
        ]);

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    public function downloadWord(Request $request): SymfonyResponse
    {
        $filters = [
            'from' => $request->string('from')->toString() ?: null,
            'to' => $request->string('to')->toString() ?: null,
            'class_id' => $request->integer('class_id') ?: null,
        ];

        $report = $this->wordReportService->generate($filters);

        // Jejak audit ditulis sebelum berkas dikirim (ADM-26).
        $this->auditLogger->record('export.word_download', null, [
            'format' => 'docx',
            'jumlah_responden' => $report['respondentCount'],
            'filter' => array_filter($filters, fn ($v) => $v !== null),
        ]);

        return Response::make($report['content'], 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="'.$report['filename'].'"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }
}
