@echo off
title Mailpit Server - KEMANG HEALTH
echo ========================================================
echo       MEMULAI MAILPIT SERVER - KEMANG HEALTH
echo ========================================================
echo SMTP Server : 127.0.0.1:1025
echo Web UI      : http://localhost:8025
echo.
echo Tekan Ctrl+C untuk menghentikan server.
echo.
mailpit.exe --listen 0.0.0.0:8025 --smtp 0.0.0.0:1025
pause
