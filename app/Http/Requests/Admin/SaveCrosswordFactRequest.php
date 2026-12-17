<?php

namespace App\Http\Requests\Admin;

use App\Models\CrosswordFact;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCrosswordFactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'teks' => trim((string) $this->input('teks', '')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var CrosswordFact|null $fact */
        $fact = $this->route('fact');

        return [
            'urutan' => [
                'required',
                'integer',
                'min:1',
                'max:100',
                Rule::unique('crossword_facts', 'urutan')->ignore($fact?->id),
            ],
            'teks' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'urutan.required' => 'Nomor urutan fakta wajib diisi.',
            'urutan.unique' => 'Nomor urutan fakta sudah digunakan.',
            'teks.required' => 'Teks fakta edukatif wajib diisi.',
        ];
    }
}
