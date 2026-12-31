<?php
$configPath = __DIR__ . '/config.php';
if (!is_file($configPath)) {
    throw new RuntimeException('Database configuration file is missing.');
}

$databaseConfig = require $configPath;
$requiredConfigValues = ['host', 'database', 'username', 'password'];
if (!is_array($databaseConfig)) {
    throw new RuntimeException('Database configuration is invalid.');
}

foreach ($requiredConfigValues as $key) {
    if (!isset($databaseConfig[$key]) || !is_string($databaseConfig[$key]) || $databaseConfig[$key] === '') {
        throw new RuntimeException('Database configuration is incomplete.');
    }
}

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=utf8mb4',
    $databaseConfig['host'],
    $databaseConfig['database']
);
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

$pdo = new PDO($dsn, $databaseConfig['username'], $databaseConfig['password'], $options);
