<?php
session_start();
require '../inc/db_connection.php';

$vendorID = $_SESSION['vendor_id']; 
$result = mysqli_query($conn, "
  SELECT b.*, w.WeddingDate, u.FullName
  FROM bookings b
  JOIN wedding_details w ON b.WeddingID = w.WeddingID
  JOIN client_info ci ON w.ClientID = ci.ClientID
  JOIN users_data u ON ci.UserID = u.UserID
  WHERE b.VendorID = $vendorID
");

echo "<h2>Bookings Assigned to You</h2>";
while ($row = mysqli_fetch_assoc($result)) {
  echo "<div><strong>{$row['FullName']}</strong> - {$row['BookingDate']} | ₱{$row['Cost']} | Status: {$row['Status']}</div><hr>";
}
?>
<form action="vendor_update_booking.php" method="POST">
  <input type="hidden" name="booking_id" value="<?= $row['BookingID'] ?>">
  <textarea name="notes"><?= $row['Notes'] ?></textarea>
  <select name="status">
    <option <?= $row['Status'] == 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
    <option <?= $row['Status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
    <option <?= $row['Status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
  </select>
  <button type="submit">Update</button>
</form>
