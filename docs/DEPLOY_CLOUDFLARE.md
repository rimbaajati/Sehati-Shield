# Deploy ke Cloudflare Pages - Catatan Teknis

## Masalah yang pernah terjadi

Build di Cloudflare gagal dengan:

```text
[plugin @laravel/vite-plugin-wayfinder]
RolldownError: Error generating types: Command failed: php artisan wayfinder:generate --with-form
/bin/sh: 1: php: not found
```

Image build Cloudflare Pages hanya menyediakan Node (terlihat dari log: `npm@10.9.2, nodejs@24.22.1`),
tidak ada PHP. Plugin Wayfinder memanggil `php artisan wayfinder:generate` saat build,
sehingga build gagal sebelum aset sempat dibuat.

## Perbaikan yang diterapkan

1. **Plugin Wayfinder dilewati bila PHP tidak ada** (`vite.config.ts`).
   Deteksi memakai `php -v`; tersedia juga `SKIP_WAYFINDER=1` dan `WAYFINDER_FORCE=1`.
2. **Hasil generate ikut di-commit.** `resources/js/actions`, `resources/js/routes`, dan
   `resources/js/wayfinder` dihapus dari `.gitignore`. Sebelumnya ketiganya di-ignore,
   sehingga build tanpa PHP tidak punya berkas untuk di-import.

> Setiap kali ada rute/controller/aksi baru, jalankan `php artisan wayfinder:generate --with-form`
> di mesin lokal lalu commit hasilnya. Bila lupa, build Cloudflare tetap sukses tetapi frontend
> memakai berkas rute yang lama.

## Penting: Cloudflare Pages BUKAN host Laravel

Cloudflare Pages hanya menyajikan berkas statis. Aplikasi ini adalah **Laravel + Inertia + MySQL**,
sehingga Pages **tidak menjalankan PHP, MySQL, session, maupun `routes/web.php`**.
Build yang sukses hanya menghasilkan aset di `public/build`.

| Opsi | Keterangan |
| --- | --- |
| **Laravel utuh di VPS/hosting PHP** (rekomendasi PRD §9) | Seluruh fitur berjalan: auth, progres, TTS, panel admin, guru. |
| **Cloudflare Workers + PHP** | Menjalankan Laravel, tetapi butuh database eksternal dan konfigurasi khusus. |
| **Pages hanya frontend statis** | Tidak bisa dipakai apa adanya karena Inertia membutuhkan server Laravel. |

Skema `sehati` memakai MySQL; konfigurasi itu tidak tersedia di lingkungan Pages.

## Akun Awal di Server (`ServerUserSeeder`)

Untuk menyiapkan akun `admin`, `guru`, dan `peserta` di server (`APP_ENV=production`), jalankan:

```bash
php artisan db:seed --class=ServerUserSeeder --force
```

Seeder ini membuat/memperbarui akun `admin`, `guru` (beserta kelas `SEHATI01`), dan `peserta` (dengan consent tercatat) memakai kata sandi `SERVER_SEED_PASSWORD` (default `sehatisejiwa`). Disarankan segera mengganti kata sandi admin/guru setelah masuk pertama kali.
