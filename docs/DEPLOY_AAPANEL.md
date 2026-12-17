# Deploy SEHATI ke aaPanel

Panduan langkah demi langkah untuk memasang aplikasi ini di VPS yang dikelola **aaPanel**.
Ditulis khusus untuk proyek ini (Laravel 13 · PHP 8.3+ · MySQL · Node untuk build aset).

> **Ringkasan singkat:** SEHATI butuh PHP 8.3+, MySQL 8, dan Node 20+ **hanya saat build**.
> Document root **wajib** diarahkan ke folder `public/`, bukan ke root proyek.

---

## 0. Yang harus disiapkan

| Kebutuhan | Versi | Catatan |
| --- | --- | --- |
| aaPanel | terbaru | Ubuntu 22.04 / Debian 12 disarankan |
| PHP | **8.3 atau 8.4** | `composer.json` mensyaratkan `^8.3` |
| MySQL | 8.0 | Skema memakai `enum`, foreign key, dan index unik komposit |
| Node.js | 20+ | Hanya untuk `npm run build`; tidak perlu di server produksi |
| Composer | 2.x | Tersedia di aaPanel lewat App Store → Composer |

Ekstensi PHP yang wajib aktif (aaPanel → App Store → PHP → Settings → Install extension):
`fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `curl`.

**Hapus fungsi berbahaya** (PHP → Settings → Disable functions), pastikan tidak memblokir:
`proc_open`, `proc_close`, `proc_get_status` — Composer membutuhkannya saat `composer install`.

---

## 1. Buat Website di aaPanel

1. **Website → Add site**
   - Domain: `sehati.domainanda.com` (atau IP)
   - PHP version: **8.3**
   - Database: **MySQL**, buat sekalian → catat nama DB, user, dan password
2. Setelah situs dibuat, buka **Website → nama situs → Site directory**
   - **Run directory** diubah ke: `/www/wwwroot/sehati.domainanda.com/public`
   - Ini krusial. Kalau salah, folder `app/`, `.env`, dan `database/` bisa diunduh publik.

> Jika aaPanel menolak karena folder `public` belum ada, buat dulu foldernya (`mkdir public`) atau
> ubah setelah kode terpasang pada langkah 2.

---

## 2. Unggah kode

### Opsi A — Git (disarankan)

Terminal aaPanel:

```bash
cd /www/wwwroot/sehati.domainanda.com
rm -rf ./*
git clone https://github.com/USERNAMA/sehati-shield.git .
```

### Opsi B — Arsip ZIP

Upload `.zip` lewat File Manager, extract ke folder situs, lalu pastikan struktur:

```text
/www/wwwroot/sehati.domainanda.com/
├── app/           bootstrap/       composer.json
├── config/        database/        public/   <-- document root
├── resources/     routes/          storage/
└── vendor/  (dibuat oleh composer install)
```

**Jangan** mengunggah folder `node_modules/` dan `vendor/` dari Windows — keduanya dibuat ulang di server.

---

## 3. Install dependensi PHP

```bash
cd /www/wwwroot/sehati.domainanda.com
composer install --no-dev --optimize-autoloader --no-interaction
```

Jika memori VPS kecil (1 GB), tambahkan swap atau jalankan:

```bash
COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader
```

---

## 4. Konfigurasi `.env`

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` (File Manager atau `nano .env`). Nilai **wajib** berbeda dari contoh:

```dotenv
APP_NAME=SEHATI
APP_ENV=production
APP_DEBUG=false
APP_URL=https://sehati.domainanda.com

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sehati
DB_USERNAME=sehati_user
DB_PASSWORD=passwordKuatDariAaPanel

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

LOG_CHANNEL=stack
LOG_LEVEL=warning

MAIL_MAILER=log

# Hanya dipakai seeder akun uji lokal; biarkan kosong di produksi
SEED_USER_PASSWORD=
```

> **Jangan** menjalankan `LocalDevSeeder` di produksi. Seeder itu membuat akun
> `admin`/`guru`/`nadia` dengan kata sandi yang sama dan hanya berjalan saat `APP_ENV=local`.
> Karena `APP_ENV=production`, seeder tersebut otomatis dilewati.

---

## 5. Migrasi database & isi konten

```bash
php artisan migrate --force
php artisan db:seed --class=ContentSeeder --force
```

`ContentSeeder` wajib dijalankan sekali: ia mengisi 5 modul, 23 butir self-efficacy,
20 kata TTS (4 per modul, tervalidasi `CrosswordLayout`), dan kartu fakta.

---

## 6. Build aset frontend

Aset **sudah ikut ter-commit** di `public/build`, jadi langkah ini opsional bila Anda
tidak mengubah tampilan. Untuk build di server:

```bash
# Install Node 20+ bila belum ada (aaPanel → App Store → Node.js Version Manager)
npm ci
npm run build
```

Plugin Wayfinder akan **dilewati otomatis** bila PHP tidak ada di mesin build
(lihat `vite.config.ts`). Di server ini PHP ada, jadi berkas rute ikut di-regenerate.

---

## 7. Permission & symlink storage

```bash
chown -R www:www storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
php artisan storage:link
```

`storage:link` membuat `public/storage` → `storage/app/public`. Tanpa ini,
**gambar Beranda tidak muncul** (`sehati-klinik.jpg`, `sehati-belajar.jpg`, `sehati-sehat.jpg`
disajikan lewat `/storage/images/...`).

> Saat upload ZIP dari Windows, symlink `public/storage` tidak ikut tersalin.
> Jalankan perintah di atas untuk membuatnya ulang.

---

## 8. Optimasi produksi

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

Setiap kali mengubah `.env` atau rute, bersihkan dulu:

```bash
php artisan optimize:clear
```

---

## 9. HTTPS

**Website → nama situs → SSL → Let's Encrypt**, centang domain, Apply.
Aktifkan **Force HTTPS**. Ini wajib — PRD D-04 mensyaratkan seluruh lalu lintas HTTPS
karena data kesehatan dan data anak.

---

## 10. Nginx (bila tidak memakai konfigurasi bawaan aaPanel)

aaPanel menulis konfigurasi Nginx otomatis. Pastikan inti berikut ada:

```nginx
server {
    listen 80;
    server_name sehati.domainanda.com;
    root /www/wwwroot/sehati.domainanda.com/public;   # WAJIB ke /public
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/tmp/php-cgi-83.sock;       # sesuaikan versi PHP
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_param HTTPS on;
    }

    location ~ /\.(?!well-known).* { deny all; }       # blokir .env, .git
}
```

---

## 11. Checklist verifikasi setelah deploy

| Cek | Cara | Harapan |
| --- | --- | --- |
| Landing page | Buka domain | Halaman Welcome tampil |
| HTTPS | Klik ikon gembok | Sertifikat valid, HTTP dialihkan |
| `.env` tidak publik | Buka `/.env` | **403/404**, bukan isi file |
| Pendaftaran | `/daftar` | Bisa daftar, dapat username acak |
| Persetujuan | Setelah daftar | Diarahkan ke `/persetujuan` |
| Gambar Beranda | Login peserta | Gambar kartun muncul |
| TTS per modul | `/tts` | Daftar 5 kuis modul tampil |
| Panel admin | Login akun admin | `/admin` terbuka |
| Log error | `storage/logs/laravel.log` | Tidak ada error baru |

---

## 12. Membuat akun admin/guru pertama (produksi)

Seeder lokal tidak berjalan di produksi. Buat lewat Tinker:

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'Admin',
    'username' => 'admin',
    'role' => \App\Models\User::ROLE_ADMIN,
    'password' => bcrypt('KataSandiKuat123'),
]);
```

Reset kata sandi pengguna (tanpa email), sesuai PRD A-07:

```bash
php artisan sehati:reset-password admin
```

> Perintah `sehati:progres` dan `sehati:reset` **menolak berjalan** karena
> `APP_ENV=production`. Itu disengaja.

---

## 13. Backup

aaPanel → **Cron → Add Task**:

- **Database**: backup harian `sehati`, simpan 7 hari terakhir (PRD D-08).
- **Directory**: backup `/www/wwwroot/sehati.domainanda.com/storage` dan `.env`.
- **File `.env`**: simpan salinan di tempat aman di luar server.

---

## 14. Troubleshooting

| Gejala | Penyebab umum | Solusi |
| --- | --- | --- |
| 403 Forbidden di semua halaman | Document root masih ke root proyek | Ubah ke `/public` |
| 500 setelah `config:cache` | `.env` salah / `APP_KEY` kosong | `php artisan optimize:clear`, cek `.env` |
| `could not find driver` | `pdo_mysql` tidak aktif | Aktifkan ekstensi di aaPanel |
| Gambar Beranda 404 | `public/storage` symlink tidak ada | `php artisan storage:link` |
| `Permission denied` saat tulis log | Owner `storage` bukan `www` | `chown -R www:www storage bootstrap/cache` |
| Aset CSS/JS 404 | `public/build` tidak terunggah | Jalankan `npm run build` atau unggah folder `public/build` |
| Build aset gagal: `php: not found` | Node dijalankan di mesin tanpa PHP | Sudah ditangani; plugin Wayfinder dilewati otomatis |
| Rute 404 setelah tambah controller | Wayfinder tidak di-regenerate | `php artisan wayfinder:generate --with-form`, commit, deploy ulang |

---

## 15. Alur update aplikasi

```bash
cd /www/wwwroot/sehati.domainanda.com
php artisan down --secret="token-sementara"

git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
npm ci && npm run build      # bila ada perubahan tampilan
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache

php artisan up
```
