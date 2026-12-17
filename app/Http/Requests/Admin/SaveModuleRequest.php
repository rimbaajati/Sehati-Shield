<?php

namespace App\Http\Requests\Admin;

use App\Models\Module;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim((string) $this->input('title', '')),
            'description' => $this->input('description') !== null
                ? trim((string) $this->input('description'))
                : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Module|null $module */
        $module = $this->route('module');

        return [
            'module_number' => [
                'required',
                'integer',
                'min:1',
                'max:50',
                Rule::unique('modules', 'module_number')->ignore($module?->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'estimated_minutes' => ['required', 'integer', 'min:1', 'max:120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'module_number.required' => 'Nomor modul wajib diisi.',
            'module_number.unique' => 'Nomor modul sudah dipakai.',
            'title.required' => 'Judul modul wajib diisi.',
            'estimated_minutes.required' => 'Estimasi durasi wajib diisi.',
        ];
    }
}
