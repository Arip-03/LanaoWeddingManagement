<?php
session_start();
require '../inc/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}

$bookings = mysqli_query($conn, "
  SELECT b.BookingID, b.BookingDate, b.Cost, b.Notes, b.Status,
         wd.WeddingDate, wd.Venue, wd.Theme,
         u.FullName, b.WeddingID
  FROM bookings b
  JOIN wedding_details wd ON b.WeddingID = wd.WeddingID
  JOIN client_info ci ON wd.ClientID = ci.ClientID
  JOIN users_data u ON u.UserID = ci.UserID
  WHERE b.Status = 'Pending'
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Bookings</title>
    <link rel="stylesheet" href="../css/admin-style.css">
</head>

<body>
    <div class="container">
        <h1>🗂 Booking Approval & Vendor Assignment</h1>

        <?php while ($row = mysqli_fetch_assoc($bookings)) : ?>
            <div class="booking-card">
                <h3>👰 Client: <?= $row['FullName'] ?></h3>
                <p><strong>Wedding Date:</strong> <?= $row['WeddingDate'] ?></p>
                <p><strong>Venue:</strong> <?= $row['Venue'] ?></p>
                <p><strong>Theme:</strong> <?= $row['Theme'] ?></p>
                <p><strong>Notes:</strong> <?= $row['Notes'] ?></p>
                <p><strong>Cost:</strong> ₱<?= number_format($row['Cost'], 2) ?></p>

                <form method="POST" action="process_booking_action.php">
                    <input type="hidden" name="booking_id" value="<?= $row['BookingID'] ?>">
                    <input type="hidden" name="wedding_id" value="<?= $row['WeddingID'] ?>">

                    <label for="vendor">Assign Vendor:</label>
                    <select name="vendor_id" required>
                        <option value="">-- Select Vendor --</option>
                        <?php
                        // Move vendor query inside the loop
                        $vendors = mysqli_query($conn, "SELECT VendorID, VendorName, ServiceType FROM vendor_information");
                        while ($v = mysqli_fetch_assoc($vendors)) :
                        ?>
                            <option value="<?= $v['VendorID'] ?>">
                                <?= $v['VendorName'] ?> (<?= $v['ServiceType'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <div class="btn-group">
                        <button type="submit" name="action" value="approve" class="approve-btn">✅ Approve</button>
                        <button type="submit" name="action" value="reject" class="reject-btn">❌ Reject</button>
                    </div>
                </form>
            </div>
            <hr>
        <?php endwhile; ?>

        <a href="admin_home.php" class="back-btn">⬅ Back to Dashboard</a>
    </div>
</body>

</html>