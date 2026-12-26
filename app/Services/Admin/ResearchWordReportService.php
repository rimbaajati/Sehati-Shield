<?php

namespace App\Services\Admin;

use App\Models\SchoolClass;
use PhpOffice\PhpWord\Element\Section;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\TblWidth;

/**
 * Penyusun laporan ringkasan hasil penelitian SEHATI dalam format Microsoft Word (.docx).
 * Seluruh data responden teranonimkan (kode P-0001), tanpa username atau nama panggilan.
 */
class ResearchWordReportService
{
    private const TABLE_STYLE_NAME = 'SehatiReportTable';

    public function __construct(
        private readonly AdminMetricsService $metrics,
        private readonly ExportService $exportService,
    ) {}

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return array{content: string, filename: string, respondentCount: int}
     */
    public function generate(array $filters = []): array
    {
        Settings::setOutputEscapingEnabled(true);

        $phpWord = new PhpWord;
        $phpWord->setDefaultFontName('Calibri');
        $phpWord->setDefaultFontSize(10);

        $phpWord->addTableStyle(
            self::TABLE_STYLE_NAME,
            [
                'borderSize' => 6,
                'borderColor' => 'D1D5DB',
                'cellMargin' => 80,
                'alignment' => Jc::CENTER,
                'unit' => TblWidth::TWIP,
            ],
            [
                'bgColor' => 'FCE7F3',
            ],
        );

        $section = $phpWord->addSection([
            'paperSize' => 'A4',
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1000,
            'marginRight' => 1000,
        ]);

        $footer = $section->addFooter();
        $footer->addPreserveText(
            'SEHATI · Laporan Ringkasan Penelitian (Teranonimkan) — Halaman {PAGE} dari {NUMPAGES}',
            ['size' => 8, 'color' => '6B7280'],
            ['alignment' => Jc::RIGHT],
        );

        $logoPath = storage_path('app/public/images/Logo Keperawatan UMPKU.png');
        if (is_file($logoPath)) {
            $section->addImage($logoPath, [
                'width' => 150,
                'height' => 60,
                'alignment' => Jc::LEFT,
            ]);
            $section->addTextBreak(1);
        }

        $section->addText(
            'LAPORAN RINGKASAN HASIL PENELITIAN SEHATI',
            ['bold' => true, 'size' => 15, 'color' => '9D174D'],
            ['spaceAfter' => 60],
        );
        $institution = (string) config('sehati.institution', 'Universitas Muhammadiyah PKU Surakarta');
        $rawResearcher = config('sehati.researcher', []);
        $researcherLabel = '';
        if (is_array($rawResearcher) && isset($rawResearcher['name']) && is_string($rawResearcher['name'])) {
            $nim = isset($rawResearcher['nim']) && is_string($rawResearcher['nim']) && $rawResearcher['nim'] !== ''
                ? " (NIM {$rawResearcher['nim']})"
                : '';
            $researcherLabel = $rawResearcher['name'].$nim;
        }
        $rawExaminers = config('sehati.examiners', []);
        $examinerRows = [];
        if (is_array($rawExaminers)) {
            foreach ($rawExaminers as $item) {
                if (is_array($item) && isset($item['role'], $item['name']) && is_string($item['role']) && is_string($item['name'])) {
                    $examinerRows[] = [$item['role'], $item['name']];
                }
            }
        }

        $section->addText(
            "Edukasi Pencegahan Kanker Serviks pada Remaja · {$institution}",
            ['italic' => true, 'size' => 11, 'color' => '4B5563'],
            ['spaceAfter' => 140],
        );

        $classLabel = 'Semua kelas';
        if (! empty($filters['class_id'])) {
            $className = SchoolClass::query()->whereKey($filters['class_id'])->value('name');
            $classLabel = is_string($className) ? $className : 'Kelas #'.$filters['class_id'];
        }

        $dateLabel = match (true) {
            ! empty($filters['from']) && ! empty($filters['to']) => "{$filters['from']} s.d. {$filters['to']}",
            ! empty($filters['from']) => "Mulai {$filters['from']}",
            ! empty($filters['to']) => "Sampai {$filters['to']}",
            default => 'Semua waktu',
        };

        $infoRows = [
            ['Instansi', $institution],
            ...($researcherLabel !== '' ? [['Peneliti', $researcherLabel]] : []),
            ...$examinerRows,
            ['Tanggal Cetak', now()->timezone('Asia/Jakarta')->format('Y-m-d H:i').' WIB'],
            ['Filter Periode', $dateLabel],
            ['Filter Kelas', $classLabel],
            ['Kerahasiaan Data', 'Seluruh peserta menggunakan kode anonim (contoh: P-0001); tanpa username/nama panggilan.'],
        ];

        $this->addTable(
            $section,
            ['Informasi Laporan', 'Keterangan'],
            $infoRows,
            [3200, 6200],
        );

        // 1. Ringkasan Kepesertaan & Funnel
        $overview = $this->metrics->overview($filters);
        $funnel = $this->metrics->funnel($filters);

        $this->addHeading($section, '1. Ringkasan Kepesertaan & Progres Perjalanan Belajar');
        $this->addTable(
            $section,
            ['Indikator', 'Jumlah'],
            [
                ['Total Peserta Terdaftar', (string) $overview['totalPeserta']],
                ['Peserta Menyetujui Data (Consent)', (string) $overview['pesertaConsent']],
                ['Peserta Belum Menyetujui Data', (string) $overview['pesertaBelumConsent']],
                ['Pretest Terkirim', (string) $overview['pretestTerkirim']],
                ['Posttest Terkirim', (string) $overview['posttestTerkirim']],
                ['TTS Modul Selesai (Total Entri)', (string) $overview['crosswordSelesai']],
                ['Peserta Selesai Penuh (Semua Langkah)', (string) $overview['pesertaSelesaiPenuh']],
            ],
            [6200, 3200],
        );

        $section->addTextBreak(1);

        $funnelRows = array_map(
            static fn (array $item): array => [
                $item['label'],
                (string) $item['jumlah'],
                $item['persen'].'%',
            ],
            $funnel,
        );
        $this->addTable(
            $section,
            ['Tahapan Funnel (Dari Peserta Consent)', 'Jumlah', 'Persentase'],
            $funnelRows,
            [5200, 2100, 2100],
        );

        // 2. Self-Efficacy
        $selfEfficacy = $this->metrics->selfEfficacy($filters);
        $efficacyDist = $this->metrics->efficacyDistribution($filters);

        $this->addHeading($section, '2. Hasil Pengukuran Self-Efficacy (Pretest vs Posttest)');
        $this->addTable(
            $section,
            ['Metrik Self-Efficacy', 'Nilai'],
            [
                ['Rata-rata Total Skor Pretest', $this->formatNumber($selfEfficacy['pretestRata'])],
                ['Rata-rata Total Skor Posttest', $this->formatNumber($selfEfficacy['posttestRata'])],
                ['Selisih Rata-rata Pasangan (Post - Pre)', $this->formatNumber($selfEfficacy['selisihRata'])],
                ['Jumlah Pasangan Lengkap (Pretest & Posttest)', (string) $selfEfficacy['jumlahPasangan']],
                ['Kategori Pretest Rendah (< 72,9)', (string) $efficacyDist['pretest']['rendah']],
                ['Kategori Pretest Tinggi (>= 72,9)', (string) $efficacyDist['pretest']['tinggi']],
                ['Kategori Posttest Rendah (< 72,9)', (string) $efficacyDist['posttest']['rendah']],
                ['Kategori Posttest Tinggi (>= 72,9)', (string) $efficacyDist['posttest']['tinggi']],
            ],
            [6200, 3200],
        );

        // 3. Rekap per Modul & TTS
        $perModule = $this->metrics->perModule($filters);
        $crossword = $this->metrics->crosswordStats($filters);

        $this->addHeading($section, '3. Rekap Kuis Modul & Teka-Teki Silang (TTS)');
        $moduleRows = array_map(
            fn (array $row): array => [
                'Modul '.(string) $row['modul'],
                (string) $row['selesai'],
                $this->formatNumber($row['rata_percobaan_pertama']),
                $this->formatNumber($row['rata_terbaik']),
            ],
            $perModule,
        );
        $this->addTable(
            $section,
            ['Modul', 'Peserta Selesai', 'Rata Skor Percobaan Pertama', 'Rata Skor Terbaik'],
            $moduleRows,
            [2200, 2200, 2600, 2400],
        );

        $section->addTextBreak(1);
        $this->addTable(
            $section,
            ['Statistik Teka-Teki Silang (TTS)', 'Nilai'],
            [
                ['Peserta Menyelesaikan TTS Modul', (string) $crossword['selesai']],
                ['Rata-rata Penggunaan Hint per Papan', $this->formatNumber($crossword['rata_hint'])],
                ['Total Kejadian Tampilkan Jawaban', (string) $crossword['pernah_ungkap']],
            ],
            [6200, 3200],
        );

        // 4. Rekap per Kelas
        $perClass = $this->metrics->perClass($filters);
        $this->addHeading($section, '4. Rekap Agregat per Kelas');
        if ($perClass === []) {
            $section->addText('Belum ada data kelas pada filter yang dipilih.', ['italic' => true, 'color' => '6B7280']);
        } else {
            $classRows = array_map(
                fn (array $row): array => [
                    (string) $row['nama_kelas'],
                    (string) $row['jumlah_peserta'],
                    (string) $row['pretest'],
                    (string) $row['posttest'],
                    $this->formatNumber($row['pretest_rata']),
                    $this->formatNumber($row['posttest_rata']),
                    $this->formatNumber($row['selisih_rata']),
                ],
                $perClass,
            );
            $this->addTable(
                $section,
                ['Kelas', 'Peserta', 'Pretest', 'Posttest', 'Rata Pre', 'Rata Post', 'Selisih'],
                $classRows,
                [2400, 1100, 1100, 1100, 1250, 1250, 1200],
            );
        }

        // 5. Lampiran Data Responden Anonim
        $responden = $this->exportService->responden($filters);
        $this->addHeading($section, '5. Lampiran Data Responden Anonim');
        if ($responden['rows'] === []) {
            $section->addText('Belum ada data responden pada filter yang dipilih.', ['italic' => true, 'color' => '6B7280']);
        } else {
            $respondenRows = array_map(
                fn (array $row): array => [
                    (string) ($row[0] ?? '-'),
                    $this->formatVaksin((string) ($row[2] ?? '')),
                    $row[3] !== null ? (string) $row[3].' ('.(string) ($row[4] ?? '-').')' : '-',
                    $row[5] !== null ? (string) $row[5].' ('.(string) ($row[6] ?? '-').')' : '-',
                    $row[7] !== null ? (string) $row[7].' hari' : '-',
                    (string) ($row[8] ?? 0).'/20',
                ],
                $responden['rows'],
            );
            $this->addTable(
                $section,
                ['Kode', 'Vaksin HPV', 'Pretest', 'Posttest', 'Jarak Hari', 'TTS 20 Soal'],
                $respondenRows,
                [1200, 1600, 2000, 2000, 1300, 1300],
            );
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'sehati_word_');
        if ($tempPath === false) {
            throw new \RuntimeException('Gagal membuat berkas sementara laporan Word.');
        }

        $docxPath = $tempPath.'.docx';
        @unlink($tempPath);

        try {
            $writer = IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($docxPath);
            $content = file_get_contents($docxPath);
            if ($content === false) {
                throw new \RuntimeException('Gagal membaca berkas laporan Word.');
            }
        } finally {
            @unlink($docxPath);
        }

        return [
            'content' => $content,
            'filename' => 'sehati-laporan-penelitian-'.now()->format('Ymd-His').'.docx',
            'respondentCount' => count($responden['rows']),
        ];
    }

    private function addHeading(Section $section, string $title): void
    {
        $section->addTextBreak(1);
        $section->addText(
            $title,
            ['bold' => true, 'size' => 12, 'color' => '9D174D'],
            ['spaceAfter' => 100, 'keepNext' => true],
        );
    }

    /**
     * @param  list<string>  $headers
     * @param  list<list<string>>  $rows
     * @param  list<int>  $colWidths
     */
    private function addTable(Section $section, array $headers, array $rows, array $colWidths): void
    {
        $table = $section->addTable(self::TABLE_STYLE_NAME);
        $table->setWidth(9400);

        $headerRow = $table->addRow();
        foreach ($headers as $idx => $heading) {
            $cell = $headerRow->addCell($colWidths[$idx] ?? 1500, ['bgColor' => 'FCE7F3']);
            $cell->addText($heading, ['bold' => true, 'size' => 9, 'color' => '831843']);
        }

        foreach ($rows as $row) {
            $dataRow = $table->addRow();
            foreach ($row as $idx => $value) {
                $cell = $dataRow->addCell($colWidths[$idx] ?? 1500);
                $cell->addText($value, ['size' => 9, 'color' => '1F2937']);
            }
        }
    }

    private function formatNumber(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return is_numeric($value)
            ? number_format((float) $value, 2, ',', '.')
            : (string) $value;
    }

    private function formatVaksin(string $raw): string
    {
        return match ($raw) {
            'pernah' => 'Pernah',
            'belum_pernah' => 'Belum pernah',
            default => '-',
        };
    }
}
