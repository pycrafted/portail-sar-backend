@echo off
REM Demarrer MySQL 8.0 manuellement (sans service Windows)
REM MySQL doit etre installe (ex. C:\Program Files\MySQL\MySQL Server 8.0\)

set MYSQL_HOME=C:\Program Files\MySQL\MySQL Server 8.0
if not exist "%MYSQL_HOME%\bin\mysqld.exe" (
    echo Erreur: mysqld.exe introuvable dans %MYSQL_HOME%\bin
    echo Verifiez le chemin si MySQL est installe ailleurs.
    pause
    exit /b 1
)

echo Demarrage de MySQL (une nouvelle fenetre va s'ouvrir)...
echo Pour arreter MySQL: fermez la fenetre "MySQL".
echo.
start "MySQL" "%MYSQL_HOME%\bin\mysqld.exe" --console
timeout /t 4 /nobreak >nul
echo Si la fenetre MySQL est ouverte, le serveur ecoute sur 127.0.0.1:3306
echo Vous pouvez lancer dans un autre terminal: php artisan migrate
pause
