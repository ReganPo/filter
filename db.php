<?php
$host = 'localhost';
$db   = 'dns_filtering';
$user = 'root';
$pass = '@11Jogan'; // my sql password 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
