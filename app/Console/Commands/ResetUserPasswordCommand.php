<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ResetUserPasswordCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sehati:reset-password
        {username : Username pengguna yang kata sandinya akan direset}
        {password? : Kata sandi baru (minimal 8 karakter); jika kosong akan diminta secara interaktif}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mereset kata sandi pengguna berdasarkan username (pemulihan oleh guru/admin tanpa email)';

    public function handle(): int
    {
        $username = trim((string) $this->argument('username'));

        $user = User::query()
            ->whereRaw('LOWER(username) = ?', [Str::lower($username)])
            ->first();

        if (! $user) {
            $this->error("Pengguna dengan username \"{$username}\" tidak ditemukan.");

            return self::FAILURE;
        }

        $password = $this->argument('password');
        if (! is_string($password) || $password === '') {
            $password = (string) $this->secret('Masukkan kata sandi baru (minimal 8 karakter)');
        }

        if (mb_strlen($password) < 8) {
            $this->error('Kata sandi baru harus minimal 8 karakter.');

            return self::FAILURE;
        }

        $user->forceFill([
            'password' => $password,
        ])->save();

        $this->info("Kata sandi untuk username \"{$user->username}\" berhasil diperbarui.");

        return self::SUCCESS;
    }
}
