@echo off
rem Double-cliquez sur ce fichier pour mettre a jour le site ATENUMIS dans Studio.
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0scripts\mettre-a-jour.ps1" -Demo atenumis
echo.
pause
