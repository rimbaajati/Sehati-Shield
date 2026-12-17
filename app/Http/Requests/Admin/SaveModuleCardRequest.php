<?php

namespace App\Http\Requests\Admin;

use App\Models\Module;
use App\Models\ModuleCard;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveModuleCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $rawPoints = $this->input('key_points');
        $points = [];

        if (is_string($rawPoints)) {
            $points = preg_split('/\r\n|\r|\n/', $rawPoints) ?: [];
        } elseif (is_array($rawPoints)) {
            $points = $rawPoints;
        }

        $cleanPoints = array_values(array_filter(
            array_map(static fn (mixed $v): string => trim((string) $v), $points),
            static fn (string $v): bool => $v !== '',
        ));

        $this->merge([
            'title' => trim((string) $this->input('title', '')),
            'body' => trim((string) $this->input('body', '')),
            'key_points' => $cleanPoints,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var ModuleCard|null $card */
        $card = $this->route('card');
        /** @var Module|null $module */
        $module = $this->route('module');
        $moduleId = $card !== null ? $card->module_id : $module?->id;

        return [
            'card_number' => [
                'required',
                'integer',
                'min:1',
                'max:50',
                Rule::unique('module_cards', 'card_number')
                    ->where('module_id', $moduleId)
                    ->ignore($card?->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
            'key_points' => ['nullable', 'array', 'max:10'],
            'key_points.*' => ['required', 'string', 'max:300'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'card_number.required' => 'Nomor kartu wajib diisi.',
            'card_number.unique' => 'Nomor kartu sudah ada di modul ini.',
            'title.required' => 'Judul kartu wajib diisi.',
            'body.required' => 'Isi materi kartu wajib diisi.',
        ];
    }
}
