@echo off
REM Jalankan sekali setelah ekstrak. Butuh PHP 8.3+, Composer, Node.js, internet.
cd /d "%~dp0"
call composer install
call npm install
call npm run build
php artisan optimize:clear
php artisan migrate:fresh --seed
php artisan test
echo.
echo Selesai. Jalankan: php artisan serve  lalu buka http://127.0.0.1:8000
pause
