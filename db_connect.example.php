<?php
// Copy this file to db_connect.php and fill in your database credentials
$host = "127.0.0.1";
$user = "your_db_username";
$password = "your_db_password";
$dbname = "fatoora";
$port = 3306;

$conn = new mysqli($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
