<?php

namespace App\Http\Requests;

use App\Services\CrosswordService;
use App\Services\JourneyService;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SaveCrosswordEntriesRequest extends FormRequest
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
            'entries' => ['required', 'array', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'entries.required' => 'Perubahan kotak TTS wajib dikirim.',
            'entries.array' => 'Format perubahan kotak TTS tidak valid.',
            'entries.min' => 'Kirim minimal satu perubahan kotak.',
        ];
    }

    /**
     * @return list<Closure(Validator): void>
     */
    public function after(CrosswordService $crosswordService): array
    {
        return [
            function (Validator $validator) use ($crosswordService): void {
                $entries = $this->input('entries');
                if (! is_array($entries)) {
                    return;
                }

                // Papan TTS per modul memakai parameter {no} (1..5), sedangkan papan lengkap memakai rute tanpa {no} (0).
                $routeNo = $this->route('no');
                $moduleNumber = $routeNo === null ? 0 : (int) $routeNo;

                if ($routeNo !== null && ($moduleNumber < 1 || $moduleNumber > JourneyService::TOTAL_MODULES)) {
                    $validator->errors()->add('entries', 'Modul TTS tidak dikenali.');

                    return;
                }

                $layout = $crosswordService->layout($moduleNumber);
                if (count($entries) > $layout->totalCells()) {
                    $validator->errors()->add(
                        'entries',
                        'Jumlah perubahan melebihi batas sel aktif pada papan TTS.',
                    );

                    return;
                }

                foreach ($entries as $cellKey => $value) {
                    if (! is_string($cellKey) || ! $layout->hasCellKey($cellKey)) {
                        $validator->errors()->add(
                            'entries',
                            'Terdapat koordinat kotak yang bukan sel aktif TTS.',
                        );

                        return;
                    }

                    if ($value === null || $value === '') {
                        continue;
                    }

                    if (! is_string($value) || preg_match('/^[A-Za-z]$/', trim($value)) !== 1) {
                        $validator->errors()->add(
                            'entries',
                            'Setiap kotak hanya dapat diisi satu huruf A sampai Z atau dikosongkan.',
                        );

                        return;
                    }
                }
            },
        ];
    }
}
