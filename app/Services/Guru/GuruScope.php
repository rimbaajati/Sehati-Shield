<?php

namespace App\Services\Guru;

use App\Models\SchoolClass;
use App\Models\User;

/**
 * Batas data guru: hanya kelas yang ia ajar (PRD D-03).
 * Semua query halaman guru WAJIB melewati kelas ini — tidak ada akses lintas kelas.
 */
class GuruScope
{
    /**
     * @return list<int>
     */
    public function classIds(User $teacher): array
    {
        return SchoolClass::query()
            ->where('teacher_id', $teacher->id)
            ->orderBy('name')
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->pipe(fn ($ids): array => array_values($ids->all()));
    }

    public function ownsClass(User $teacher, SchoolClass $class): bool
    {
        return (int) $class->teacher_id === (int) $teacher->id;
    }

    /**
     * Peserta hanya boleh dibuka bila kelasnya diajar oleh guru ini.
     */
    public function ownsParticipant(User $teacher, User $participant): bool
    {
        if (! $participant->isParticipant() || $participant->class_id === null) {
            return false;
        }

        return in_array((int) $participant->class_id, $this->classIds($teacher), true);
    }

    /**
     * Filter siap pakai untuk AdminMetricsService / ExportService.
     *
     * @return array{class_ids: list<int>}
     */
    public function filters(User $teacher): array
    {
        return ['class_ids' => $this->classIds($teacher)];
    }
}
