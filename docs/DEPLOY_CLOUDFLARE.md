# Panduan Deploy SEHATI di Balik Cloudflare (`tubatechno`)

Aplikasi **SEHATI** (Laravel 13 + Inertia Vue 3 + MySQL) sudah disiapkan agar berjalan aman di balik **Cloudflare** (baik **Cloudflare Tunnel `cloudflared`** maupun **Cloudflare Proxy DNS**).

## Perubahan Kesiapan Produksi yang Sudah Dipasang
- [bootstrap/app.php](../bootstrap/app.php): mengaktifkan `$middleware->trustProxies(at: '*')` agar header `X-Forwarded-Proto` dan `X-Forwarded-For` dari Cloudflare terbaca benar (status HTTPS, cookie sesi, rate limiter IP, dan redirect Inertia).
- [AppServiceProvider.php](../app/Providers/AppServiceProvider.php): memaksa skema `https://` otomatis bila `APP_URL` diawali `https://`, serta melarang perintah destruktif database saat `APP_ENV=production`.
- [.env.production.example](../.env.production.example): contoh konfigurasi produksi (`APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`).
- [scripts/deploy.sh](../scripts/deploy.sh): skrip deploy otomatis untuk server Linux.
- Font `Fredoka` & `Nunito` serta logo resmi sudah dibundel lokal ke dalam aplikasi, tanpa CDN pihak ketiga saat berjalan.

---

## Prasyarat Server / Origin
- PHP `^8.3` dengan ekstensi Laravel standar (`bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `gd`).
- Composer 2.x, Node.js 20+ (untuk `npm run build`), MySQL 8.0+.

---

## Skenario A — Cloudflare Proxy (Orange Cloud) + VPS Linux (Nginx + PHP-FPM)

1. **Kloning & siapkan `.env` di server** (mis. `/var/www/sehati-shield`):
   ```bash
   cp .env.production.example .env
   nano .env   # isi DB_DATABASE, DB_USERNAME, DB_PASSWORD, dan APP_URL=https://sehati.tubatechno.com
   php artisan key:generate
   ```
2. **Jalankan skrip deploy**:
   ```bash
   bash scripts/deploy.sh
   ```
3. **Konfigurasi Virtual Host Nginx** (wajib mengarah ke folder **`/public`**):
   ```nginx
   server {
       listen 80;
       server_name sehati.tubatechno.com;
       root /var/www/sehati-shield/public;

       add_header X-Frame-Options "SAMEORIGIN";
       add_header X-Content-Type-Options "nosniff";

       index index.php;
       charset utf-8;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location = /favicon.ico { access_log off; log_not_found off; }
       location = /robots.txt  { access_log off; log_not_found off; }

       error_page 404 /index.php;

       location ~ \.php$ {
           fastcgi_pass unix:/run/php/php8.4-fpm.sock;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
           include fastcgi_params;
       }

       location ~ /\.(?!well-known).* {
           deny all;
       }
   }
   ```
   *(Jika origin memakai HTTPS Origin CA Cloudflare di port 443, gunakan mode SSL **Full (strict)** di dashboard Cloudflare.)*

---

## Skenario B — Cloudflare Tunnel (`cloudflared`) dari Laragon / Server Lokal

1. **Pastikan build produksi aktif dan Vite dev server mati**:
   - Jalankan `npm run build`
   - Pastikan berkas `public/hot` **tidak ada** (kalau masih ada, pengunjung publik akan mengalami layar putih karena browser mencoba mengakses `http://[::1]:5173`).
   - Pastikan symlink `public/storage` terhubung (`php artisan storage:link`).
2. **Periksa `DocumentRoot` Laragon** (jika diarahkan lewat Nginx/Apache Laragon, bukan `php artisan serve`):
   - `DocumentRoot` wajib mengarah ke **`D:/laragon/www/sehati-shield/public`**, **bukan** root folder proyek.
   - Atau jalankan proses produksi lokal atau `cloudflared` mengarah ke port web server yang root-nya `public/`.
3. **Sesuaikan `.env` untuk domain publik**:
   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://sehati.tubatechno.com
   SESSION_SECURE_COOKIE=true
   ```
   Lalu jalankan:
   ```bash
   php artisan migrate --force
   php artisan db:seed --class=ContentSeeder --force
   php artisan optimize:clear
   php artisan optimize
   ```
4. **Aturan di Cloudflare Zero Trust -> Tunnels**:
   - Public Hostname: subdomain (mis. `sehati`) + domain `tubatechno...`
   - Service: `http://127.0.0.1:80` (atau port Apache/Nginx Laragon yang mengarah ke `sehati-shield/public`; jika pakai `Host` header vhost, isi **HTTP Host Header** di bagian *Additional application settings -> HTTP Settings* dengan `sehati-shield.test`).

---

## Pengaturan Wajib di Dashboard Cloudflare
1. **SSL/TLS Overview:**
   - Gunakan **Full (strict)** (dengan Origin Certificate di VPS) atau **Full** / **Cloudflare Tunnel**.
   - **Hindari mode `Flexible`** karena Laravel mengarahkan ke HTTPS saat `APP_URL=https://...` dan bisa menyebabkan *redirect loop*.
2. **Caching -> Cache Rules:**
   - **Jangan** mengaktifkan *Cache Everything* untuk seluruh rute. Halaman HTML/Inertia (`/masuk`, `/beranda`, `/pretest`, `/tts`, `/admin`, `/guru`) dinamis per sesi pengguna dan membawa token CSRF.
   - Aset statis di `/build/*` dan `/storage/images/*` aman di-cache.

---

## Akun Admin Produksi (Penting)
`LocalDevSeeder` hanya berjalan saat `APP_ENV=local`. Di lingkungan produksi (`APP_ENV=production`):
- Buat akun admin atau guru secara eksplisit lewat `php artisan tinker`:
  ```php
  App\Models\User::create([
      'name' => 'Admin SEHATI',
      'username' => 'adminsehati',
      'role' => 'admin',
      'password' => 'GantiDenganSandiKuatMin12Karakter',
  ]);
  ```
- Untuk mereset sandi pengguna yang lupa (tanpa email), gunakan:
  ```bash
  php artisan sehati:reset-password <username>
  ```
- Periksa kesehatan aplikasi setelah deploy melalui endpoint **`/up`** (HTTP 200).
