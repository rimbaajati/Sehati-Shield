<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConsentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'agreed' => ['required', 'accepted'],
            'hpv_vaccination_history' => [
                'nullable',
                'string',
                Rule::in([User::HPV_VACCINATION_PERNAH, User::HPV_VACCINATION_BELUM]),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'agreed.required' => 'Kamu perlu mencentang persetujuan terlebih dahulu untuk melanjutkan.',
            'agreed.accepted' => 'Kamu perlu mencentang persetujuan terlebih dahulu untuk melanjutkan.',
            'hpv_vaccination_history.in' => 'Pilih riwayat vaksinasi HPV: Pernah atau Belum pernah.',
        ];
    }
}
