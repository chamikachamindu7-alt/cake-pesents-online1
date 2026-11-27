<?php
// Update these settings for your local MySQL installation.
$host = 'localhost'; $dbname = 'cake_presents'; $username = 'root'; $password = '';
try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]);
} catch (PDOException $e) {
  http_response_code(500);
  exit('Database connection failed. Import database.sql and check includes/db.php settings.');
}
