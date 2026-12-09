#!/bin/sh

set -e

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs

# Give PHP-FPM's www-data user ownership of writable directories
chown -R www-data:www-data storage bootstrap/cache

# Grant owner and group read/write permissions
chmod -R 775 storage bootstrap/cache

if ! grep -q '^APP_KEY=' .env || [ -z "$(sed -n 's/^APP_KEY=//p' .env)" ]; then
    php artisan key:generate --force
fi

exec "$@"