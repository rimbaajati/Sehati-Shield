<?php

namespace App\Concerns;

use Illuminate\Contracts\Validation\ValidationRule;

trait ProfileValidationRules
{
    /**
     * Get the validation rules used to validate user nickname updates.
     *
     * @return array<string, array<int, ValidationRule|array<mixed>|string>>
     */
    protected function profileRules(?int $userId = null): array
    {
        return [
            'name' => $this->nicknameRules(),
        ];
    }

    /**
     * Get the validation rules used to validate user nicknames.
     *
     * @return array<int, ValidationRule|array<mixed>|string>
     */
    protected function nicknameRules(): array
    {
        return [
            'required',
            'string',
            'min:2',
            'max:24',
            'regex:/^[A-Za-z0-9 ]+$/',
        ];
    }
}
