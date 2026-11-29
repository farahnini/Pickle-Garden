#!/bin/bash
# Run by cPanel "Deploy HEAD Commit" (see .cpanel.yml).
# Installs dependencies, migrates the database and publishes public/ into public_html.
set -e

APP_DIR="$(cd "$(dirname "$0")/.." && pwd)"
WEB_DIR="$HOME/public_html"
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
# Clear the config cache first so the steps below can read .env.
$PHP artisan optimize:clear

# Venue reference data, once only, so later admin edits are never overwritten.
SEEDED_MARKER="storage/app/.live-reference-seeded"
if [ ! -f "$SEEDED_MARKER" ]; then
    $PHP artisan db:seed --class=LiveReferenceSeeder --force
    date > "$SEEDED_MARKER"
fi

$PHP artisan admin:create-first || echo "WARNING: admin account was not created, see the message above."

$PHP artisan config:cache
$PHP artisan route:cache || echo "WARNING: route:cache failed, continuing without it."
$PHP artisan view:cache

# The primary domain's document root is fixed to public_html and the web server
# does not follow a symlinked public_html, so it stays a real folder: copy public/
# into it and point its index.php back at this app.
if [ -L "$WEB_DIR" ]; then
    rm "$WEB_DIR"
    echo "Removed old public_html symlink"
fi
mkdir -p "$WEB_DIR"

cp -a public/. "$WEB_DIR/"
rm -f "$WEB_DIR/index.html"

cat > "$WEB_DIR/index.php" <<PHP
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

\$base = '$APP_DIR';

if (file_exists(\$maintenance = \$base.'/storage/framework/maintenance.php')) {
    require \$maintenance;
}

require \$base.'/vendor/autoload.php';

\$app = require_once \$base.'/bootstrap/app.php';

// Uploads and asset() resolve against public_html, not the repository's public/.
\$app->usePublicPath(__DIR__);

\$app->handleRequest(Request::capture());
PHP

[ -e "$WEB_DIR/storage" ] || ln -s "$APP_DIR/storage/app/public" "$WEB_DIR/storage"

echo "Published public/ to $WEB_DIR"
echo "Deploy finished."
