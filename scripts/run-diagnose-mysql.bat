@echo off
REM Lancer le diagnostic MySQL (PowerShell + test PHP).
REM Executer depuis la racine du backend: scripts\run-diagnose-mysql.bat
cd /d "%~dp0.."
echo Demarrage du diagnostic MySQL...
echo.
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0diagnose-mysql.ps1"
echo.
pause
