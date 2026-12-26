<?php
// Copy this file to db_connect.php and edit the copy.
// Git ignores db_connect.php, so your settings stay on your computer.
$dsn = 'mysql:host=localhost;dbname=techflow_db;charset=utf8mb4';
$username = 'root';
$password = '';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('The database is not available right now.');
}
