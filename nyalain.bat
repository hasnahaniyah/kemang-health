@echo off
title KEMANG HEALTH - All in One Launcher
color 0b

echo ========================================================
echo        MENYALAKAN SEMUA SERVICE KEMANG HEALTH
echo ========================================================
echo.

:: 1. Cek & Jalankan MySQL jika belum aktif
echo [1/3] Memeriksa MySQL Database Server...
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo       MySQL sudah aktif.
) else (
    echo       Menjalankan MySQL...
    if exist "C:\xampp\mysql\bin\mysqld.exe" (
        start "" /B "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini"
        timeout /t 2 /nobreak >nul
    ) else (
        echo [!] Peringatan: mysqld.exe tidak ditemukan di C:\xampp. Pastikan MySQL di XAMPP sudah dinyalakan!
    )
)

:: 2. Jalankan Mailpit di jendela command baru
echo [2/3] Menjalankan Mailpit Server (SMTP: 1025, Web UI: 8025)...
start "Mailpit Server" cmd /k "title Mailpit Server && mailpit.exe --listen 0.0.0.0:8025 --smtp 0.0.0.0:1025"

:: Beri jeda 1 detik
timeout /t 1 /nobreak >nul

:: 3. Jalankan Laravel artisan serve di jendela command baru
echo [3/3] Menjalankan Laravel Server (http://localhost:8000)...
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
