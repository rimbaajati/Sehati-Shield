<?php

namespace App\Http\Requests\Admin;

use App\Models\AssessmentItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveAssessmentItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'statement' => trim((string) $this->input('statement', '')),
            'is_reverse' => filter_var($this->input('is_reverse', false), FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var AssessmentItem|null $item */
        $item = $this->route('item');

        return [
            'item_number' => [
                'required',
                'integer',
                'min:1',
                'max:500',
                Rule::unique('assessment_items', 'item_number')->ignore($item?->id),
            ],
            'statement' => ['required', 'string', 'max:1000'],
            'is_reverse' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'item_number.required' => 'Nomor butir wajib diisi.',
            'item_number.unique' => 'Nomor butir kuesioner sudah ada.',
            'statement.required' => 'Teks pernyataan kuesioner wajib diisi.',
        ];
    }
}
