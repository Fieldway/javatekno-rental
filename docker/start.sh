#!/usr/bin/env bash
set -e

php artisan storage:link || true
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force

# Jalankan seeder awal hanya jika SEED_ON_BOOT=true di Environment Variables
if [ "${SEED_ON_BOOT:-false}" = "true" ]; then
    php artisan db:seed --class=RentalInitialSeeder --force
fi

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
