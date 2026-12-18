@echo off
cd /d "%~dp0"

echo [1/4] Install dependency Laravel 13 (composer install)...
set COMPOSER_MAX_PARALLEL_HTTP=1
call composer install
if errorlevel 1 goto gagal

if not exist .env (
    copy .env.example .env >nul
    php artisan key:generate
)

echo.
echo [2/4] Membuat tabel di database db_kamera...
echo Jika ditanya database belum ada, pilih Yes.
php artisan migrate
if errorlevel 1 goto gagal

echo.
echo [3/4] Membuat akun admin...
php artisan db:seed
if errorlevel 1 goto gagal

echo.
echo [4/4] Selesai. Login: admin@kameraku.com / admin123
echo Laragon: buka http://toko-kamera.test
echo Atau jalankan: php artisan serve
echo lalu buka http://127.0.0.1:8000
pause
exit /b 0

:gagal
echo.
echo Setup gagal. Baca pesan error di atas, lalu cek bagian Masalah umum di README.md.
pause
exit /b 1
