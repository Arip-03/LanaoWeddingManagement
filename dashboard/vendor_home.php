<?php
session_start();
require '../inc/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 2) {
  header("Location: ../auth/login.php");
  exit;
}

$vendorUserID = $_SESSION['user_id'];
$getVendor = mysqli_query($conn, "SELECT VendorID FROM vendor_information WHERE UserID = $vendorUserID");
$vendorData = mysqli_fetch_assoc($getVendor);
$vendorID = $vendorData['VendorID'] ?? 0;

$bookings = mysqli_query($conn, "
  SELECT b.BookingID, b.BookingDate, b.Cost, b.Notes, b.Status,
         wd.WeddingDate, wd.Venue,
         u.FullName
  FROM bookings b
  JOIN wedding_details wd ON wd.WeddingID = b.WeddingID
  JOIN client_info ci ON ci.ClientID = wd.ClientID
  JOIN users_data u ON ci.UserID = u.UserID

  WHERE b.VendorID = $vendorID
  ORDER BY b.BookingDate DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Vendor Dashboard</title>
  <link rel="stylesheet" href="../css/vendor-style.css" />
</head>

<body>
  <div class="navbar">

    <div class="container">
      <div class="header">
        <h1>Hello, <?= $_SESSION['name'] ?> (Vendor)</h1>
        <form method="POST" action="../auth/logout.php">
          <button class="logout-btn">Logout</button>
        </form>
      </div>

      <h2 class="section-title">📋 Bookings Assigned to You</h2>

      <?php
      if (mysqli_num_rows($bookings) > 0) {
        while ($row = mysqli_fetch_assoc($bookings)) {
          $bookingID = $row['BookingID'];
          echo "<div class='booking-card'>";
          echo "<h3>👰 Client: {$row['FullName']}</h3>";
          echo "<p><strong>Wedding Date:</strong> {$row['WeddingDate']}</p>";
          echo "<p><strong>Venue:</strong> {$row['Venue']}</p>";
          echo "<p><strong>Booking Date:</strong> {$row['BookingDate']}</p>";
          echo "<p><strong>Status:</strong> {$row['Status']}</p>";
          echo "<p><strong>Cost:</strong> ₱" . number_format($row['Cost'], 2) . "</p>";
          echo "<p><strong>Notes:</strong> {$row['Notes']}</p>";

          echo "<form method='POST' action='../vendor/update_status.php'>";
          echo "<input type='hidden' name='booking_id' value='{$bookingID}'>";
          echo "<select name='new_status' required>
              <option value=''>Update Status</option>
              <option value='In Progress'>In Progress</option>
              <option value='Completed'>Completed</option>
            </select>";
          echo "<button type='submit' class='action-btn'>✅ Update</button>";
          echo "</form>";

          echo "<form method='POST' action='../vendor/upload_confirmation.php' enctype='multipart/form-data'>";
          echo "<input type='hidden' name='booking_id' value='{$bookingID}'>";
          echo "<label>Upload Confirmation:</label>";
          echo "<input type='file' name='file' accept='image/*,.pdf' required>";
          echo "<button type='submit' class='action-btn'>📤 Upload</button>";
          echo "</form>";

          $basePath = "../uploads/confirmation_$bookingID";
          if (file_exists("$basePath.jpg") || file_exists("$basePath.jpeg") || file_exists("$basePath.png") || file_exists("$basePath.pdf")) {
            echo "<div class='confirmation-preview'>";
            echo "<h4>📎 Uploaded File:</h4>";
            if (file_exists("$basePath.jpg")) {
              echo "<img src='$basePath.jpg'>";
            } elseif (file_exists("$basePath.jpeg")) {
              echo "<img src='$basePath.jpeg'>";
            } elseif (file_exists("$basePath.png")) {
              echo "<img src='$basePath.png'>";
            } elseif (file_exists("$basePath.pdf")) {
              echo "<a href='$basePath.pdf' target='_blank'>📄 View PDF</a>";
            }
            echo "</div>";
          }

          $logResult = mysqli_query($conn, "SELECT * FROM booking_logs WHERE BookingID = $bookingID ORDER BY Timestamp DESC");
          if (mysqli_num_rows($logResult) > 0) {
            echo "<div class='log-box'>";
            echo "<h4>🕓 Booking Log:</h4><ul>";
            while ($log = mysqli_fetch_assoc($logResult)) {
              $ts = date("M d, Y h:i A", strtotime($log['Timestamp']));
              echo "<li><strong>{$log['Action']}</strong> <br><small>⏰ {$ts}</small></li>";
            }
            echo "</ul></div>";
          }

          echo "</div>"; 
        }
      } else {
        echo "<p class='no-data'>Wala ka pang assigned bookings.</p>";
      }
      ?>
    </div>
</body>

</html>