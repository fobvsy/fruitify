#!/usr/bin/env bash
set -e

APP_DIR="/home/site/wwwroot"
cd "$APP_DIR"

# 1. Configure Nginx document root to Laravel /public
if [ -f "$APP_DIR/azure/default" ]; then
    cp "$APP_DIR/azure/default" /etc/nginx/sites-available/default
    nginx -t && service nginx reload
fi

# 2. Prepare writable Laravel directories
mkdir -p storage/framework/{cache,sessions,views} storage/logs storage/app/public/{products,articles} bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

# 3. Ensure SQLite database file exists when using SQLite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    SQLITE_PATH="${DB_DATABASE:-/home/database.sqlite}"
    mkdir -p "$(dirname "$SQLITE_PATH")"
    if [ ! -f "$SQLITE_PATH" ]; then
        touch "$SQLITE_PATH"
    fi
    chmod 664 "$SQLITE_PATH"
fi

# 4. Link public/storage and ensure seeded fruit images are present
rm -rf public/storage
php artisan storage:link
if [ -d "database/seeders/assets/fruits" ]; then
    cp -n database/seeders/assets/fruits/*.webp storage/app/public/products/ 2>/dev/null || true
    cp -n database/seeders/assets/fruits/*.webp storage/app/public/articles/ 2>/dev/null || true
fi

# 5. Run database migrations
php artisan migrate --force

# 6. Auto-seed admin, demo accounts, fruits & articles on first boot (or when FORCE_SEED=true)
USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();" 2>/dev/null || echo "0")
if [ "$USER_COUNT" = "0" ] || [ "${FORCE_SEED:-false}" = "true" ]; then
    php artisan db:seed --force
fi

# 7. Rebuild Laravel production caches
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
