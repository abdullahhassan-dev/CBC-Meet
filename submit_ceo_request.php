<?php
// db.php should contain your DB connection with root user
$servername = "localhost";
$username = "u689595735_root";  // Make sure no extra spaces
$password = "Meeting321";        // Make sure no extra spaces
$dbname = "u689595735_metting";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $employeeId = $_POST['employeeId'];
    $designation = $_POST['designation'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $issueDescription = $_POST['issueDescription'];

    $stmt = $conn->prepare("INSERT INTO ceo_meeting_requests (name, employeeId, designation, email, phone, issueDescription) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $employeeId, $designation, $email, $phone, $issueDescription);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }

    $stmt->close();
    $conn->close();
}
?>
