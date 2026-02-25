<?php
$servername = "localhost";
$username = "u689595735_root";  // Make sure NO spaces before or after!
$password = "Meeting321";        // Make sure NO spaces before or after!
$dbname = "u689595735_metting";

$conn = new mysqli($host, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
