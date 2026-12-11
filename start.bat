@echo off
setlocal EnableDelayedExpansion
cd /d "%~dp0"

set "PORT=8000"
set "HOST=127.0.0.1"
set "URL=http://%HOST%:%PORT%"

REM ---- 1. Cari PHP: PATH dulu, lalu folder Laragon / XAMPP ----
set "PHP_EXE="
where php >nul 2>nul && set "PHP_EXE=php"

if not defined PHP_EXE (
    for /d %%D in ("C:\laragon\bin\php\php-*") do set "PHP_EXE=%%~fD\php.exe"
)
if not defined PHP_EXE (
    if exist "C:\xampp\php\php.exe" set "PHP_EXE=C:\xampp\php\php.exe"
)

if not exist "%PHP_EXE%" (
    echo [ERROR] PHP tidak ditemukan.
    echo Pastikan Laragon/XAMPP terpasang, atau ubah PHP_EXE di start.bat.
    pause
    exit /b 1
)

REM ---- 2. Cek apakah port sudah dipakai ----
netstat -ano | findstr /R /C:":%PORT% .*LISTENING" >nul 2>nul
if not errorlevel 1 (
    echo [!] Port %PORT% sudah dipakai. Kemungkinan server PantauExp
    echo     sudah berjalan. Membuka %URL% ...
    start "" "%URL%"
    timeout /t 3 >nul
    exit /b 0
)

echo ============================================
echo  PantauExp - Sistem Pemantau Kedaluwarsa
echo ============================================
echo  PHP  : %PHP_EXE%
echo  URL  : %URL%
echo  Stop : tekan Ctrl+C di jendela ini
echo ============================================
echo.

REM ---- 3. Nyalakan server di jendela terpisah ----
start "PantauExp Server" /min cmd /c ""%PHP_EXE%" -S %HOST%:%PORT% -t "%~dp0""

REM ---- 4. Tunggu sampai server benar-benar siap ----
set /a TRIES=0
:waitloop
set /a TRIES+=1
powershell -NoProfile -Command "try { $r = Invoke-WebRequest -Uri '%URL%/index.php' -UseBasicParsing -TimeoutSec 2; if ($r.StatusCode -eq 200) { exit 0 } else { exit 1 } } catch { exit 1 }" >nul 2>nul
if not errorlevel 1 goto ready
if %TRIES% GEQ 20 goto failed
timeout /t 1 >nul
goto waitloop

:ready
echo Server siap. Membuka browser...
start "" "%URL%"
echo.
echo PantauExp berjalan di %URL%
echo Tutup jendela "PantauExp Server" untuk menghentikan server.
timeout /t 5 >nul
exit /b 0

:failed
echo.
echo [ERROR] Server tidak merespons di %URL%.
echo Coba jalankan perintah ini secara manual untuk melihat pesannya:
echo   "%PHP_EXE%" -S %HOST%:%PORT% -t "%~dp0"
echo.
pause
exit /b 1
