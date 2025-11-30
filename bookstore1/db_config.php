<?php
// db_config.php - Contains database connection parameters

// XAMPP Default Credentials for MySQL
$host = 'localhost';
$db   = 'bookstoredb';
$user = 'root'; 
// ⚠️ Set the correct password here. Use '' (blank string) if you haven't set one,
// but if XAMPP requires one, put it here.
$pass = ''; 

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     // Connection successful if no exception is thrown
} catch (\PDOException $e) {
     // ⚠️ THIS IS THE CRITICAL DEBUGGING LINE ⚠️
     // It will now show the exact, specific database error.
     die("FATAL DB ERROR: " . $e->getMessage() . " (Code: " . $e->getCode() . ")");
}
?>