#!/usr/bin/env bash
# Installs or updates the site:  deploy/update.sh <tag, branch or commit>
# Run as deploy. If a step fails, the site stays on its maintenance page.
set -euo pipefail

# Wrapped in a function because git replaces this file while it runs.
main() {
    local version=${1:?Give the version to install, for example v1.0.0}
    cd "$(dirname "$0")/.."
    [ "$(id -un)" = deploy ] || { echo "Run this as the deploy user."; exit 1; }
    [ -f .env ] || { echo "Create .env first. See docs/DEPLOYMENT_GUIDE.md."; exit 1; }

    git fetch --tags --prune origin
    # A branch means its newest version on the server you fetch from.
    local commit
    commit=$(git rev-parse --verify --quiet "origin/$version^{commit}" || git rev-parse --verify "$version^{commit}")

    # A first installation has nothing to back up or to take offline.
    if [ -f vendor/autoload.php ]; then
        deploy/backup.sh
        php artisan down --retry=60
    fi

    git checkout --quiet --detach "$commit"
    composer install --no-dev --optimize-autoloader --no-interaction --no-progress
    npm ci --no-fund
    npm run build

    php artisan optimize:clear
    DB_USERNAME=deploy php artisan migrate --force
    psql --quiet campusstay -c 'REVOKE UPDATE, DELETE ON audit_logs FROM "www-data"'
    php artisan optimize

    sudo systemctl reload php8.4-fpm
    php artisan up
    echo "Installed $(git describe --tags --always)"
}

main "$@"
exit
