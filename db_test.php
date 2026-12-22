<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'config/database.php';

echo "BASE_PATH: " . (defined('BASE_PATH') ? BASE_PATH : 'Not Defined') . "<br>";

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    echo "Attempting connection to: $dsn with user " . DB_USER . "<br>";
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    echo "Connection successful!";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
