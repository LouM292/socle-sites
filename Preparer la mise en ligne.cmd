@echo off
rem Double-cliquez sur ce fichier pour fabriquer les fichiers zip a envoyer chez l hebergeur.
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0scripts\preparer-mise-en-ligne.ps1"
echo.
pause
