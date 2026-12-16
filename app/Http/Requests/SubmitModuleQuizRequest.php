<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitModuleQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->isParticipant();
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'answers' => ['required', 'array', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'answers.required' => 'Silakan jawab seluruh soal kuis sebelum mengirim.',
            'answers.array' => 'Format jawaban kuis tidak valid.',
            'answers.min' => 'Silakan jawab seluruh soal kuis sebelum mengirim.',
        ];
    }
}
