#!/bin/sh
set -e

cd /var/www/html

# Make sure the storage folders exist (the storage volume may be new/empty)
mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs bootstrap/cache

if [ "$1" = "php-fpm" ]; then
    # ---- Main app container ----
    if [ -z "$APP_KEY" ]; then
        echo "WARNING: APP_KEY is empty. Generate one with:"
        echo "  docker compose run --rm app php artisan key:generate --show"
    fi

    if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
        echo "Running migrations..."
        su-exec www-data php artisan migrate --force
    fi

    # Cache config/routes/views for speed (re-done on every container start)
    su-exec www-data php artisan optimize || echo "WARNING: php artisan optimize failed, continuing without cache"

    chown -R www-data:www-data storage bootstrap/cache
    exec "$@"
fi

# ---- Any other command (queue worker, artisan, etc.) runs as www-data ----
chown -R www-data:www-data storage bootstrap/cache
exec su-exec www-data "$@"
