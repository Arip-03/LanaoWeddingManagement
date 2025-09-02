<?php
session_start();
require '../inc/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 2) {
  header("Location: ../auth/login.php");
  exit;
}

$vendorUserID = $_SESSION['user_id'];

// Get the VendorID
$getVendorID = mysqli_query($conn, "SELECT VendorID FROM vendor_information WHERE UserID = $vendorUserID");
$vendorRow = mysqli_fetch_assoc($getVendorID);
$vendorID = $vendorRow['VendorID'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Booking Logs - Vendor</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background: url("../images/background.png") no-repeat center center fixed;
      background-size: cover;
      margin: 0;
      padding: 40px;
    }

    .container {
      max-width: 1100px;
      margin: auto;
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(10px);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
    }

    h1 {
      color: #8b005d;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 12px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 16px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #8b005d;
      color: white;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    .back-btn {
      background: crimson;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 20px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 20px;
      display: inline-block;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>📑 Booking Logs</h1>

    <table>
      <tr>
        <th>Booking ID</th>
        <th>Action</th>
        <th>Date/Time</th>
      </tr>

      <?php
      $logs = mysqli_query($conn, "
        SELECT bl.BookingID, bl.Action, bl.Timestamp
        FROM booking_logs bl
        JOIN bookings b ON bl.BookingID = b.BookingID
        WHERE b.VendorID = $vendorID
        ORDER BY bl.Timestamp DESC
      ");

      if (mysqli_num_rows($logs) > 0) {
        while ($log = mysqli_fetch_assoc($logs)) {
          echo "<tr>";
          echo "<td>{$log['BookingID']}</td>";
          echo "<td>{$log['Action']}</td>";
          echo "<td>" . date('M d, Y h:i A', strtotime($log['Timestamp'])) . "</td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='3'>No logs found for your bookings.</td></tr>";
      }
      ?>
    </table>

    <a href="vendor_home.php" class="back-btn">← Back to Dashboard</a>
  </div>
</body>
</html>
