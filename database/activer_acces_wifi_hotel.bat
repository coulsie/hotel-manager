@echo off
title Activation Wi-Fi Local - Hotel Manager
color 0B
echo ========================================================
echo   CONFIGURATION RESEAU WI-FI HOTEL (SMARTPHONES/TABLETTES)
echo ========================================================
echo.
echo 1. Ouverture des ports 80, 443 et 8000 dans le Pare-feu Windows...
netsh advfirewall firewall add rule name="HotelManager HTTP 80" dir=in action=allow protocol=TCP localport=80 >nul 2>&1
netsh advfirewall firewall add rule name="HotelManager HTTPS 443" dir=in action=allow protocol=TCP localport=443 >nul 2>&1
netsh advfirewall firewall add rule name="HotelManager Laravel 8000" dir=in action=allow protocol=TCP localport=8000 >nul 2>&1
echo    [OK] Pare-feu configure.
echo.
echo 2. Demarrage du serveur accessible sur le Wi-Fi de l'hotel...
cd /d "C:\wamp64\www\hotel-manager"
php artisan serve --host=0.0.0.0 --port=8000
pause
