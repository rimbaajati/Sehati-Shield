<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user with a generated unique username.
     *
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        $normalized = [
            'name' => preg_replace('/\s+/', ' ', trim((string) ($input['name'] ?? ''))) ?? '',
            'password' => $input['password'] ?? '',
            'password_confirmation' => $input['password_confirmation'] ?? '',
            'class_code' => isset($input['class_code']) && trim((string) $input['class_code']) !== ''
                ? Str::upper(trim((string) $input['class_code']))
                : null,
        ];

        Validator::make(
            $normalized,
            [
                'name' => $this->nicknameRules(),
                'password' => $this->passwordRules(),
                'class_code' => ['nullable', 'string', 'max:32', 'exists:classes,class_code'],
            ],
            [
                'name.regex' => 'Nama panggilan hanya boleh berisi huruf, angka, dan spasi.',
                'name.min' => 'Nama panggilan minimal 2 karakter.',
                'name.max' => 'Nama panggilan maksimal 24 karakter.',
                'class_code.exists' => 'Kode kelas tidak ditemukan. Periksa kembali atau kosongkan jika tidak punya.',
            ],
        )->validate();

        $classId = null;
        if ($normalized['class_code'] !== null) {
            $classId = SchoolClass::query()
                ->where('class_code', $normalized['class_code'])
                ->value('id');
        }

        $username = $this->generateUniqueUsername($normalized['name']);

        return User::create([
            'name' => $normalized['name'],
            'username' => $username,
            'role' => User::ROLE_PESERTA,
            'class_id' => $classId,
            'email' => null,
            'password' => $normalized['password'],
        ]);
    }

    /**
     * Generate a unique username with a 3-digit random suffix, retrying on collision.
     */
    protected function generateUniqueUsername(string $nickname): string
    {
        $cleanBase = preg_replace('/[^A-Za-z0-9]/', '', $nickname) ?? '';
        if ($cleanBase === '') {
            $cleanBase = 'Peserta';
        }

        $prefix = Str::ucfirst(Str::substr($cleanBase, 0, 16));

        for ($attempt = 0; $attempt < 30; $attempt++) {
            $suffix = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
            $candidate = $prefix.$suffix;

            $exists = User::query()
                ->whereRaw('LOWER(username) = ?', [Str::lower($candidate)])
                ->exists();

            if (! $exists) {
                return $candidate;
            }
        }

        throw ValidationException::withMessages([
            'name' => ['Gagal membuat username unik saat ini. Silakan coba lagi.'],
        ]);
    }
}
