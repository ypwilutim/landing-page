<?php
// File: config.php
// Database configuration for YPWI LUTIM

define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_USER', 'ypwh2917_developer');
define('DB_PASSWORD', '@Ypwi123');
define('DB_NAME', 'ypwilutim_db');

// Create database connection
function getDBConnection() {
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    try {
        return new PDO($dsn, DB_USER, DB_PASSWORD, $options);
    } catch (PDOException $e) {
        throw new PDOException($e->getMessage(), (int)$e->getCode());
    }
}
?>