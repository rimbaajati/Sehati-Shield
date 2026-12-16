<?php

namespace App\Services\Journey;

readonly class JourneyStep
{
    public function __construct(
        public string $key,
        public string $label,
        public string $status,
        public ?string $lockedReason,
        public string $href,
        public string $progressText,
    ) {}

    /**
     * @return array{
     *     key: string,
     *     label: string,
     *     status: string,
     *     lockedReason: string|null,
     *     href: string,
     *     progressText: string
     * }
     */
    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'label' => $this->label,
            'status' => $this->status,
            'lockedReason' => $this->lockedReason,
            'href' => $this->href,
            'progressText' => $this->progressText,
        ];
    }
}
