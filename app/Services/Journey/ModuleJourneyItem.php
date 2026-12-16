<?php

namespace App\Services\Journey;

readonly class ModuleJourneyItem
{
    public function __construct(
        public int $number,
        public string $title,
        public string $status,
        public ?int $bestQuizScore,
        public ?string $lockedReason,
        public string $href,
        public int $durasiBacaMenit = 1,
        public int $posisi = 1,
        public int $jumlahKartu = 0,
        public int $jumlahSoal = 0,
        public ?int $skorTerbaik = null,
        public ?int $skorPercobaanPertama = null,
    ) {}

    /**
     * @return array{
     *     number: int,
     *     title: string,
     *     status: string,
     *     bestQuizScore: int|null,
     *     lockedReason: string|null,
     *     href: string,
     *     durasiBacaMenit: int,
     *     posisi: int,
     *     jumlahKartu: int,
     *     jumlahSoal: int,
     *     skorTerbaik: int|null,
     *     skorPercobaanPertama: int|null
     * }
     */
    public function toArray(): array
    {
        return [
            'number' => $this->number,
            'title' => $this->title,
            'status' => $this->status,
            'bestQuizScore' => $this->bestQuizScore,
            'lockedReason' => $this->lockedReason,
            'href' => $this->href,
            'durasiBacaMenit' => $this->durasiBacaMenit,
            'posisi' => $this->posisi,
            'jumlahKartu' => $this->jumlahKartu,
            'jumlahSoal' => $this->jumlahSoal,
            'skorTerbaik' => $this->skorTerbaik,
            'skorPercobaanPertama' => $this->skorPercobaanPertama,
        ];
    }
}
