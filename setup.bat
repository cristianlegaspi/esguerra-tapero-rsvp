@echo off
call composer install
if not exist .env copy .env.example .env
php artisan key:generate
php artisan migrate --force
echo.
echo Done! Starting server at http://127.0.0.1:8000
php artisan serve
