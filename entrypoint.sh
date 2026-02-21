#!/usr/bin/env sh
set -eu

cd /var/www/html

BUILD_SCRIPT="${NPM_BUILD_SCRIPT:-prod}"
if [ "${BUILD_SCRIPT}" = "prod" ] || [ "${BUILD_SCRIPT}" = "dev" ]; then
  npm run "${BUILD_SCRIPT}"
else
  echo "Unsupported NPM_BUILD_SCRIPT: ${BUILD_SCRIPT} (use prod or dev)." >&2
  exit 1
fi

exec "$@"