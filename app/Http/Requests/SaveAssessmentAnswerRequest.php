<?php

namespace App\Http\Requests;

use App\Models\AssessmentItem;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class SaveAssessmentAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->isParticipant();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'item_number' => ['required', 'integer', 'exists:assessment_items,item_number'],
            'value' => [
                'required',
                'integer',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (is_bool($value) || (is_float($value) && floor($value) !== $value)) {
                        $fail('Nilai jawaban harus berupa bilangan bulat.');

                        return;
                    }

                    $itemNumber = $this->input('item_number');
                    $item = is_numeric($itemNumber)
                        ? AssessmentItem::query()->where('item_number', (int) $itemNumber)->first()
                        : null;

                    $scale = AssessmentItem::defaultScale();
                    $min = $item !== null ? $item->scale_min : $scale['min'];
                    $max = $item !== null ? $item->scale_max : $scale['max'];

                    $intVal = (int) $value;
                    if ($intVal < $min || $intVal > $max) {
                        $fail("Nilai jawaban harus di antara {$min} sampai {$max}.");
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'item_number.required' => 'Nomor butir wajib dikirim.',
            'item_number.integer' => 'Nomor butir tidak valid.',
            'item_number.exists' => 'Butir pernyataan tidak ditemukan.',
            'value.required' => 'Silakan pilih salah satu jawaban.',
            'value.integer' => 'Nilai jawaban harus berupa bilangan bulat.',
        ];
    }
}
