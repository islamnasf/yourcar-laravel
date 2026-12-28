#!/bin/sh
set -e

PORT="${PORT:-8080}"
echo "Your Car — starting on port ${PORT}"

# Apache listens on Render's $PORT
sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

if [ ! -f .env ]; then
  cp .env.example .env
fi

if [ -z "${APP_KEY:-}" ]; then
  php artisan key:generate --force --no-interaction
fi

mkdir -p database storage/framework/{cache,sessions,views} storage/logs
[ -f database/database.sqlite ] || touch database/database.sqlite
chown -R www-data:www-data database storage bootstrap/cache || true

php artisan config:clear || true
php artisan migrate --force --seed --no-interaction
php artisan optimize:clear || true

exec apache2-foreground
