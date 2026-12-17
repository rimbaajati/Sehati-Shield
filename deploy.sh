#!/usr/bin/env bash
#
# Deploy/refresh SEHATI di server aaPanel.
# Dijalankan DI SERVER, dari root proyek.
#
#   bash deploy.sh            # update biasa
#   bash deploy.sh --fresh    # ikut build aset frontend
#
set -euo pipefail

APP_DIR="${APP_DIR:-$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)}"
PHP_BIN="${PHP_BIN:-php}"
BUILD_ASSETS=0

for arg in "$@"; do
  case "$arg" in
    --fresh) BUILD_ASSETS=1 ;;
    *) echo "Argumen tidak dikenal: $arg" >&2; exit 1 ;;
  esac
done

cd "$APP_DIR"

echo "==> 1/8 Mode maintenance"
"$PHP_BIN" artisan down --secret="${DEPLOY_SECRET:-sehati-deploy}" || true

echo "==> 2/8 Mengambil kode terbaru"
if [ -d .git ]; then
  git pull --ff-only
else
  echo "    (bukan repo git, lewati git pull)"
fi

echo "==> 3/8 Dependensi PHP"
COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader --no-interaction

echo "==> 4/8 Migrasi database"
"$PHP_BIN" artisan migrate --force

if [ "$BUILD_ASSETS" -eq 1 ]; then
  echo "==> 5/8 Build aset frontend"
  npm ci
  npm run build
else
  echo "==> 5/8 Build aset dilewati (pakai public/build yang ada; tambahkan --fresh untuk build)"
fi

echo "==> 6/8 Permission & symlink storage"
mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
chown -R www:www storage bootstrap/cache 2>/dev/null || echo "    (chown dilewati: bukan root)"
chmod -R 775 storage bootstrap/cache
"$PHP_BIN" artisan storage:link || true

echo "==> 7/8 Cache produksi"
"$PHP_BIN" artisan optimize:clear
"$PHP_BIN" artisan config:cache
"$PHP_BIN" artisan route:cache
"$PHP_BIN" artisan view:cache

echo "==> 8/8 Selesai"
"$PHP_BIN" artisan up

echo
echo "Deploy selesai. Buka aplikasi lalu periksa storage/logs/laravel.log bila ada masalah."
