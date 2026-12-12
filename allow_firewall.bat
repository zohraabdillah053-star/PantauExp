@echo off
setlocal
cd /d "%~dp0"

set "PORT=%~1"
if not defined PORT set "PORT=8000"
set "FW_RULE=PantauExp PHP Server (TCP %PORT%)"

REM ---- Minta izin Administrator (UAC) jika belum elevated ----
net session >nul 2>nul
if errorlevel 1 (
    echo Meminta izin Administrator...
    powershell -NoProfile -Command "Start-Process -FilePath '%~f0' -ArgumentList '%PORT%' -Verb RunAs"
    exit /b 0
)

echo Membuka firewall Windows untuk port %PORT% ...
netsh advfirewall firewall delete rule name="%FW_RULE%" >nul 2>nul
netsh advfirewall firewall add rule name="%FW_RULE%" dir=in action=allow protocol=TCP localport=%PORT% profile=private,domain
if errorlevel 1 (
    echo.
    echo [ERROR] Gagal menambahkan aturan firewall.
    echo Coba jalankan file ini dengan klik kanan - Run as administrator.
) else (
    echo.
    echo [OK] Firewall dibuka untuk port %PORT% (profil private/domain).
    echo      Device lain di jaringan yang sama sekarang bisa terhubung.
)
echo.
pause
