#!/usr/bin/env bash
set -euo pipefail

# Skrip deploy produksi untuk SEHATI (Linux VPS / server origin di balik Cloudflare)

echo "==> Pastikan file hot Vite dev tidak ikut aktif di produksi"
rm -f public/hot

echo "==> Instal dependensi PHP produksi"
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

echo "==> Bangun aset frontend produksi (termasuk font Fredoka & Nunito lokal)"
npm ci
npm run build

echo "==> Pastikan symlink storage tersedia"
if [ ! -L public/storage ]; then
    php artisan storage:link
fi

echo "==> Jalankan migrasi & seeder konten resmi"
php artisan migrate --force
php artisan db:seed --class=ContentSeeder --force

echo "==> Segarkan cache konfigurasi, rute, dan tampilan"
php artisan optimize:clear
php artisan optimize
php artisan queue:restart || true

echo "==> Deploy selesai. Cek health endpoint: /up"
