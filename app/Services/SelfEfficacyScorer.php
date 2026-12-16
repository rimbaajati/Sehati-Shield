<?php

namespace App\Services;

use App\Models\AssessmentItem;
use App\Services\Assessment\ScoreResult;
use InvalidArgumentException;

class SelfEfficacyScorer
{
    /**
     * Menghitung total skor dan rata-rata self-efficacy dari daftar butir dan jawabannya.
     *
     * Aturan skor:
     * - Skor butir normal = nilai jawaban.
     * - Skor butir is_reverse = (scale_min + scale_max) - nilai jawaban.
     * - Total = jumlah skor seluruh butir.
     * - Rata-rata = total / jumlah butir, dibulatkan 2 desimal.
     *
     * @param  iterable<AssessmentItem>  $items
     * @param  array<int, int>  $answers  Peta item_number => nilai jawaban
     */
    public function score(iterable $items, array $answers): ScoreResult
    {
        $totalScore = 0;
        $itemCount = 0;

        foreach ($items as $item) {
            $itemNumber = $item->item_number;

            if (! array_key_exists($itemNumber, $answers)) {
                throw new InvalidArgumentException("Jawaban untuk butir {$itemNumber} belum tersedia.");
            }

            $rawValue = (int) $answers[$itemNumber];
            $min = $item->scale_min;
            $max = $item->scale_max;

            if ($rawValue < $min || $rawValue > $max) {
                throw new InvalidArgumentException(
                    "Nilai {$rawValue} untuk butir {$itemNumber} berada di luar rentang {$min}-{$max}.",
                );
            }

            $itemScore = $item->is_reverse
                ? ($min + $max) - $rawValue
                : $rawValue;

            $totalScore += $itemScore;
            $itemCount++;
        }

        if ($itemCount === 0) {
            throw new InvalidArgumentException('Minimal satu butir asesmen diperlukan untuk menghitung skor.');
        }

        return new ScoreResult(
            totalScore: $totalScore,
            averageScore: round($totalScore / $itemCount, 2),
            itemCount: $itemCount,
        );
    }
}
