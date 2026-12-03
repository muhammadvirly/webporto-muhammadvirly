#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80/:${PORT}/g" /etc/apache2/sites-available/*.conf

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs storage/app/public bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

php artisan storage:link --force || true
php artisan filament:assets
php artisan migrate --force
php artisan db:seed --class=AdminUserSeeder --force
php artisan optimize

exec apache2-foreground
