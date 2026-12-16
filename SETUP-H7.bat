@echo off
setlocal
echo === Setup Simian Art H7 ===
composer install
if errorlevel 1 goto gagal
if not exist .env copy .env.example .env
php artisan key:generate
if not exist database\database.sqlite type nul > database\database.sqlite
php artisan migrate --seed
if errorlevel 1 goto gagal
npm install
if errorlevel 1 goto gagal
npm run build
if errorlevel 1 goto gagal
echo.
echo Setup selesai. Jalankan: php artisan serve
pause
exit /b 0
:gagal
echo.
echo Setup berhenti kerana ada perintah yang gagal. Periksa pesan di atas.
pause
exit /b 1
