#!/usr/bin/env bash
set -e

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/app/public bootstrap/cache

php artisan storage:link --force || true
php artisan migrate --force

# Seed initial categories, products, settings, and admin user only if database is empty
if [ "$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();")" = "0" ]; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
