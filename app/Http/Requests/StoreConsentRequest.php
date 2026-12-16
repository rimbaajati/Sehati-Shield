<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConsentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'agreed' => ['required', 'accepted'],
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
        ];
    }
}
