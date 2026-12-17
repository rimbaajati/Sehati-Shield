<?php

namespace App\Http\Requests;

use App\Services\CrosswordService;
use App\Services\JourneyService;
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

                $routeNo = $this->route('no');
                $moduleNumber = $routeNo === null ? 0 : (int) $routeNo;

                if ($routeNo !== null && ($moduleNumber < 1 || $moduleNumber > JourneyService::TOTAL_MODULES)) {
                    $validator->errors()->add('cell', 'Modul TTS tidak dikenali.');

                    return;
                }

                if (! $crosswordService->layout($moduleNumber)->hasCellKey($cellKey)) {
                    $validator->errors()->add(
                        'cell',
                        'Kotak yang dipilih tidak termasuk sel aktif TTS.',
                    );
                }
            },
        ];
    }
}
