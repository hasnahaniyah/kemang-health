@echo off
title KEMANG HEALTH - All in One Launcher
color 0b

echo ========================================================
echo        MENYALAKAN SEMUA SERVICE KEMANG HEALTH
echo ========================================================
echo.

:: 1. Jalankan Mailpit di jendela command baru
echo [1/2] Menjalankan Mailpit Server (SMTP: 1025, Web UI: 8025)...
start "Mailpit Server" cmd /k "title Mailpit Server && mailpit.exe --listen 0.0.0.0:8025 --smtp 0.0.0.0:1025"

:: Beri jeda 1 detik
timeout /t 1 /nobreak >nul

:: 2. Jalankan Laravel artisan serve di jendela command baru
echo [2/2] Menjalankan Laravel Server (http://localhost:8000)...
start "Laravel Server" cmd /k "title Laravel Development Server && php artisan serve --port=8000"

echo.
echo ========================================================
echo                  SEMUA SERVICE AKTIF!
echo ========================================================
echo  * Laravel Web App : http://localhost:8000
echo  * Mailpit Inbox   : http://localhost:8025
echo ========================================================
echo.
echo Tekan tombol apa saja untuk menutup jendela launcher ini...
timeout /t 3 >nul
