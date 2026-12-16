<?php

namespace App\Services\Journey;

readonly class StepAccessDecision
{
    public function __construct(
        public bool $allowed,
        public ?string $redirectRoute = null,
        public ?string $reason = null,
        public int $statusCode = 200,
    ) {}
}
