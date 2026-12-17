<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\AssessmentItem;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use stdClass;

class AssessmentService
{
    public function __construct(
        private readonly SelfEfficacyScorer $scorer,
    ) {}

    /**
     * Mengambil data halaman asesmen untuk GET tanpa membuat baris draft di basis data.
     *
     * @return array{
     *     kind: 'pretest'|'posttest',
     *     items: list<array{item_number: int, statement: string, order: int}>,
     *     scale: array{min: int, max: int, labels: list<string>},
     *     answers: stdClass,
     *     status: string,
     *     firstUnansweredIndex: int
     * }
     */
    public function getPageData(User $user, string $type): array
    {
        $items = AssessmentItem::query()
            ->orderBy('item_number')
            ->get();

        $assessment = Assessment::query()
            ->where('user_id', $user->id)
            ->where('type', $type)
            ->with('answers')
            ->first();

        $answersMap = [];
        if ($assessment !== null) {
            foreach ($assessment->answers as $answer) {
                $answersMap[(string) $answer->item_number] = (int) $answer->value;
            }
        }

        $firstUnansweredIndex = $items->count();
        $formattedItems = [];

        foreach ($items as $index => $item) {
            $formattedItems[] = [
                'item_number' => $item->item_number,
                'statement' => $item->statement,
                'order' => $index + 1,
            ];

            if (
                $firstUnansweredIndex === $items->count()
                && ! array_key_exists((string) $item->item_number, $answersMap)
            ) {
                $firstUnansweredIndex = $index;
            }
        }

        $firstItem = $items->first();
        $defaultScale = AssessmentItem::defaultScale();
        $scale = $firstItem !== null
            ? [
                'min' => $firstItem->scale_min,
                'max' => $firstItem->scale_max,
                'labels' => $firstItem->scale_labels,
            ]
            : $defaultScale;

        $answersObject = new stdClass;
        foreach ($answersMap as $key => $val) {
            $answersObject->{$key} = $val;
        }

        return [
            'kind' => $type === 'post' ? 'posttest' : 'pretest',
            'items' => $formattedItems,
            'scale' => $scale,
            'answers' => $answersObject,
            'status' => $assessment !== null ? $assessment->status : 'new',
            'firstUnansweredIndex' => $firstUnansweredIndex,
        ];
    }

    /**
     * Menyimpan satu jawaban butir secara upsert dan membuat draft secara malas pada jawaban pertama.
     *
     * @return array{saved: bool, answered_count: int, total_items: int}
     */
    public function saveAnswer(User $user, string $type, int $itemNumber, int $value): array
    {
        $item = AssessmentItem::query()
            ->where('item_number', $itemNumber)
            ->first();

        if ($item === null) {
            throw ValidationException::withMessages([
                'item_number' => 'Butir pernyataan tidak ditemukan.',
            ]);
        }

        if ($value < $item->scale_min || $value > $item->scale_max) {
            throw ValidationException::withMessages([
                'value' => "Nilai jawaban harus di antara {$item->scale_min} sampai {$item->scale_max}.",
            ]);
        }

        return DB::transaction(function () use ($user, $type, $itemNumber, $value): array {
            $assessment = Assessment::query()
                ->where('user_id', $user->id)
                ->where('type', $type)
                ->lockForUpdate()
                ->first();

            if ($assessment === null) {
                $assessment = Assessment::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'type' => $type,
                    ],
                    [
                        'instrument_version' => Setting::str(
                            Setting::KEY_INSTRUMENT_VERSION,
                            (string) config('sehati.instrument_version', 'lismidiati-2022-v1'),
                        ),
                        'status' => 'draft',
                    ],
                );

                $assessment = Assessment::query()
                    ->whereKey($assessment->id)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            if ($assessment->status === 'submitted') {
                abort(403, 'Asesmen sudah dikirim dan tidak dapat diubah.');
            }

            AssessmentAnswer::updateOrCreate(
                [
                    'assessment_id' => $assessment->id,
                    'item_number' => $itemNumber,
                ],
                [
                    'value' => $value,
                ],
            );

            return [
                'saved' => true,
                'answered_count' => $assessment->answers()->count(),
                'total_items' => AssessmentItem::query()->count(),
            ];
        });
    }

    /**
     * Mengirimkan asesmen di dalam transaksi dengan penguncian baris dan menghitung skor via SelfEfficacyScorer.
     */
    public function submit(User $user, string $type): Assessment
    {
        return DB::transaction(function () use ($user, $type): Assessment {
            $assessment = Assessment::query()
                ->where('user_id', $user->id)
                ->where('type', $type)
                ->lockForUpdate()
                ->first();

            if ($assessment === null) {
                throw ValidationException::withMessages([
                    'answers' => 'Silakan jawab seluruh pernyataan sebelum mengirim.',
                ]);
            }

            if ($assessment->status === 'submitted') {
                abort(403, 'Asesmen sudah dikirim dan tidak dapat dikirim ulang.');
            }

            $items = AssessmentItem::query()
                ->orderBy('item_number')
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'answers' => 'Butir asesmen belum tersedia.',
                ]);
            }

            $answersMap = $assessment->answers()
                ->pluck('value', 'item_number')
                ->map(fn ($value) => (int) $value)
                ->all();

            foreach ($items as $item) {
                if (! array_key_exists($item->item_number, $answersMap)) {
                    throw ValidationException::withMessages([
                        'answers' => 'Masih ada pernyataan yang belum dijawab. Lengkapi semua butir sebelum mengirim.',
                    ]);
                }
            }

            $scoreResult = $this->scorer->score($items, $answersMap);

            $assessment->forceFill([
                'status' => 'submitted',
                'total_score' => $scoreResult->totalScore,
                'average_score' => $scoreResult->averageScore,
                'submitted_at' => now(),
            ])->save();

            return $assessment;
        });
    }

    public function isSubmitted(User $user, string $type): bool
    {
        return Assessment::query()
            ->where('user_id', $user->id)
            ->where('type', $type)
            ->where('status', 'submitted')
            ->exists();
    }
}
