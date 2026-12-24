#!/usr/bin/env bash
set -euo pipefail

export PORT="${PORT:-10000}"

echo "Starting DatVePhim on port ${PORT}..."

# Render Nginx config with dynamic PORT
envsubst '${PORT}' < /etc/nginx/templates/default.conf.template > /etc/nginx/http.d/default.conf

# Ensure runtime writable directories exist
mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Ensure storage symlink exists for uploaded public files
php artisan storage:link || true

# Verify environment key exists in production
if [ "${APP_ENV:-production}" = "production" ] && [ -z "${APP_KEY:-}" ]; then
    echo "ERROR: APP_KEY is not set. Configure APP_KEY in Render Environment Variables."
    exit 1
fi

# Run migrations if enabled (default: true)
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    echo "Checking database connection and running migrations..."
    attempt=1
    max_attempts=10
    until php artisan migrate --force; do
        if [ "$attempt" -ge "$max_attempts" ]; then
            echo "ERROR: Migrations failed after ${max_attempts} attempts."
            exit 1
        fi
        echo "Database not ready yet (attempt ${attempt}/${max_attempts}). Retrying in 5s..."
        attempt=$((attempt + 1))
        sleep 5
    done
fi

# Cache config, routes, views and events for production performance
php artisan optimize:clear
php artisan optimize

# Start PHP-FPM in background and keep Nginx in foreground
php-fpm -D
exec nginx -g 'daemon off;'
