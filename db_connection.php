<?php
// db_connection.php - MySQLi Connection
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "bloomart_shop";

// Create MySQLi connection
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");
?>