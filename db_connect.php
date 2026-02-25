<?php
$servername = "localhost";
$username = "u689595735_root";  // Make sure NO spaces before or after!
$password = "Meeting321";        // Make sure NO spaces before or after!
$dbname = "u689595735_metting";  // Change if your MySQL user has a password

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
?>
