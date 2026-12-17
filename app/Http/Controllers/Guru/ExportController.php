<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Services\Admin\AuditLogger;
use App\Services\Admin\ExportService;
use App\Services\Guru\GuruScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

/**
 * Guru hanya dapat mengunduh ekspor yang dibatasi ke kelasnya sendiri,
 * dengan kode peserta anonim - bentuk yang sama dengan ekspor admin (PRD D-03).
 */
class ExportController extends Controller
{
    public function __construct(
        private readonly ExportService $exportService,
        private readonly GuruScope $scope,
        private readonly AuditLogger $auditLogger,
    ) {}

    public function download(Request $request, string $jenis): SymfonyResponse
    {
        abort_unless(in_array($jenis, ExportService::TYPES, true), 404);

        $teacher = $request->user();
        $classIds = $this->scope->classIds($teacher);

        abort_if($classIds === [], 403, 'Anda belum mengajar kelas mana pun.');

        $filters = [
            'class_ids' => $classIds,
            'from' => $request->string('from')->toString() ?: null,
            'to' => $request->string('to')->toString() ?: null,
        ];

        $data = $this->exportService->build($jenis, $filters);
        $csv = $this->exportService->toCsv($data);

        $this->auditLogger->record('export.download', null, [
            'jenis' => $jenis,
            'cakupan' => 'guru',
            'jumlah_baris' => count($data['rows']),
            'class_ids' => $classIds,
        ]);

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$this->exportService->filename('guru-'.$jenis).'"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }
}
