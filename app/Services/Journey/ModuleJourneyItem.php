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
    ) {}

    /**
     * @return array{
     *     number: int,
     *     title: string,
     *     status: string,
     *     bestQuizScore: int|null,
     *     lockedReason: string|null,
     *     href: string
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
        ];
    }
}
