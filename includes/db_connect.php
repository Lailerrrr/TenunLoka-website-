<?php
$servername = "localhost";
$username = "root"; // default XAMPP username
$password = ""; // leave blank if no password in phpMyAdmin
$dbname = "tenunloka"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}
?>
