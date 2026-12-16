<?php

namespace App\Services\Guru;

use App\Models\SchoolClass;
use App\Models\User;
use App\Services\Admin\AdminMetricsService;

/**
 * Angka dasbor guru diturunkan dari perhitungan yang sama dengan panel admin,
 * tetapi SELALU dibatasi ke kelas milik guru tersebut.
 */
class GuruMetricsService
{
    public function __construct(
        private readonly AdminMetricsService $metrics,
        private readonly GuruScope $scope,
    ) {}

    /**
     * @return list<SchoolClass>
     */
    public function classes(User $teacher): array
    {
        return SchoolClass::query()
            ->where('teacher_id', $teacher->id)
            ->withCount('students')
            ->orderBy('name')
            ->get()
            ->pipe(fn ($classes): array => array_values($classes->all()));
    }

    /**
     * @param  array{from?: string|null, to?: string|null}  $range
     * @return array<string, int>
     */
    public function overview(User $teacher, array $range = []): array
    {
        return $this->metrics->overview([...$this->scope->filters($teacher), ...$range]);
    }

    /**
     * @param  array{from?: string|null, to?: string|null}  $range
     * @return list<array{key: string, label: string, jumlah: int, persen: float}>
     */
    public function funnel(User $teacher, array $range = []): array
    {
        return $this->metrics->funnel([...$this->scope->filters($teacher), ...$range]);
    }

    /**
     * @param  array{from?: string|null, to?: string|null}  $range
     * @return array{pretestRata: float|null, posttestRata: float|null, selisihRata: float|null, jumlahPasangan: int}
     */
    public function selfEfficacy(User $teacher, array $range = []): array
    {
        return $this->metrics->selfEfficacy([...$this->scope->filters($teacher), ...$range]);
    }

    /**
     * @param  array{from?: string|null, to?: string|null}  $range
     * @return list<array<string, mixed>>
     */
    public function perClass(User $teacher, array $range = []): array
    {
        return $this->metrics->perClass([...$this->scope->filters($teacher), ...$range]);
    }

    /**
     * @param  array{from?: string|null, to?: string|null}  $range
     * @return list<array<string, mixed>>
     */
    public function perModule(User $teacher, array $range = []): array
    {
        return $this->metrics->perModule([...$this->scope->filters($teacher), ...$range]);
    }

    /**
     * @param  array{from?: string|null, to?: string|null}  $range
     * @return array{selesai: int, rata_hint: float, pernah_ungkap: int}
     */
    public function crosswordStats(User $teacher, array $range = []): array
    {
        return $this->metrics->crosswordStats([...$this->scope->filters($teacher), ...$range]);
    }
}
