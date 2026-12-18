<?php

namespace App\Http\Requests;

use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    use ProfileValidationRules;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('name')) {
            $this->merge([
                'name' => preg_replace('/\s+/', ' ', trim((string) $this->input('name'))) ?? '',
            ]);
        }

        if ($this->has('class_code')) {
            $trimmedCode = trim((string) $this->input('class_code'));
            $this->merge([
                'class_code' => $trimmedCode !== '' ? Str::upper($trimmedCode) : null,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...$this->profileRules(),
            'hpv_vaccination_history' => [
                'nullable',
                'string',
                Rule::in([User::HPV_VACCINATION_PERNAH, User::HPV_VACCINATION_BELUM]),
            ],
            'class_code' => ['nullable', 'string', 'max:32', 'exists:classes,class_code'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.regex' => 'Nama panggilan hanya boleh berisi huruf, angka, dan spasi.',
            'name.min' => 'Nama panggilan minimal 2 karakter.',
            'name.max' => 'Nama panggilan maksimal 24 karakter.',
            'hpv_vaccination_history.in' => 'Pilih riwayat vaksinasi HPV: Pernah atau Belum pernah.',
            'class_code.exists' => 'Kode kelas tidak ditemukan. Periksa kembali dari guru Anda.',
        ];
    }
}
