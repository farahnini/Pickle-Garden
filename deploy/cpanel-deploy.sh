#!/bin/bash
# Run by cPanel "Deploy HEAD Commit" (see .cpanel.yml).
# Installs dependencies, migrates the database and points public_html at this app's public folder.
set -e

APP_DIR="$(cd "$(dirname "$0")/.." && pwd)"
PHP=/usr/local/bin/php
cd "$APP_DIR"

echo "App: $APP_DIR"
$PHP -v | head -1

if [ ! -f .env ]; then
    echo "ERROR: .env is missing in $APP_DIR. Create it before deploying."
    exit 1
fi

if command -v composer >/dev/null 2>&1; then
    COMPOSER="composer"
elif [ -x /opt/cpanel/composer/bin/composer ]; then
    COMPOSER="/opt/cpanel/composer/bin/composer"
else
    echo "ERROR: composer not found on this server."
    exit 1
fi

$COMPOSER install --no-dev --optimize-autoloader --no-interaction

$PHP artisan migrate --force
[ -e public/storage ] || $PHP artisan storage:link
$PHP artisan optimize:clear
$PHP artisan config:cache
$PHP artisan route:cache || echo "WARNING: route:cache failed, continuing without it."
$PHP artisan view:cache

# The primary domain's document root is fixed to public_html, so make it a link to public/.
# The original public_html is kept as a dated backup, never deleted.
if [ ! -L "$HOME/public_html" ]; then
    BACKUP="$HOME/public_html_backup_$(date +%Y%m%d%H%M%S)"
    mv "$HOME/public_html" "$BACKUP"
    echo "Moved old public_html to $BACKUP"
    ln -s "$APP_DIR/public" "$HOME/public_html"
    echo "Linked public_html -> $APP_DIR/public"
fi

echo "Deploy finished."
