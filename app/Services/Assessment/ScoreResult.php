<?php

namespace App\Services\Assessment;

readonly class ScoreResult
{
    public function __construct(
        public int $totalScore,
        public float $averageScore,
        public int $itemCount,
    ) {}
}
