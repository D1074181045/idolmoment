#!/usr/bin/env sh
set -eu

cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
  if [ -f .env ]; then
    php artisan key:generate --force
  else
    export APP_KEY="$(php artisan key:generate --show)"
  fi
fi

if [ -z "${JWT_SECRET:-}" ]; then
  if [ -f .env ]; then
    php artisan jwt:secret --force
  else
    export JWT_SECRET="$(php artisan jwt:secret --show)"
  fi
fi

exec "$@"