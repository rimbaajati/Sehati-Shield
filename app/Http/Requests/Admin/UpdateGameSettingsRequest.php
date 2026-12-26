<?php

namespace App\Http\Requests\Admin;

use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGameSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            Setting::KEY_TTS_MODULE_DURATION_SECONDS => ['required', 'integer', 'min:30', 'max:3600'],
            Setting::KEY_TTS_FULL_DURATION_SECONDS => ['required', 'integer', 'min:60', 'max:3600'],
            Setting::KEY_TTS_HINT_LIMIT => ['required', 'integer', 'min:0', 'max:20'],
            Setting::KEY_TTS_PASSING_PERCENT => ['required', 'integer', 'min:1', 'max:100'],
            Setting::KEY_GAME_CROSSWORD_FULL_ENABLED => ['required', 'boolean'],
            Setting::KEY_GAME_MYTH_FACT_ENABLED => ['required', 'boolean'],
            Setting::KEY_GAME_MEMORY_MATCH_ENABLED => ['required', 'boolean'],
            Setting::KEY_GAME_HEALTHY_SHIELD_ENABLED => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tts_module_duration_seconds.required' => 'Durasi kuis TTS modul wajib diisi.',
            'tts_module_duration_seconds.min' => 'Durasi kuis TTS modul minimal 30 detik.',
            'tts_module_duration_seconds.max' => 'Durasi kuis TTS modul maksimal 3600 detik.',
            'tts_full_duration_seconds.required' => 'Durasi Crossword 20 soal wajib diisi.',
            'tts_full_duration_seconds.min' => 'Durasi Crossword 20 soal minimal 60 detik.',
            'tts_full_duration_seconds.max' => 'Durasi Crossword 20 soal maksimal 3600 detik.',
            'tts_hint_limit.required' => 'Batas hint TTS wajib diisi.',
            'tts_passing_percent.required' => 'Ambang lulus TTS wajib diisi.',
        ];
    }
}
