#!/usr/bin/env bash
set -e

# Render provides PORT for web services; default to 8080 for local docker run.
export PORT="${PORT:-8080}"

# Prefer Render's public URL when APP_URL is not explicitly configured.
if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${RENDER_EXTERNAL_URL}"
fi

# Generate a runtime APP_KEY if Render does not provide one.
# For stable encrypted cookies/sessions across restarts, set APP_KEY in Render.
if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="$(php -r 'echo "base64:" . base64_encode(random_bytes(32));')"
    echo "APP_KEY was not set; generated a temporary runtime key."
fi

# Keep writable Laravel directories healthy even when a platform remount changes ownership.
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

# Cache framework configuration at container startup so Render runtime env vars are included.
php artisan config:clear --no-ansi
php artisan route:clear --no-ansi
php artisan view:clear --no-ansi
php artisan config:cache --no-ansi
php artisan route:cache --no-ansi
php artisan view:cache --no-ansi

exec "$@"
