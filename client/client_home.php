<?php
session_start();
require '../inc/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: ../auth/login.php");
    exit;
}

$clientUserID = $_SESSION['user_id'];
$getClient = mysqli_query($conn, "SELECT ClientID FROM client_info WHERE userID = $clientUserID");
$clientData = mysqli_fetch_assoc($getClient);
$clientID = $clientData['ClientID'] ?? 0;

$bookings = mysqli_query($conn, "
  SELECT b.BookingID, b.BookingDate, b.Status, b.Cost, b.Notes,
         wd.WeddingDate, wd.Venue
  FROM bookings b
  JOIN wedding_details wd ON wd.WeddingID = b.WeddingID
  WHERE b.ClientID = $clientID
  ORDER BY b.BookingDate DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Client Dashboard</title>
    <link rel="stylesheet" href="../css/client-style.css">
</head>

<body>
    <div class="client-container">
        <div class="header">
            <h2>Welcome, <?= $_SESSION['name'] ?>!</h2>
            <a href="../auth/logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="summary">
            <h3>📋 My Bookings</h3>
            <a href="client_booking.php" class="new-btn">➕ New Booking</a>
        </div>

        <?php if (mysqli_num_rows($bookings) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($bookings)): ?>
                <div class="booking-card <?= strtolower(str_replace(' ', '-', $row['Status'])) ?>">
                    <h4>Wedding Date: <?= $row['WeddingDate'] ?></h4>
                    <p><strong>Venue:</strong> <?= $row['Venue'] ?></p>
                    <p><strong>Status:</strong> <span class="badge"><?= $row['Status'] ?></span></p>
                    <p><strong>Cost:</strong> ₱<?= number_format($row['Cost'], 2) ?></p>
                    <p><strong>Notes:</strong> <?= $row['Notes'] ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-bookings">You have no bookings yet. Start planning your wedding today!</p>
        <?php endif; ?>
    </div>
</body>

</html>