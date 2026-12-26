<?php

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\AuditLog;
use App\Models\Consent;
use App\Models\GameProgress;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\Admin\ExportService;

/**
 * Membaca CSV hasil unduhan (dengan BOM) menjadi array baris.
 *
 * @return list<list<string>>
 */
function parseCsv(string $content): array
{
    $content = preg_replace('/^\xEF\xBB\xBF/', '', $content) ?? $content;
    $lines = preg_split('/\r\n|\n/', trim($content)) ?: [];

    return array_map(fn (string $line) => str_getcsv($line, ',', '"', '\\'), $lines);
}

test('participant export never contains identifying columns', function () {
    $admin = User::factory()->admin()->create();
    $class = SchoolClass::factory()->create(['name' => 'Kelas Rahasia', 'class_code' => 'RAHASIA01']);
    $participant = User::factory()->create([
        'username' => 'nadiaRahasia', 'name' => 'NadiaRahasia', 'class_id' => $class->id,
    ]);
    Assessment::factory()->create(['user_id' => $participant->id, 'type' => 'pre', 'status' => 'submitted', 'total_score' => 70, 'average_score' => 3.0]);

    $response = $this->actingAs($admin)->get('/admin/ekspor/peserta');

    $response->assertOk();

    $csv = $response->getContent();
    $rows = parseCsv($csv);

    // Header wajib sesuai skema rencana.
    expect($rows[0])->toBe([
        'kode_peserta', 'kelas', 'consent_tercatat', 'consent_versi_teks', 'parental_status',
        'pretest_total', 'pretest_rata', 'pretest_waktu',
        'posttest_total', 'posttest_rata', 'posttest_waktu',
        'selisih_total', 'modul_selesai', 'tts_selesai', 'dibuat_pada',
    ]);

    // Tidak ada identitas apa pun di seluruh berkas.
    expect($csv)->not->toContain('nadiaRahasia')
        ->and($csv)->not->toContain('NadiaRahasia')
        ->and($csv)->not->toContain('RAHASIA01');

    // Baris memakai kode anonim.
    expect($rows[1][0])->toBe('P-'.str_pad((string) $participant->id, 4, '0', STR_PAD_LEFT));
});

test('every export type is downloadable and audited', function () {
    $admin = User::factory()->admin()->create();
    $participant = User::factory()->create();

    $assessment = Assessment::factory()->create(['user_id' => $participant->id, 'type' => 'pre', 'status' => 'submitted', 'total_score' => 70, 'average_score' => 3.0]);
    AssessmentAnswer::factory()->create(['assessment_id' => $assessment->id, 'item_number' => 1, 'value' => 3]);
    QuizAttempt::factory()->create(['user_id' => $participant->id, 'module_number' => 1]);
    GameProgress::factory()->create(['user_id' => $participant->id, 'game_type' => 'crossword']);
    SchoolClass::factory()->create(['teacher_id' => User::factory()->guru()->create()->id]);

    foreach (ExportService::TYPES as $type) {
        $response = $this->actingAs($admin)->get("/admin/ekspor/{$type}");
        $response->assertOk();

        $csv = $response->getContent();
        expect(parseCsv($csv))->not->toBeEmpty();

        expect(AuditLog::query()
            ->where('action', 'export.download')
            ->where('context->jenis', $type)
            ->exists())->toBeTrue();
    }
});

test('unknown export type returns 404', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get('/admin/ekspor/rahasia')->assertNotFound();
});

test('butir export is in long format and respects instrument version', function () {
    $admin = User::factory()->admin()->create();
    $participant = User::factory()->create();

    $assessment = Assessment::factory()->create([
        'user_id' => $participant->id, 'type' => 'pre', 'status' => 'submitted',
        'instrument_version' => 'lismidiati-2022-v1',
    ]);

    AssessmentAnswer::factory()->create(['assessment_id' => $assessment->id, 'item_number' => 1, 'value' => 4]);
    AssessmentAnswer::factory()->create(['assessment_id' => $assessment->id, 'item_number' => 2, 'value' => 5]);

    $response = $this->actingAs($admin)->get('/admin/ekspor/butir');
    $rows = parseCsv($response->getContent());

    expect($rows[0])->toBe(['kode_peserta', 'jenis_asesmen', 'versi_instrumen', 'nomor_butir', 'nilai'])
        ->and($rows)->toHaveCount(3)
        ->and($rows[1][2])->toBe('lismidiati-2022-v1')
        ->and($rows[1][3])->toBe('1')
        ->and($rows[1][4])->toBe('4');
});

test('export filters by class and records the filter in the audit log', function () {
    $admin = User::factory()->admin()->create();
    $class = SchoolClass::factory()->create(['teacher_id' => User::factory()->guru()->create()->id]);
    User::factory()->create(['class_id' => $class->id]);
    User::factory()->create();

    $response = $this->actingAs($admin)->get("/admin/ekspor/peserta?class_id={$class->id}");
    $rows = parseCsv($response->getContent());

    // header + 1 peserta pada kelas tersebut
    expect($rows)->toHaveCount(2);

    $log = AuditLog::query()->where('action', 'export.download')->latest('id')->first();

    expect($log->context['filter']['class_id'])->toBe($class->id)
        ->and($log->context['jumlah_baris'])->toBe(1);
});

test('admin can download anonymized research summary report in Word docx format', function () {
    $admin = User::factory()->admin()->create();
    $guru = User::factory()->guru()->create(['username' => 'GuruRahasia']);
    $class = SchoolClass::factory()->create(['teacher_id' => $guru->id, 'name' => 'Kelas VIII-A', 'class_code' => 'KODE-RAHASIA']);
    $student = User::factory()->create([
        'class_id' => $class->id,
        'username' => 'SiswiRahasia01',
        'name' => 'NamaPanggilanRahasia',
        'hpv_vaccination_history' => 'pernah',
    ]);
    Consent::factory()->create(['user_id' => $student->id]);
    Assessment::factory()->create([
        'user_id' => $student->id,
        'type' => 'pre',
        'status' => 'submitted',
        'total_score' => 70,
        'average_score' => 3.04,
        'submitted_at' => now(),
    ]);

    // Guru dan peserta ditolak 403
    $this->actingAs($guru)->get('/admin/ekspor-word')->assertForbidden();
    $this->actingAs($student)->get('/admin/ekspor-word')->assertForbidden();

    $response = $this->actingAs($admin)->get("/admin/ekspor-word?class_id={$class->id}");
    $response->assertOk();
    expect($response->headers->get('content-type'))
        ->toContain('application/vnd.openxmlformats-officedocument.wordprocessingml.document');

    $tmp = tempnam(sys_get_temp_dir(), 'test_docx_');
    file_put_contents($tmp, $response->getContent());

    $zip = new ZipArchive;
    $opened = $zip->open($tmp);
    expect($opened)->toBeTrue();
    $documentXml = $zip->getFromName('word/document.xml');
    $hasMediaLogo = false;
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $entryName = $zip->getNameIndex($i);
        if (is_string($entryName) && str_starts_with($entryName, 'word/media/')) {
            $hasMediaLogo = true;
            break;
        }
    }
    $zip->close();
    @unlink($tmp);

    $expectedCode = 'P-'.str_pad((string) $student->id, 4, '0', STR_PAD_LEFT);
    expect($hasMediaLogo)->toBeTrue()
        ->and($documentXml)->toBeString()
        ->and($documentXml)->toContain('LAPORAN RINGKASAN HASIL PENELITIAN SEHATI')
        ->and($documentXml)->toContain('Universitas Muhammadiyah PKU Surakarta')
        ->and($documentXml)->toContain('Nadia Anjilni Putri')
        ->and($documentXml)->toContain('1202306048')
        ->and($documentXml)->toContain('Ns. Nurul Istiqomah, S.Kep., M.Kep')
        ->and($documentXml)->toContain('Ns. Heni Purwaningsih, S.Kep., M.Kep')
        ->and($documentXml)->toContain('Dr. Ns. Sri Mintarsih, M.Kes')
        ->and($documentXml)->toContain($expectedCode)
        ->and($documentXml)->not->toContain('SiswiRahasia01')
        ->and($documentXml)->not->toContain('NamaPanggilanRahasia')
        ->and($documentXml)->not->toContain('GuruRahasia')
        ->and($documentXml)->not->toContain('KODE-RAHASIA');

    $log = AuditLog::query()->where('action', 'export.word_download')->latest('id')->first();
    expect($log)->not->toBeNull()
        ->and($log->context['format'])->toBe('docx')
        ->and($log->context['jumlah_responden'])->toBe(1);
});
