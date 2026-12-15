#!/usr/bin/env bash
# Deploy MARTA CARE SYSTEM di server Linux. Jalankan dari root repo:
#   bash deploy/deploy.sh
# Prasyarat: PHP 8.3+, Composer 2, Node 20+, MySQL 8, .env produksi sudah terisi (lihat .env.production.example).
set -euo pipefail

cd "$(dirname "$0")/.."

echo "==> Tarik kode terbaru"
git pull --ff-only

echo "==> Dependensi PHP (produksi, tanpa dev)"
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> Dependensi JS & build aset"
npm ci
npm run build

echo "==> Migrasi database"
php artisan migrate --force

echo "==> Aset Filament & optimasi"
php artisan filament:assets
php artisan optimize

echo "==> Restart antrean (queue worker)"
php artisan queue:restart || true

echo "Deploy selesai. Verifikasi: buka APP_URL, /admin, dan /lapangan."
