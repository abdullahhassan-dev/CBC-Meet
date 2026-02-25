<?php
$servername = "localhost";
$username = "u689595735_root";  // Make sure no extra spaces
$password = "Meeting321";        // Make sure no extra spaces
$dbname = "u689595735_metting";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=ceo_meeting_requests.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Employee ID</th>
        <th>Designation</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Reason</th>
        <th>Submitted At</th>
      </tr>";

$sql = "SELECT * FROM ceo_meeting_requests ORDER BY submitted_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['id']) . "</td>
                <td>" . htmlspecialchars($row['name']) . "</td>
                <td>" . htmlspecialchars($row['employeeId']) . "</td>
                <td>" . htmlspecialchars($row['designation']) . "</td>
                <td>" . htmlspecialchars($row['email']) . "</td>
                <td>" . htmlspecialchars($row['phone']) . "</td>
                <td>" . htmlspecialchars($row['issueDescription']) . "</td>
                <td>" . htmlspecialchars($row['submitted_at']) . "</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='8'>No data found</td></tr>";
}
echo "</table>";
?>
