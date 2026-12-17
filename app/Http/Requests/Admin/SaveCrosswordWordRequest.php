<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SaveCrosswordWordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'answer' => strtoupper(trim((string) $this->input('answer', ''))),
            'clue' => trim((string) $this->input('clue', '')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'module_number' => ['required', 'integer', 'min:1', 'max:5'],
            'direction' => ['required', 'in:mendatar,menurun'],
            'answer' => ['required', 'string', 'min:2', 'max:15', 'regex:/^[A-Z]+$/'],
            'clue' => ['required', 'string', 'max:500'],
            'row' => ['required', 'integer', 'min:0', 'max:17'],
            'col' => ['required', 'integer', 'min:0', 'max:14'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'module_number.required' => 'Pilih modul untuk kata TTS.',
            'direction.in' => 'Arah harus mendatar atau menurun.',
            'answer.required' => 'Kata jawaban wajib diisi.',
            'answer.regex' => 'Kata jawaban TTS hanya boleh berisi huruf A-Z tanpa spasi.',
            'clue.required' => 'Petunjuk (clue) wajib diisi.',
            'row.required' => 'Posisi baris wajib diisi.',
            'col.required' => 'Posisi kolom wajib diisi.',
        ];
    }
}
