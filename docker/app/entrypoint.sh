#!/bin/sh
set -e

cd /var/www/html

# Ensure writable directories
mkdir -p storage bootstrap/cache
chmod -R 775 storage bootstrap/cache || true

# If vendor is empty or missing, install composer dependencies
if [ ! -d vendor ] || [ -z "$(ls -A vendor 2>/dev/null)" ]; then
  echo "[entrypoint] Installing PHP dependencies with Composer..."
  if [ -f composer.json ]; then
    if [ "${COMPOSER_NO_DEV}" = "1" ]; then
      composer install --no-ansi --no-interaction --no-progress --prefer-dist --no-dev
    else
      composer install --no-ansi --no-interaction --no-progress --prefer-dist
    fi
  fi
fi

# Ensure .env exists
if [ ! -f .env ] && [ -f .env.example ]; then
  echo "[entrypoint] Creating .env from .env.example"
  cp .env.example .env
fi

# Generate app key if missing
if [ -f artisan ]; then
  if ! grep -q "^APP_KEY=" .env || [ -z "$(grep '^APP_KEY=' .env | cut -d= -f2)" ]; then
    echo "[entrypoint] Generating APP_KEY"
    php artisan key:generate --force || true
  fi
fi

# Optionally run migrations if DB is up
if [ -f artisan ]; then
  echo "[entrypoint] Running migrations (will skip on failure)"
  php artisan migrate --force || true
fi

# Fix permissions (best effort)
chown -R www-data:www-data storage bootstrap/cache || true

# Hand off to PHP-FPM in foreground
exec php-fpm -F
