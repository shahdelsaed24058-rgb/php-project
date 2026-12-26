<?php

// Database connection settings
$host = "localhost";
$dbname = "learnify_db";
$username = "root";
$password = "";

try {

    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

    // Set error mode to throw exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Set character encoding to UTF8
    $pdo->exec("SET NAMES utf8mb4");

} catch (PDOException $e) {

    // If connection fails, show error
    die("Connection failed: " . $e->getMessage());

}

?>
