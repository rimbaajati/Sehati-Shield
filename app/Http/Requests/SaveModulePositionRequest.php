<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveModulePositionRequest extends FormRequest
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
            'card_number' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'card_number.required' => 'Nomor kartu wajib dikirim.',
            'card_number.integer' => 'Nomor kartu harus berupa bilangan bulat.',
            'card_number.min' => 'Nomor kartu minimal 1.',
        ];
    }
}
