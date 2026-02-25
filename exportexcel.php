<?php
$servername = "localhost";
$username = "u689595735_root";
$password = "Meeting321";
$dbname = "u689595735_metting";

// Connect to database
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}



header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=feedback_export.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1'>";
echo "<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Address</th>
    <th>Mobile</th>
    <th>Purpose</th>
    <th>Type</th>
    <th>Reference ID</th>
    <th>Feedback</th>
    <th>Rating</th>
    <th>Video Link</th>
</tr>";

$sql = "SELECT * FROM feedback ORDER BY id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['address']) . "</td>";
        echo "<td>" . htmlspecialchars($row['mobile']) . "</td>";
        echo "<td>" . htmlspecialchars($row['purpose']) . "</td>";
        echo "<td>" . htmlspecialchars($row['type_detail']) . "</td>"; 
        echo "<td>" . htmlspecialchars($row['reference_id']) . "</td>";
        echo "<td>" . nl2br(htmlspecialchars($row['feedback_text'])) . "</td>";
        echo "<td>" . htmlspecialchars($row['rating']) . "</td>";
        echo "<td>" . htmlspecialchars($row['video_url']) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='10'>No data found</td></tr>";
}

echo "</table>";
$conn->close();
?>
