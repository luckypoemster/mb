#!/bin/sh
# Start script for the Vercel container: Postgres settings, migrations, admin user, web server.
set -e
export APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr
export DB_CONNECTION=pgsql
export DB_URL="${DB_URL:-${DATABASE_URL_UNPOOLED:-${POSTGRES_URL_NON_POOLING:-${DATABASE_URL:-$POSTGRES_URL}}}}"
if [ -z "$APP_URL" ] && [ -n "$VERCEL_PROJECT_PRODUCTION_URL" ]; then
  export APP_URL="https://$VERCEL_PROJECT_PRODUCTION_URL"
fi
# Stable app key derived from the private database URL when none is set.
if [ -z "$APP_KEY" ]; then
  export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256", "app-key|".getenv("DB_URL"), true));')"
fi
php artisan migrate --force
php artisan app:ensure-admin
exec frankenphp php-server --root public/ --listen ":${PORT:-80}"
