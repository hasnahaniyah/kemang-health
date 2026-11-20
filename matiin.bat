@echo off
title KEMANG HEALTH - Mematikan Semua Service
color 0c

echo ========================================================
echo        MEMATIKAN SEMUA SERVICE KEMANG HEALTH
echo ========================================================
echo.

taskkill /F /IM mailpit.exe 2>nul
echo [*] Mailpit dihentikan.

taskkill /F /IM php.exe 2>nul
echo [*] Server PHP / Laravel dihentikan.

echo.
echo ========================================================
echo              SEMUA SERVICE TELAH DIMATIKAN
echo ========================================================
pause
