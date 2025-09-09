<?php
// config.php

$host = 'localhost';          // MySQL server
$db   = 'lostandfound';       // ✅ Correct database name
$user = 'root';               // Default username in XAMPP
$pass = '';                   // Default password (empty)

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
