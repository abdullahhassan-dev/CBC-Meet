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


$sql = "SELECT * FROM feedback ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Feedback Dashboard</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f2f5;
      padding: 20px;
      margin: 0;
      color: #333;
    }
    
  @media (max-width: 768px) {
  .header {
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  .header h1 {
    order: 0; /* Feedback Dashboard first */
    margin-bottom: 20px;
    width: 100%;
    text-align: center;
  }
  .header a {
    order: 1; /* Summary Feedback second */
    margin-top: 0px;
    margin-bottom: 20px;
  }
  .header > div {
    order: 2; /* Buttons third */
    margin-top: 0px;
  }
}



  .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 10px;
    border-bottom: 2px solid #ddd;
  }

  .header h1 {
    font-size: 24px;
    font-weight: 700;
    color: #007BFF;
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
    transition: background-color 0.3s ease;
    user-select: none;
  }

  .logout-btn:hover {
    background-color: #1565c0;
  }
    .table-wrapper {
      overflow-x: auto;
      background: transparent;
      border-radius: 12px;
    }
    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 12px;
    }
    thead tr {
      background-color: #1976d2;
      color: white;
    }
    thead th, tbody td {
      padding: 15px 20px;
      text-align: center;
    }
    tbody tr {
      background: #fff;
      box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }
    tbody td::before {
      content: attr(data-label);
      font-weight: bold;
      display: none;
    }
    @media (max-width: 768px) {
      thead { display: none; }
      tbody td {
        display: flex;
        justify-content: space-between;
        padding: 10px;
        border-bottom: 1px solid #eee;
      }
      tbody td::before {
        display: inline-block;
        color: #666;
        flex-basis: 45%;
      }
      tbody tr {
        margin-bottom: 18px;
        display: block;
        padding: 10px;
      }
    }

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
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
</head>
<body>

<div class="header">
  <a href="summary.php"><h1>Summary Feedback</h1>  </a>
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

<div class="table-wrapper">
  <table id="myTable">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Address</th>
        <th>Mobile</th>
        <th>Purpose</th>
        <th>Type</th>
        <th>Reference ID</th>
        <th>Feedback</th>
        <th>Rating</th>
        <th>Video</th>
      </tr>
    </thead>
    <tbody>
    <?php
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo '<td data-label="ID">' . htmlspecialchars($row['id']) . '</td>';
            echo '<td data-label="Name">' . htmlspecialchars($row['name']) . '</td>';
            echo '<td data-label="Address">' . htmlspecialchars($row['address']) . '</td>';
            echo '<td data-label="Mobile">' . htmlspecialchars($row['mobile']) . '</td>';
            echo '<td data-label="Purpose">' . htmlspecialchars($row['purpose']) . '</td>';
            echo '<td data-label="Type">' . htmlspecialchars($row['type_detail']) . '</td>';
            echo '<td data-label="Reference ID">' . htmlspecialchars($row['reference_id']) . '</td>';
            echo '<td data-label="Feedback">' . nl2br(htmlspecialchars($row['feedback_text'])) . '</td>';
            echo '<td data-label="Rating">' . htmlspecialchars($row['rating']) . '</td>';
            echo '<td data-label="Video">';
            if (!empty($row['video_url'])) {
              echo '<a href="' . htmlspecialchars($row['video_url']) . '" target="_blank">Watch</a>';
            } else {
              echo 'No Video';
            }
            echo '</td>';
            echo "</tr>";
        }
    } else {
        echo '<tr><td colspan="10" style="text-align:center;">No feedback found.</td></tr>';
    }
    ?>
    </tbody>
  </table>
</div>
<!-- jQuery first -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables script -->
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>

<script>
  $(document).ready(function () {
    $('#myTable').DataTable();
  });
</script>

</body>
</html>
