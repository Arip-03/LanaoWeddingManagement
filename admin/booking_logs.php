<?php
require '../inc/db_connection.php';
session_start();

$result = mysqli_query($conn, "
  SELECT bl.*, b.BookingID, u.FullName
  FROM booking_logs bl
  JOIN bookings b ON bl.BookingID = b.BookingID
  JOIN wedding_details w ON b.WeddingID = w.WeddingID
  JOIN client_info ci ON w.ClientID = ci.ClientID
  JOIN users_data u ON ci.UserID = u.UserID
  ORDER BY bl.Timestamp DESC
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Booking Logs</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f8f8f8;
      padding: 20px;
    }
    .log-entry {
      background: #fff;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 10px;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
    .log-entry strong {
      color: #8b005d;
    }
  </style>
</head>
<body>

  <h2>📋 Booking Activity Logs</h2>

  <?php while ($log = mysqli_fetch_assoc($result)): ?>
    <div class="log-entry">
      <strong><?= $log['FullName'] ?></strong> — Booking #<?= $log['BookingID'] ?><br>
      <em><?= $log['Action'] ?></em><br>
      <small><?= date("F j, Y g:i A", strtotime($log['Timestamp'])) ?></small>
    </div>
  <?php endwhile; ?>

</body>
</html>
