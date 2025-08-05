<?php
$host = 'localhost';
$dbname = 'dental_appointment';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log("Database connection failed at " . date('Y-m-d H:i:s') . " - Error: " . $e->getMessage());
    die("Connection failed. Check logs at C:\\xampp\\apache\\logs\\error.log");
}
?>