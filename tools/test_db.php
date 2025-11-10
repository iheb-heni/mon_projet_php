<?php
// Quick DB connectivity test using same logic as BaseModel
$config = require __DIR__ . '/../app/config/config.php';
$envPath = __DIR__ . '/../.env';
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        if (!str_contains($line, '=')) continue;
        [$k,$v] = explode('=', $line, 2);
        $k = trim($k); $v = trim($v);
        putenv("$k=$v");
        $_ENV[$k] = $v;
    }
}
$dbHost = getenv('DB_HOST') ?: ($config['db_host'] ?? '127.0.0.1');
$dbName = getenv('DB_NAME') ?: ($config['db_name'] ?? '');
$dbUser = getenv('DB_USER') ?: ($config['db_user'] ?? 'root');
$dbPass = getenv('DB_PASS') ?: ($config['db_pass'] ?? '');

echo "Attempting to connect to DB: host={$dbHost} dbname={$dbName} user={$dbUser}\n";

try {
    $pdo = new PDO("mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    echo "Connected OK\n";
} catch (PDOException $e) {
    echo "PDO error: " . $e->getMessage() . "\n";
}
