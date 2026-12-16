<?php

namespace App\Services;

use App\Models\Setting;

/**
 * Cache pengaturan per-permintaan.
 *
 * Diikat sebagai singleton "scoped" sehingga otomatis di-reset pada setiap
 * permintaan HTTP (aman untuk Octane) dan pada setiap tes, tanpa menambah
 * query pengaturan ke anggaran query halaman peserta.
 */
class SettingsStore
{
    /**
     * @var array<string, Setting>|null
     */
    private ?array $rows = null;

    public function find(string $key): ?Setting
    {
        if ($this->rows === null) {
            $this->rows = Setting::query()->get()->keyBy('key')->all();
        }

        return $this->rows[$key] ?? null;
    }

    public function forget(): void
    {
        $this->rows = null;
    }
}
