<?php
/**
 * Test connexion MySQL avec les variables du .env du backend.
 * Logs détaillés (exception, code, trace).
 * Usage: php scripts/test-db-connection.php (depuis la racine du backend)
 */

$scriptDir = __DIR__;
$backendRoot = dirname($scriptDir);
$envPath = $backendRoot . DIRECTORY_SEPARATOR . '.env';
$logDir = $backendRoot . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs';
$logFile = $logDir . DIRECTORY_SEPARATOR . 'mysql-connection-test-' . date('Ymd-His') . '.log';

function logLine($message, $logFile) {
    $line = '[' . date('Y-m-d H:i:s.v') . '] ' . $message . PHP_EOL;
    file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    echo $message . PHP_EOL;
}

if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}

// Charger .env (format KEY=VALUE)
$env = [];
if (is_file($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) continue;
        if (preg_match('/^([A-Za-z_][A-Za-z0-9_]*)=(.*)$/', $line, $m)) {
            $env[$m[1]] = trim($m[2], " \t\"'");
        }
    }
    logLine("Fichier .env charge: $envPath", $logFile);
} else {
    logLine("ERREUR: .env introuvable: $envPath", $logFile);
    exit(1);
}

$host = $env['DB_HOST'] ?? '127.0.0.1';
$port = $env['DB_PORT'] ?? '3306';
$database = $env['DB_DATABASE'] ?? 'portail_sar';
$username = $env['DB_USERNAME'] ?? 'root';
$password = $env['DB_PASSWORD'] ?? '';
$connection = $env['DB_CONNECTION'] ?? 'mysql';

logLine("DB_CONNECTION=$connection", $logFile);
logLine("DB_HOST=$host", $logFile);
logLine("DB_PORT=$port", $logFile);
logLine("DB_DATABASE=$database", $logFile);
logLine("DB_USERNAME=$username", $logFile);
logLine("DB_PASSWORD=" . ($password !== '' ? '***' : '(vide)'), $logFile);

if ($connection !== 'mysql') {
    logLine("Connexion non mysql (sqlite/pgsql), test PDO MySQL omis.", $logFile);
    exit(0);
}

$dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";

logLine("DSN utilise: $dsn", $logFile);
logLine("Tentative PDO::__construct()...", $logFile);

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    logLine("OK: Connexion PDO reussie.", $logFile);
    $stmt = $pdo->query('SELECT 1 AS test');
    logLine("OK: SELECT 1 execute: " . json_encode($stmt->fetch(PDO::FETCH_ASSOC)), $logFile);
} catch (PDOException $e) {
    logLine("ERREUR PDO: " . $e->getMessage(), $logFile);
    logLine("Code: " . $e->getCode(), $logFile);
    logLine("Trace: " . $e->getTraceAsString(), $logFile);
    exit(1);
}

logLine("Log ecrit dans: $logFile", $logFile);
