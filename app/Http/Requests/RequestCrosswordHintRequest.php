<?php

namespace App\Http\Requests;

use App\Services\CrosswordService;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RequestCrosswordHintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isParticipant() ?? false;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'cell' => ['required', 'string', 'max:16'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cell.required' => 'Pilih kotak yang ingin diberi hint terlebih dahulu.',
            'cell.string' => 'Koordinat kotak tidak valid.',
        ];
    }

    /**
     * @return list<Closure(Validator): void>
     */
    public function after(CrosswordService $crosswordService): array
    {
        return [
            function (Validator $validator) use ($crosswordService): void {
                $cellKey = $this->input('cell');
                if (! is_string($cellKey)) {
                    return;
                }

                if (! $crosswordService->layout()->hasCellKey($cellKey)) {
                    $validator->errors()->add(
                        'cell',
                        'Kotak yang dipilih tidak termasuk sel aktif TTS.',
                    );
                }
            },
        ];
    }
}
