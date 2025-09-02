<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require '../inc/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
  header("Location: ../auth/login.php");
  exit;
}

$userId = $_SESSION['user_id'];

// Get the client's WeddingID
$wedding = mysqli_fetch_assoc(mysqli_query(
  $conn,
  "SELECT WeddingID FROM wedding_details 
     WHERE ClientID = (SELECT ClientID FROM client_info WHERE UserID = $userId)"
));
$weddingID = $wedding['WeddingID'] ?? null;
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>Book a Vendor</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      margin: 0;
      padding: 40px;
      background: url('../images/background.png') no-repeat center center fixed;
      background-size: cover;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: rgba(108, 92, 231, 0.9);
      padding: 16px 30px;
      color: #fff;
      border-radius: 8px;
      margin-bottom: 30px;
    }

    .logout-btn {
      background: #fff;
      color: #6c5ce7;
      border: none;
      padding: 8px 16px;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
    }

    .container {
      max-width: 800px;
      margin: auto;
      background: rgba(255, 255, 255, 0.96);
      padding: 30px 40px;
      border-radius: 16px;
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
    }

    h2,
    h3 {
      color: #fcfcffff;
    }

    form label {
      display: block;
      margin-top: 15px;
      font-weight: 600;
    }

    input,
    select,
    textarea {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    button {
      background-color: #6c5ce7;
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 8px;
      margin-top: 20px;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background-color: #4834d4;
    }

    .cancel-btn {
      background-color: crimson;
    }

    .alert,
    .warning {
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 6px;
    }

    .alert {
      background-color: #d4edda;
      color: #155724;
    }

    .warning {
      background-color: #ffe0e0;
      color: #b22222;
    }

    .link {
      color: #6c5ce7;
      font-weight: bold;
      text-decoration: none;
    }

    .booking-item {
      margin-top: 15px;
      background-color: #fff;
      padding: 16px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.08);
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="top-bar" style="justify-content: space-between;">
      <h2>📆 Book a Vendor</h2>
      <form action="../auth/logout.php" method="POST">
        <button class="logout-btn" onclick="return confirm('Are you sure you want to logout?')">Logout</button>
      </form>
    </div>

    <?php if (isset($_GET['success'])): ?>
      <div class="alert">✅ Booking submitted successfully!</div>
    <?php endif; ?>

    <?php if (isset($_GET['cancel']) && $_GET['cancel'] === 'success'): ?>
      <div class="alert">✅ Booking successfully cancelled.</div>
    <?php endif; ?>

    <?php if ($weddingID): ?>
      <form method="POST" action="submit_booking.php">
        <input type="hidden" name="wedding_id" value="<?= $weddingID ?>">

        <label>Select Vendor:</label>
        <select name="vendor_id" required>
          <option value="">-- Choose Vendor --</option>
          <?php
          $vendors = mysqli_query($conn, "SELECT * FROM vendor_information");
          while ($v = mysqli_fetch_assoc($vendors)) {
            echo "<option value='{$v['VendorID']}'>{$v['VendorName']} - {$v['ServiceType']}</option>";
          }
          ?>
        </select>

        <label>Booking Date:</label>
        <input type="date" name="booking_date" required>

        <label>Estimated Cost:</label>
        <input type="number" name="cost" required>

        <label>Notes:</label>
        <textarea name="notes" rows="4" placeholder="Optional notes..."></textarea>

        <button type="submit">Submit Booking</button>
      </form>
    <?php else: ?>
      <div class="warning">
        ⚠️ No wedding registered for this client.<br><br>
        👉 <a class="link" href="./register_wedding.php">Click here to register your wedding details</a>
      </div>
    <?php endif; ?>

    <h3>📄 Your Existing Bookings</h3>

    <?php
    if ($weddingID) {
      $result = mysqli_query($conn, "SELECT * FROM bookings WHERE WeddingID = $weddingID ORDER BY BookingDate DESC");

      while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='booking-item'>";
        echo "<strong>Date:</strong> {$row['BookingDate']}<br>";
        echo "<strong>Status:</strong> {$row['Status']}<br>";

        if ($row['Status'] === 'Pending') {
          echo "<form method='POST' action='cancel_booking.php' style='margin-top: 10px;'>
                  <input type='hidden' name='booking_id' value='{$row['BookingID']}'>
                  <button type='submit' class='cancel-btn'>Cancel</button>
                </form>";
        }

        echo "</div>";
      }
    }
    ?>
  </div>
</body>


</html>