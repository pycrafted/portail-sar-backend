# =============================================================================
# Diagnostic MySQL - Portail SAR Backend
# Lance: .\scripts\diagnose-mysql.ps1 depuis la racine du backend
# Logs ecrits dans: storage/logs/mysql-diagnostic-YYYYMMDD-HHmmss.log
# =============================================================================

$ErrorActionPreference = "Continue"
$scriptDir = Split-Path -Parent $MyInvocation.MyCommand.Path
$backendRoot = Split-Path -Parent $scriptDir
$logDir = Join-Path $backendRoot "storage\logs"
$timestamp = Get-Date -Format "yyyyMMdd-HHmmss"
$logFile = Join-Path $logDir "mysql-diagnostic-$timestamp.log"

function Write-Log {
    param([string]$Message, [string]$Level = "INFO")
    $line = "[$(Get-Date -Format 'yyyy-MM-dd HH:mm:ss.fff')] [$Level] $Message"
    Add-Content -Path $logFile -Value $line -ErrorAction SilentlyContinue
    $color = switch ($Level) { "ERROR" { "Red" } "WARN" { "Yellow" } default { "White" } }
    Write-Host $line -ForegroundColor $color
}

# Creer le dossier logs si besoin
if (-not (Test-Path $logDir)) {
    New-Item -ItemType Directory -Path $logDir -Force | Out-Null
    Write-Log "Dossier cree: $logDir" "INFO"
}

Write-Log "========== DEBUT DIAGNOSTIC MYSQL ==========" "INFO"
Write-Log "Backend root: $backendRoot" "INFO"
Write-Log "Fichier de log: $logFile" "INFO"

# ----- 1. Fichier .env (DB_*) -----
Write-Log "--- 1. Configuration .env (DB_*) ---" "INFO"
$envPath = Join-Path $backendRoot ".env"
if (Test-Path $envPath) {
    $envContent = Get-Content $envPath -Raw
    $dbVars = [regex]::Matches($envContent, '(?m)^(DB_\w+)=(.+)$') | ForEach-Object {
        $name = $_.Groups[1].Value
        $val = $_.Groups[2].Value.Trim()
        if ($name -eq "DB_PASSWORD") { $val = "***" }
        "$name=$val"
    }
    foreach ($v in $dbVars) { Write-Log "  $v" "INFO" }
} else {
    Write-Log "  Fichier .env introuvable: $envPath" "ERROR"
}

# ----- 2. Presence des binaires MySQL -----
Write-Log "--- 2. Binaires MySQL ---" "INFO"
$possiblePaths = @(
    "C:\Program Files\MySQL\MySQL Server 8.0",
    "C:\Program Files\MySQL\MySQL Server 5.7",
    "C:\Program Files\MariaDB *",
    "C:\xampp\mysql",
    "C:\wamp64\bin\mysql\*"
)
$foundMysqld = $null
foreach ($p in $possiblePaths) {
    if ($p -match '\*') {
        $resolved = Get-Item $p -ErrorAction SilentlyContinue
        if ($resolved) { $resolved = $resolved | Select-Object -First 1; $p = $resolved.FullName }
    }
    $exe = Join-Path $p "bin\mysqld.exe"
    if (Test-Path $exe) {
        $foundMysqld = $exe
        Write-Log "  mysqld.exe trouve: $exe" "INFO"
        $version = & (Join-Path $p "bin\mysql.exe") --version 2>$null
        if ($version) { Write-Log "  Version: $version" "INFO" }
        break
    }
}
if (-not $foundMysqld) {
    Write-Log "  Aucun mysqld.exe trouve dans les chemins standards." "WARN"
    $mysqlInPath = Get-Command mysql -ErrorAction SilentlyContinue
    if ($mysqlInPath) { Write-Log "  'mysql' trouve dans PATH: $($mysqlInPath.Source)" "INFO" }
}

# ----- 3. Port 3306 (ecoute / connexion) -----
Write-Log "--- 3. Port 3306 ---" "INFO"
$listeners = Get-NetTCPConnection -LocalPort 3306 -State Listen -ErrorAction SilentlyContinue
if ($listeners) {
    foreach ($l in $listeners) {
        $proc = Get-Process -Id $l.OwningProcess -ErrorAction SilentlyContinue
        Write-Log "  Port 3306 en ecoute. PID: $($l.OwningProcess), Process: $($proc.ProcessName)" "INFO"
    }
} else {
    Write-Log "  Aucun processus n'ecoute sur le port 3306 (MySQL non demarre ou autre port)." "WARN"
}

# Test connexion TCP vers 127.0.0.1:3306
try {
    $tcp = New-Object System.Net.Sockets.TcpClient
    $async = $tcp.BeginConnect("127.0.0.1", 3306, $null, $null)
    $wait = $async.AsyncWaitHandle.WaitOne(2000, $false)
    if ($wait -and $tcp.Connected) {
        $tcp.Close()
        Write-Log "  Test TCP 127.0.0.1:3306 -> OK (connexion acceptee)." "INFO"
    } else {
        $tcp.Close()
        Write-Log "  Test TCP 127.0.0.1:3306 -> REFUSE ou timeout (MySQL ne repond pas)." "ERROR"
    }
} catch {
    Write-Log "  Test TCP 127.0.0.1:3306 -> Exception: $($_.Exception.Message)" "ERROR"
}

# ----- 4. Processus MySQL -----
Write-Log "--- 4. Processus MySQL (mysqld, mysql) ---" "INFO"
$procs = Get-Process -Name "mysqld","mysql" -ErrorAction SilentlyContinue
if ($procs) {
    foreach ($p in $procs) {
        Write-Log "  PID $($p.Id) : $($p.ProcessName) - Path: $($p.Path)" "INFO"
    }
} else {
    Write-Log "  Aucun processus mysqld/mysql en cours d'execution." "WARN"
}

# ----- 5. Services Windows (MySQL / MariaDB) -----
Write-Log "--- 5. Services Windows (MySQL / MariaDB) ---" "INFO"
$svcs = Get-Service -ErrorAction SilentlyContinue | Where-Object {
    $_.Name -match 'mysql|mariadb' -or $_.DisplayName -match 'MySQL|MariaDB'
}
if ($svcs) {
    foreach ($s in $svcs) {
        Write-Log "  $($s.Name) | DisplayName: $($s.DisplayName) | Status: $($s.Status) | StartType: $($s.StartType)" "INFO"
    }
} else {
    Write-Log "  Aucun service Windows contenant 'mysql' ou 'mariadb'." "WARN"
}

# ----- 6. Connexion client mysql (si mysql en PATH) -----
Write-Log "--- 6. Test client mysql (localhost, user root) ---" "INFO"
$mysqlExe = Get-Command mysql -ErrorAction SilentlyContinue
if ($mysqlExe) {
    $mysqlTest = & mysql -h 127.0.0.1 -P 3306 -u root -e "SELECT 1;" 2>&1
    if ($LASTEXITCODE -eq 0) {
        Write-Log "  mysql -h 127.0.0.1 -P 3306 -u root -> OK" "INFO"
    } else {
        Write-Log "  mysql -h 127.0.0.1 -P 3306 -u root -> Echec: $mysqlTest" "ERROR"
    }
} else {
    Write-Log "  'mysql' non trouve dans PATH, test client omis." "WARN"
}

# ----- 7. Test PDO depuis PHP (Laravel .env) -----
Write-Log "--- 7. Test connexion PHP/PDO (valeurs .env) ---" "INFO"
$phpScript = Join-Path $scriptDir "test-db-connection.php"
if (Test-Path $phpScript) {
    Push-Location $backendRoot
    $phpOut = & php $phpScript 2>&1
    Pop-Location
    foreach ($line in ($phpOut -split "`n")) { if ($line.Trim()) { Write-Log "  $line" "INFO" } }
} else {
    Write-Log "  Script test-db-connection.php introuvable." "WARN"
}

# ----- Resume -----
Write-Log "========== FIN DIAGNOSTIC ==========" "INFO"
Write-Log "Log complet: $logFile" "INFO"
