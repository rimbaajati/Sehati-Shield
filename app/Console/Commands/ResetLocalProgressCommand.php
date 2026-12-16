<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\JourneyService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ResetLocalProgressCommand extends Command
{
    protected $signature = 'sehati:reset
        {username : Username peserta yang progres belajarnya akan direset}';

    protected $description = 'Menghapus data progres belajar peserta dengan tetap mempertahankan akun dan persetujuan (khusus lingkungan local)';

    public function handle(JourneyService $journeyService): int
    {
        if (! app()->environment('local')) {
            $this->error('Perintah sehati:reset hanya boleh dijalankan pada lingkungan local (APP_ENV=local).');

            return self::FAILURE;
        }

        $username = trim((string) $this->argument('username'));

        $user = User::query()
            ->whereRaw('LOWER(username) = ?', [Str::lower($username)])
            ->first();

        if (! $user) {
            $this->error("Pengguna dengan username \"{$username}\" tidak ditemukan.");

            return self::FAILURE;
        }

        DB::transaction(function () use ($user): void {
            $user->assessments()->delete();
            $user->moduleProgress()->delete();
            $user->quizAttempts()->delete();
            $user->gameProgress()->delete();
        });

        $journey = $journeyService->forUser($user->fresh() ?? $user);

        $this->info("Progres belajar \"{$user->username}\" telah direset ({$journey->progressPercent}%). Akun dan persetujuan tetap dipertahankan.");

        return self::SUCCESS;
    }
}
