<?php

namespace App\Services\Journey;

readonly class JourneyStatus
{
    /**
     * @param  list<JourneyStep>  $steps
     * @param  list<ModuleJourneyItem>  $modules
     */
    public function __construct(
        public array $steps,
        public array $modules,
        public int $progressPercent,
        public bool $pretestTerkirim,
        public bool $posttestTerkirim,
        public bool $semuaModulSelesai,
        public bool $crosswordSelesai,
    ) {}

    public function step(string $key): ?JourneyStep
    {
        foreach ($this->steps as $step) {
            if ($step->key === $key) {
                return $step;
            }
        }

        return null;
    }

    public function module(int $number): ?ModuleJourneyItem
    {
        foreach ($this->modules as $module) {
            if ($module->number === $number) {
                return $module;
            }
        }

        return null;
    }

    /**
     * @return array{
     *     steps: list<array<string, mixed>>,
     *     modules: list<array<string, mixed>>,
     *     progressPercent: int,
     *     pretestTerkirim: bool,
     *     posttestTerkirim: bool,
     *     semuaModulSelesai: bool,
     *     crosswordSelesai: bool
     * }
     */
    public function toArray(): array
    {
        return [
            'steps' => array_map(fn (JourneyStep $step) => $step->toArray(), $this->steps),
            'modules' => array_map(fn (ModuleJourneyItem $module) => $module->toArray(), $this->modules),
            'progressPercent' => $this->progressPercent,
            'pretestTerkirim' => $this->pretestTerkirim,
            'posttestTerkirim' => $this->posttestTerkirim,
            'semuaModulSelesai' => $this->semuaModulSelesai,
            'crosswordSelesai' => $this->crosswordSelesai,
        ];
    }

    /**
     * Ringkasan ringan untuk dibagikan di seluruh halaman Inertia.
     *
     * @return array{
     *     progressPercent: int,
     *     pretestTerkirim: bool,
     *     posttestTerkirim: bool,
     *     semuaModulSelesai: bool,
     *     crosswordSelesai: bool
     * }
     */
    public function toSummaryArray(): array
    {
        return [
            'progressPercent' => $this->progressPercent,
            'pretestTerkirim' => $this->pretestTerkirim,
            'posttestTerkirim' => $this->posttestTerkirim,
            'semuaModulSelesai' => $this->semuaModulSelesai,
            'crosswordSelesai' => $this->crosswordSelesai,
        ];
    }
}
