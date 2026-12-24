<?php

namespace App\Http\Requests\Admin;

use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            Setting::KEY_MODULES_SEQUENTIAL => ['required', 'boolean'],
            Setting::KEY_TTS_HINT_LIMIT => ['required', 'integer', 'min:0', 'max:20'],
            Setting::KEY_TTS_PASSING_PERCENT => ['required', 'integer', 'min:1', 'max:100'],
            Setting::KEY_TTS_MODULE_DURATION_SECONDS => ['nullable', 'integer', 'min:30', 'max:3600'],
            Setting::KEY_POSTTEST_MIN_DAYS => ['nullable', 'integer', 'min:0', 'max:30'],
            Setting::KEY_POSTTEST_OPEN_AT => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'modules_sequential.required' => 'Pengaturan kunci modul wajib dipilih.',
            'tts_hint_limit.required' => 'Batas hint TTS wajib diisi.',
            'tts_hint_limit.integer' => 'Batas hint TTS harus berupa angka.',
            'tts_hint_limit.min' => 'Batas hint TTS minimal 0.',
            'tts_hint_limit.max' => 'Batas hint TTS maksimal 20.',
            'tts_module_duration_seconds.integer' => 'Durasi kuis TTS harus berupa angka.',
            'tts_module_duration_seconds.min' => 'Durasi kuis TTS minimal 30 detik.',
            'tts_module_duration_seconds.max' => 'Durasi kuis TTS maksimal 3600 detik.',
            'posttest_min_days.integer' => 'Jeda hari posttest harus berupa angka.',
            'posttest_min_days.min' => 'Jeda hari posttest minimal 0 hari.',
            'posttest_min_days.max' => 'Jeda hari posttest maksimal 30 hari.',
            'posttest_open_at.date' => 'Tanggal buka posttest tidak valid.',
        ];
    }
}
