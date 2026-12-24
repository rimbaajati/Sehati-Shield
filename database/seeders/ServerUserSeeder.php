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

        foreach ([
            ['class_code' => 'KELAS7', 'name' => 'Kelas VII'],
            ['class_code' => 'KELAS8', 'name' => 'Kelas VIII'],
            ['class_code' => 'KELAS9', 'name' => 'Kelas IX'],
        ] as $gradeClass) {
            SchoolClass::updateOrCreate(
                ['class_code' => $gradeClass['class_code']],
                [
                    'name' => $gradeClass['name'],
                    'teacher_id' => $teacher->id,
                ],
            );
        }

        foreach ([
            ['username' => 'peserta', 'name' => 'Peserta'],
            ['username' => 'nadia', 'name' => 'Nadia'],
        ] as $account) {
            $participant = User::updateOrCreate(
                ['username' => $account['username']],
                [
                    'name' => $account['name'],
                    'role' => User::ROLE_PESERTA,
                    'class_id' => $schoolClass->id,
                    'email' => null,
                    'password' => $password,
                ],
            );

            if (! $participant->hasRecordedConsent()) {
                Consent::create([
                    'user_id' => $participant->id,
                    'text_version' => Consent::CURRENT_TEXT_VERSION,
                    'parental_consent_status' => Consent::PARENTAL_BELUM_DITENTUKAN,
                    'consented_at' => now(),
                ]);
            }
        }
    }
}
