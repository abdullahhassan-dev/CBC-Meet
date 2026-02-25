<?php
// Include database connection
$servername = "localhost";
$username = "u689595735_root";  // Make sure no extra spaces
$password = "Meeting321";        // Make sure no extra spaces
$dbname = "u689595735_metting";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Your db connection file

// Define types for applications and complaints
$applications = [
    "Advertisement", "Application (Graveyard)", "Application for Demolish Permission", "Application For Road Cutting",
    "Approval of Building Plan", "Approval of Building Plan (Commercial)", "Birth Certificate", "Completion Certificate",
    "Copy of Documents", "Correction of House Tax", "Correction of Name (Revenue)", "Death Certificate", "Divorce Certificate",
    "Generator Permission", "Grant of Lease", "Hoarding", "Marriage Certificate", "Mutation of Leased Property (CB Land)",
    "Mutation of Property", "New Assessment", "No Demand Certificate", "NOC for Underground Water Tank", "Objection of Assessment",
    "Open Plot Certificate", "Property Tax Exemption 100pc (Retired Govt Servants)", "Property Tax Exemption 60pc (Serving Govt Servants)",
    "Proposed Building Plan (Land)", "Re-Assessment of Property", "Remission of House Tax U/S 76 of Cantt Act 1924", "Renewal of Lease",
    "Repair Renovation Permission", "Replacement of Water Connection", "Shop Signboard", "Trade and Professional License",
    "Water Bouzer Request", "Water Connection"
];

$complaints = [
    "Assessment issue", "Building Control Cell", "Building Plan", "Contractor Payments", "Debris Removal", "Encroachment", "Enforcement",
    "Fumigation", "Garbage Collection", "Green Waste Removal", "Grievances", "Ground Rent Issue", "Health", "Illegal Construction",
    "IT Services", "Land", "Land Encroachment", "Land Ownership Dispute", "Land Survey Issue", "Layout Plan", "Lease Issue",
    "M&R of Roads / PCC Streets / Drains", "Miscellaneous", "Nursery Issue", "Old Grant Issue", "Online Bill Payment Issue", "Open House",
    "Pruning", "Rent Controller", "Revenue", "Revenue Assessment Issue", "Road Closure Issue", "Road Repairing Issue", "Shop Number Issue",
    "Solid Waste Management", "Street Light Repair", "Trade and Professional License", "Traffic Control", "Water Tank Issue",
    "Water Supply Issue", "Water Supply Piping", "Water Supply Repair"
];

// Function to fetch counts
function fetchCounts($conn, $types) {
    $counts = [];
    $stmt = $conn->prepare("SELECT COUNT(*) FROM feedback WHERE type_detail = ?");
    foreach ($types as $type) {
        $stmt->bind_param("s", $type);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $counts[$type] = $count;
    }
    $stmt->close();
    return $counts;
}

$applicationCounts = fetchCounts($conn, $applications);
$complaintCounts = fetchCounts($conn, $complaints);

// Fetch average rating
$result = $conn->query("SELECT AVG(rating) AS avg_rating FROM feedback");
$row = $result->fetch_assoc();
$avg_rating = round($row['avg_rating'], 2);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Feedback Summary</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f8;
      padding: 20px;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      border-bottom: 2px solid #ddd;
      padding-bottom: 10px;
    }
    .header h1 {
      font-size: 24px;
      color: #1976d2;
      font-weight: 700;
    }
    .summary-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }
    .card {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card h2 {
      font-size: 18px;
      color: #2c3e50;
      margin-bottom: 12px;
      border-bottom: 1px solid #e0e0e0;
      padding-bottom: 6px;
    }
    .card ul {
      padding-left: 20px;
    }
    .card li {
      font-size: 14px;
      margin-bottom: 6px;
    }
    .card-title {
      font-size: 16px;
      font-weight: 600;
      color: #555;
      margin-bottom: 10px;
    }
    .card-value {
      font-size: 36px;
      font-weight: bold;
      color: #ff9800;
      text-shadow: 1px 1px #ccc;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      padding-bottom: 10px;
      border-bottom: 2px solid #ddd;
      flex-wrap: wrap;
    }
    .header h1 {
      font-size: 24px;
      font-weight: 700;
      color: #1976d2;
      margin: 0;
    }
    .logout-btn {
      padding: 8px 18px;
      background-color: #1976d2;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      margin-left: 10px;
      margin-top: 10px;
    }
    .logout-btn:hover { background-color: #135cb3; }
    

      .action-btn {
    display: inline-block;
    padding: 10px 20px;
    border-radius: 5px;
    color: white;
    font-weight: bold;
    text-decoration: none;
    text-align: center;
    border: none;
    cursor: pointer;
    font-size: 14px;
  }

  .excel-btn {
    background-color: green;
  }

  .logout-btn {
    background-color: #007bff;
  }
  </style>
</head>
<body>

<div class="header">
  <a href="dashboard.php"><h1>Dashboard Data</h1>  </a>
  <h1>Feedback Dashboard</h1>
  <div>
    
<a href="exportexcel.php" class="action-btn excel-btn">Download Excel</a>
<button class="logout-btn" onclick="logout()" class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-md ml-4">
  Logout
</button>



<script>
  window.onload = function () {
    // 🚫 If not logged in, redirect to login
    if (localStorage.getItem("cbcmeet_logged_in") !== "true") {
      window.location.replace("https://cbcmeet.com/login.html");
    }

    // ⛔ Prevent navigating back to dashboard after logout
    window.history.pushState(null, "", window.location.href);
    window.onpopstate = function () {
      window.history.pushState(null, "", window.location.href);
    };
  };

  // 🔓 Logout function (attach this to your Logout button)
  function logout() {
    localStorage.removeItem("cbcmeet_logged_in"); // Clear login flag
    sessionStorage.clear(); // Optional: Clear session storage
    window.location.replace("https://cbcmeet.com/login.html"); // Replace history to block Back
  }
</script>
  </div>
</div>

<div class="summary-container">
  <div class="card">
    <h2>All Applications</h2>
    <ul>
      <?php foreach ($applicationCounts as $type => $count): ?>
        <?php if ($count > 0): ?>
          <li><?= htmlspecialchars($type) ?>: <?= $count ?></li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ul>
  </div>

  <div class="card">
    <h2>All Complaints</h2>
    <ul>
      <?php foreach ($complaintCounts as $type => $count): ?>
        <?php if ($count > 0): ?>
          <li><?= htmlspecialchars($type) ?>: <?= $count ?></li>
        <?php endif; ?>
      <?php endforeach; ?>
    </ul>
  </div>

  <div class="card">
    <div class="card-title">⭐ Average Rating</div>
    <div class="card-value"><?= $avg_rating ?> / 5</div>
  </div>
</div>

</body>
</html>
