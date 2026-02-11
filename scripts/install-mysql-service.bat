@echo off
REM =============================================================================
REM Enregistrer MySQL 8.0 comme service Windows (demarrage automatique au boot)
REM EXECUTER EN TANT QU'ADMINISTRATEUR : clic droit sur le fichier -> Executer en tant qu'administrateur
REM =============================================================================

set MYSQL_HOME=C:\Program Files\MySQL\MySQL Server 8.0
set SERVICE_NAME=MySQL80

net session >nul 2>&1
if %errorLevel% neq 0 (
    echo ERREUR: Ce script doit etre execute en tant qu'administrateur.
    echo Clic droit sur install-mysql-service.bat -^> Executer en tant qu'administrateur
    pause
    exit /b 1
)

if not exist "%MYSQL_HOME%\bin\mysqld.exe" (
    echo Erreur: mysqld.exe introuvable dans %MYSQL_HOME%\bin
    echo Modifiez MYSQL_HOME en haut de ce script si MySQL est ailleurs.
    pause
    exit /b 1
)

echo Installation du service Windows "%SERVICE_NAME%"...
echo.

"%MYSQL_HOME%\bin\mysqld.exe" --install %SERVICE_NAME%
if %errorLevel% neq 0 (
    echo Echec de l'installation du service. Le service existe peut-etre deja.
    echo Pour reinstaller: sc delete %SERVICE_NAME% puis relancer ce script.
    pause
    exit /b 1
)

echo Configuration: demarrage automatique au demarrage de Windows...
sc config %SERVICE_NAME% start= auto

echo Demarrage du service...
net start %SERVICE_NAME%

echo.
echo Termine. MySQL demarre desormais automatiquement avec Windows.
echo Service: %SERVICE_NAME% (visible dans services.msc)
pause
