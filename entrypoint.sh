#!/usr/bin/env sh
set -eu

cd /var/www/html

ONCE_FILE="${ENTRYPOINT_ONCE_FILE:-/var/www/html/storage/.entrypoint.initialized}"

if [ ! -f "${ONCE_FILE}" ]; then
  if [ -z "${APP_KEY:-}" ]; then
    if [ -f .env ]; then
      php artisan key:generate
    else
      export APP_KEY="$(php artisan key:generate --show)"
    fi
  fi

  if [ -z "${JWT_SECRET:-}" ]; then
    if [ -f .env ]; then
      php artisan jwt:secret
    else
      export JWT_SECRET="$(php artisan jwt:secret --show)"
    fi
  fi

  BUILD_SCRIPT="${NPM_BUILD_SCRIPT:-prod}"
  if [ "${BUILD_SCRIPT}" = "prod" ]; then
    npm run prod
  else
    npm run dev
  fi

  mkdir -p "$(dirname "${ONCE_FILE}")"
  touch "${ONCE_FILE}"
fi

exec "$@"