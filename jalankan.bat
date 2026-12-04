@echo off
cd /d "%~dp0"

set "PHP_BIN=php"
if exist "C:\xampp\php\php.exe" (
    set "PHP_BIN=C:\xampp\php\php.exe"
)

if not exist "database\database.sqlite" (
    echo Membuat database SQLite dan mengisi data awal...
    type nul > "database\database.sqlite"
    "%PHP_BIN%" artisan migrate --seed --force
)

if not exist "public\storage" (
    "%PHP_BIN%" artisan storage:link
)

echo.
echo ==================================================
echo   The Tjakra Mulawarman siap dijalankan di http://127.0.0.1:8000
echo   Tekan Ctrl+C untuk menghentikan server.
echo ==================================================
echo.

"%PHP_BIN%" artisan serve --host=127.0.0.1 --port=8000
pause
