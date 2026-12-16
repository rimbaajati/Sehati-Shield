<?php

namespace Database\Seeders;

use App\Models\Consent;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Seeder;

class LocalDevSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $password = config('sehati.seed_user_password');

        if (! is_string($password) || $password === '') {
            $this->command?->warn('SEED_USER_PASSWORD belum diatur di .env; akun uji lokal dilewati.');

            return;
        }

        User::updateOrCreate(
            ['username' => 'Admin001'],
            [
                'name' => 'Admin',
                'role' => User::ROLE_ADMIN,
                'class_id' => null,
                'email' => null,
                'password' => $password,
            ],
        );

        $teacher = User::updateOrCreate(
            ['username' => 'Guru001'],
            [
                'name' => 'Guru',
                'role' => User::ROLE_GURU,
                'class_id' => null,
                'email' => null,
                'password' => $password,
            ],
        );

        $schoolClass = SchoolClass::updateOrCreate(
            ['class_code' => 'SEHATI01'],
            [
                'name' => 'Kelas VIII-A',
                'teacher_id' => $teacher->id,
            ],
        );

        $nadia = User::updateOrCreate(
            ['username' => 'Nadia048'],
            [
                'name' => 'Nadia',
                'role' => User::ROLE_PESERTA,
                'class_id' => $schoolClass->id,
                'email' => null,
                'password' => $password,
            ],
        );

        if (! $nadia->hasRecordedConsent()) {
            Consent::create([
                'user_id' => $nadia->id,
                'text_version' => Consent::CURRENT_TEXT_VERSION,
                'parental_consent_status' => Consent::PARENTAL_BELUM_DITENTUKAN,
                'consented_at' => now(),
            ]);
        }

        User::updateOrCreate(
            ['username' => 'Bima102'],
            [
                'name' => 'Bima',
                'role' => User::ROLE_PESERTA,
                'class_id' => $schoolClass->id,
                'email' => null,
                'password' => $password,
            ],
        );

        $sari = User::updateOrCreate(
            ['username' => 'Sari215'],
            [
                'name' => 'Sari',
                'role' => User::ROLE_PESERTA,
                'class_id' => null,
                'email' => null,
                'password' => $password,
            ],
        );

        if (! $sari->hasRecordedConsent()) {
            Consent::create([
                'user_id' => $sari->id,
                'text_version' => Consent::CURRENT_TEXT_VERSION,
                'parental_consent_status' => Consent::PARENTAL_BELUM_DITENTUKAN,
                'consented_at' => now(),
            ]);
        }
    }
}
