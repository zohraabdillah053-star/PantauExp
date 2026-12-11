@echo off
setlocal
cd /d "%~dp0"

REM ---- Cari PHP: PATH dulu, lalu folder Laragon ----
set "PHP_EXE="
where php >nul 2>nul && set "PHP_EXE=php"

if not defined PHP_EXE (
    for /d %%D in ("C:\laragon\bin\php\php-*") do set "PHP_EXE=%%~fD\php.exe"
)
if not defined PHP_EXE (
    for /d %%D in ("C:\xampp\php") do set "PHP_EXE=%%~fD\php.exe"
)

if not exist "%PHP_EXE%" (
    echo [ERROR] PHP tidak ditemukan.
    echo Pastikan Laragon/XAMPP terpasang, atau ubah variabel PHP_EXE di file ini.
    pause
    exit /b 1
)

echo ============================================
echo  PantauExp - Sistem Pemantau Kedaluwarsa
echo ============================================
echo  PHP   : %PHP_EXE%
echo  URL   : http://localhost:8000
echo  Hentikan server dengan Ctrl+C
echo ============================================
echo.

start "" http://localhost:8000
"%PHP_EXE%" -S localhost:8000

endlocal
