#!/usr/bin/env bash
# Checks every page in a real browser: accessibility, keyboard, phone width.
# Wipes and uses the test database. Needs Chromium or Chrome, and built assets.
set -euo pipefail
cd "$(dirname "$0")/../.."

export APP_ENV=testing SESSION_DRIVER=database MAIL_MAILER=log LOG_CHANNEL=null
export BASE_URL=http://127.0.0.1:8123 APP_URL=http://127.0.0.1:8123

if curl --silent --output /dev/null "$BASE_URL"; then
    echo "Something is already running on $BASE_URL. Stop it first."
    exit 1
fi

php artisan migrate:fresh --force --quiet
PATHS=$(php tests/Browser/seed.php)
export PATHS

(cd public && exec php -S 127.0.0.1:8123 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php >/dev/null 2>&1) &
server=$!
trap 'kill $server; php artisan migrate:fresh --force --quiet' EXIT
sleep 1

node tests/Browser/check.mjs
