<?php

namespace Database\Seeders;

use App\Models\Consent;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Seeder;

class ServerUserSeeder extends Seeder
{
    /**
     * Menyiapkan akun awal admin, guru, dan peserta untuk lingkungan server/produksi.
     * Jalankan secara eksplisit: php artisan db:seed --class=ServerUserSeeder --force
     */
    public function run(): void
    {
        $password = (string) (config('sehati.server_seed_password') ?: 'sehatisejiwa');

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin',
                'role' => User::ROLE_ADMIN,
                'class_id' => null,
                'email' => null,
                'password' => $password,
            ],
        );

        $teacher = User::updateOrCreate(
            ['username' => 'guru'],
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

        $peserta = User::updateOrCreate(
            ['username' => 'peserta'],
            [
                'name' => 'Peserta',
                'role' => User::ROLE_PESERTA,
                'class_id' => $schoolClass->id,
                'email' => null,
                'password' => $password,
            ],
        );

        if (! $peserta->hasRecordedConsent()) {
            Consent::create([
                'user_id' => $peserta->id,
                'text_version' => Consent::CURRENT_TEXT_VERSION,
                'parental_consent_status' => Consent::PARENTAL_BELUM_DITENTUKAN,
                'consented_at' => now(),
            ]);
        }
    }
}
