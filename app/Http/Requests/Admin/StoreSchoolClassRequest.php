<?php

namespace App\Http\Requests\Admin;

use App\Models\SchoolClass;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSchoolClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('class_code')) {
            $this->merge([
                'class_code' => SchoolClass::normalizeCodeInput((string) $this->input('class_code')) ?? '',
            ]);
        }

        if ($this->has('name')) {
            $this->merge([
                'name' => trim((string) $this->input('name')),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'class_code' => [
                'required', 'string', 'min:1', 'max:32', 'regex:/^[A-Z0-9-]+$/',
                Rule::unique('classes', 'class_code')->ignore($this->route('class')),
            ],
            'teacher_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'guru')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama kelas wajib diisi.',
            'name.max' => 'Nama kelas maksimal 100 karakter.',
            'class_code.required' => 'Kode kelas wajib diisi.',
            'class_code.regex' => 'Kode kelas hanya boleh berisi huruf, angka, dan tanda hubung.',
            'class_code.unique' => 'Kode kelas sudah dipakai kelas lain.',
            'class_code.min' => 'Kode kelas minimal 1 karakter.',
            'teacher_id.required' => 'Pilih guru pemilik kelas.',
            'teacher_id.exists' => 'Guru pemilik tidak ditemukan atau bukan berperan guru.',
        ];
    }
}
