#!/usr/bin/env sh
set -eu

cd /var/www/html

INIT_ONCE_FILE="/tmp/.entrypoint.initialized"

if [ ! -f "${INIT_ONCE_FILE}" ]; then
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

  mkdir -p "$(dirname "${INIT_ONCE_FILE}")"
  touch "${INIT_ONCE_FILE}"
fi

exec "$@"
