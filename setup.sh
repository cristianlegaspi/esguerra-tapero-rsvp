#!/usr/bin/env bash
set -e
composer install
[ -f .env ] || cp .env.example .env
php artisan key:generate
php artisan migrate --force
echo "Done! Starting server at http://127.0.0.1:8000"
php artisan serve
