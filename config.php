<?php
// config.php
// --------------------------
// Configuración de PDO para MySQL
// config.php
define('APP_ROOT_URL', '/controlstockadmin-v1.0');

$dbHost = 'localhost';
$dbName = 'controlstockadmin-v1';
$dbUser = 'databaseadmin';
$dbPass = 'Ch@ng3M3!';

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
