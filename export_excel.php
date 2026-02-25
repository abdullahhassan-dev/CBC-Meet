<?php
$conn = new mysqli("localhost", "u689595735_root", "Meeting321", "u689595735_metting");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=staff_feedback_export.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1'>";
echo "<tr>
    <th>Complaint ID</th>
    <th>Your Name</th>
    <th>Category</th>
    <th>Title</th>
    <th>Complaint Date</th>
    <th>Employee ID</th>
    <th>Employee Name</th>
    <th>Designation</th>
    <th>Resolution Date</th>
    <th>Satisfaction</th>
    <th>Quality</th>
    <th>Behavior</th>
    <th>Response Time</th>
    <th>Remarks</th>
    <th>Video Link</th>
</tr>";

$sql = "SELECT * FROM complaints_feedback ORDER BY submitted_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['complaint_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['complaint_by']) . "</td>";
        echo "<td>" . htmlspecialchars($row['complaint_category']) . "</td>";
        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
        echo "<td>" . htmlspecialchars($row['complaint_date']) . "</td>";
        echo "<td>" . htmlspecialchars($row['employee_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['employee_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['designation']) . "</td>";
        echo "<td>" . htmlspecialchars($row['resolution_date']) . "</td>";
        echo "<td>" . htmlspecialchars($row['satisfaction']) . "</td>";
        echo "<td>" . htmlspecialchars($row['quality']) . "</td>";
        echo "<td>" . htmlspecialchars($row['behavior']) . "</td>";
        echo "<td>" . htmlspecialchars($row['response']) . "</td>";
        echo "<td>" . htmlspecialchars($row['remarks']) . "</td>";
        echo "<td>" . htmlspecialchars($row['video_data']) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='15'>No data found</td></tr>";
}

echo "</table>";
$conn->close();
?>
