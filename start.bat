@echo off
setlocal EnableDelayedExpansion
cd /d "%~dp0"

set "PORT=8000"
REM 0.0.0.0 = dengarkan di semua network interface (bisa diakses device lain di LAN)
set "HOST=0.0.0.0"
set "LOCAL_URL=http://127.0.0.1:%PORT%"
set "FW_RULE=PantauExp PHP Server (TCP %PORT%)"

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

REM ---- 2. Deteksi IP LAN (IPv4 interface aktif yang punya gateway) ----
set "LAN_IP="
for /f "usebackq delims=" %%I in (`powershell -NoProfile -Command "@(Get-NetIPConfiguration).Where({ $_.IPv4DefaultGateway -ne $null -and $_.NetAdapter.Status -eq 'Up' })[0].IPv4Address.IPAddress"`) do set "LAN_IP=%%I"

REM Fallback: ambil IPv4 pertama selain loopback / APIPA
if not defined LAN_IP (
    for /f "usebackq delims=" %%I in (`powershell -NoProfile -Command "@(Get-NetIPAddress -AddressFamily IPv4).Where({ $_.IPAddress -notlike '127.*' -and $_.IPAddress -notlike '169.254.*' })[0].IPAddress"`) do set "LAN_IP=%%I"
)

set "LAN_URL="
if defined LAN_IP set "LAN_URL=http://%LAN_IP%:%PORT%"

REM ---- 3. Cek apakah port sudah dipakai ----
netstat -ano | findstr /R /C:":%PORT% .*LISTENING" >nul 2>nul
if not errorlevel 1 (
    echo [PERINGATAN] Port %PORT% sudah dipakai. Kemungkinan server PantauExp
    echo     sudah berjalan. Membuka %LOCAL_URL% ...
    start "" "%LOCAL_URL%"
    echo.
    echo     Jika server lama hanya bisa diakses dari komputer ini,
    echo     tutup jendela "PantauExp Server" lalu jalankan start.bat lagi.
    timeout /t 5 >nul
    exit /b 0
)

REM ---- 4. Buka firewall Windows untuk port ini (butuh admin) ----
set "FW_OK=0"
netsh advfirewall firewall show rule name="%FW_RULE%" >nul 2>nul
if not errorlevel 1 (
    set "FW_OK=1"
) else (
    netsh advfirewall firewall add rule name="%FW_RULE%" dir=in action=allow protocol=TCP localport=%PORT% profile=private,domain >nul 2>nul
    if not errorlevel 1 set "FW_OK=1"
)

echo ============================================
echo  PantauExp - Sistem Pemantau Kedaluwarsa
echo ============================================
echo  PHP        : %PHP_EXE%
echo  Lokal      : %LOCAL_URL%
if defined LAN_URL (
    echo  Jaringan   : %LAN_URL%
) else (
    echo  Jaringan   : (IP LAN tidak terdeteksi)
)
echo  Stop       : tekan Ctrl+C di jendela ini
echo ============================================
if "%FW_OK%"=="0" (
    echo.
    echo [PERINGATAN] Firewall Windows belum dibuka untuk port %PORT%.
    echo     Device lain bisa gagal terhubung jika firewall memblokir.
    set /p "OPEN_FW=Buka firewall sekarang? Akan muncul dialog UAC (Y/N): "
    if /i "!OPEN_FW!"=="Y" call "%~dp0allow_firewall.bat" %PORT%
)
echo.

REM ---- 5. Nyalakan server di jendela terpisah ----
start "PantauExp Server" /min cmd /c ""%PHP_EXE%" -S %HOST%:%PORT% -t "%~dp0""

REM ---- 6. Tunggu sampai server benar-benar siap ----
set /a TRIES=0
:waitloop
set /a TRIES+=1
powershell -NoProfile -Command "try { $r = Invoke-WebRequest -Uri '%LOCAL_URL%/index.php' -UseBasicParsing -TimeoutSec 2; if ($r.StatusCode -eq 200) { exit 0 } else { exit 1 } } catch { exit 1 }" >nul 2>nul
if not errorlevel 1 goto ready
if %TRIES% GEQ 20 goto failed
timeout /t 1 >nul
goto waitloop

:ready
echo Server siap. Membuka browser...
start "" "%LOCAL_URL%"
echo.
echo PantauExp berjalan:
echo   - Di komputer ini   : %LOCAL_URL%
if defined LAN_URL echo   - Dari device lain  : %LAN_URL%
echo Tutup jendela "PantauExp Server" untuk menghentikan server.
timeout /t 8 >nul
exit /b 0

:failed
echo.
echo [ERROR] Server tidak merespons di %LOCAL_URL%.
echo Coba jalankan perintah ini secara manual untuk melihat pesannya:
echo   "%PHP_EXE%" -S %HOST%:%PORT% -t "%~dp0"
echo.
pause
exit /b 1
