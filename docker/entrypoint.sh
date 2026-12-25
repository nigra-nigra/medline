#!/bin/sh
set -e

cd /var/www/html

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache storage/app

if [ -d /data ] && [ -w /data ]; then
    KEY_FILE=/data/app.key
else
    KEY_FILE=/var/www/html/storage/app/app.key
fi

if [ -z "${APP_KEY:-}" ]; then
    if [ -f "$KEY_FILE" ]; then
        APP_KEY=$(cat "$KEY_FILE")
    else
        APP_KEY="base64:$(head -c 32 /dev/urandom | base64 | tr -d '\n')"
        printf '%s' "$APP_KEY" > "$KEY_FILE"
    fi
fi
export APP_KEY

if [ -n "${DATABASE_URL:-}" ] && [ -z "${DB_URL:-}" ]; then
    DB_URL="$DATABASE_URL"
fi

if [ -z "${DB_CONNECTION:-}" ]; then
    if [ -n "${DB_URL:-}" ]; then
        DB_CONNECTION=pgsql
    else
        DB_CONNECTION=sqlite
    fi
fi

if [ "$DB_CONNECTION" = "pgsql" ] && [ -n "${DB_URL:-}" ]; then
    eval "$(php docker/dburl.php)"
    export DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD
fi

if [ "$DB_CONNECTION" = "sqlite" ]; then
    DB_DATABASE=${DB_DATABASE:-/var/www/html/storage/app/database.sqlite}
    mkdir -p "$(dirname "$DB_DATABASE")"
    touch "$DB_DATABASE"
fi
export DB_CONNECTION DB_DATABASE

cat > .env <<EOF
APP_NAME="${APP_NAME:-MedLine}"
APP_ENV=${APP_ENV:-production}
APP_KEY=${APP_KEY}
APP_DEBUG=${APP_DEBUG:-false}
APP_URL=${APP_URL:-${RENDER_EXTERNAL_URL:-http://localhost}}
APP_LOCALE=ru
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=ru_RU

LOG_CHANNEL=${LOG_CHANNEL:-stderr}
LOG_LEVEL=${LOG_LEVEL:-warning}

DB_CONNECTION=${DB_CONNECTION}
DB_HOST=${DB_HOST:-127.0.0.1}
DB_PORT=${DB_PORT:-5432}
DB_DATABASE=${DB_DATABASE:-}
DB_USERNAME=${DB_USERNAME:-}
DB_PASSWORD=${DB_PASSWORD:-}

SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=database
BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local

MAIL_MAILER=log
EOF

php artisan config:clear >/dev/null 2>&1 || true

until php artisan migrate --force --no-interaction; do
    echo 'database not ready, retrying in 3s'
    sleep 3
done

php artisan db:seed --force --no-interaction || true

php artisan storage:link >/dev/null 2>&1 || true
php artisan config:cache
php artisan view:cache || true

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

exec "$@"
