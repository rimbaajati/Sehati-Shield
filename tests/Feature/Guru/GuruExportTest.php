<?php

use App\Models\AuditLog;
use App\Models\SchoolClass;
use App\Models\User;

/**
 * @return list<list<string>>
 */
function parseGuruCsv(string $content): array
{
    $content = preg_replace('/^\xEF\xBB\xBF/', '', $content) ?? $content;
    $lines = preg_split('/\r\n|\n/', trim($content)) ?: [];

    return array_map(fn (string $line) => str_getcsv($line, ',', '"', '\\'), $lines);
}

test('teacher export only contains students from their own classes', function () {
    $teacher = User::factory()->guru()->create();
    $other = User::factory()->guru()->create();

    $ownClass = SchoolClass::factory()->create(['teacher_id' => $teacher->id, 'name' => 'Kelas Saya']);
    $otherClass = SchoolClass::factory()->create(['teacher_id' => $other->id, 'name' => 'Kelas Lain']);

    User::factory()->create(['class_id' => $ownClass->id, 'username' => 'milikSaya']);
    User::factory()->create(['class_id' => $otherClass->id, 'username' => 'milikOrang']);

    $response = $this->actingAs($teacher)->get('/guru/ekspor/peserta');

    $response->assertOk();
    $csv = $response->getContent();

    // Header + 1 peserta.
    expect(parseGuruCsv($csv))->toHaveCount(2)
        // Anonim: tidak ada identitas apa pun.
        ->and($csv)->not->toContain('milikSaya')
        ->and($csv)->not->toContain('milikOrang')
        ->and($csv)->not->toContain('Kelas Lain');
});

test('teacher export is audited with its scope', function () {
    $teacher = User::factory()->guru()->create();
    $class = SchoolClass::factory()->create(['teacher_id' => $teacher->id]);
    User::factory()->create(['class_id' => $class->id]);

    $this->actingAs($teacher)->get('/guru/ekspor/peserta')->assertOk();

    $log = AuditLog::query()->where('action', 'export.download')->latest('id')->first();

    expect($log)->not->toBeNull()
        ->and($log->context['cakupan'])->toBe('guru')
        ->and($log->context['class_ids'])->toBe([$class->id]);
});

test('teacher without classes cannot export', function () {
    $teacher = User::factory()->guru()->create();

    $this->actingAs($teacher)->get('/guru/ekspor/peserta')->assertForbidden();
});

test('teacher cannot download an export type reserved for admins', function () {
    $teacher = User::factory()->guru()->create();
    SchoolClass::factory()->create(['teacher_id' => $teacher->id]);

    $this->actingAs($teacher)->get('/guru/ekspor/butir')->assertNotFound();
});
