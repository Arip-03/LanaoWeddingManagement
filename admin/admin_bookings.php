<?php
session_start();
require '../inc/db_connection.php';

$result = mysqli_query($conn, "
  SELECT b.*, v.VendorName, u.FullName
  FROM bookings b
  JOIN vendor_information v ON b.VendorID = v.VendorID
  JOIN wedding_details w ON b.WeddingID = w.WeddingID
  JOIN client_info ci ON w.ClientID = ci.ClientID
  JOIN users_data u ON ci.UserID = u.UserID
");

echo "<h2>All Booking Requests</h2>";
while ($row = mysqli_fetch_assoc($result)) {
  echo "<div>
    <strong>Client:</strong> {$row['FullName']} | 
    <strong>Vendor:</strong> {$row['VendorName']} | 
    <strong>Date:</strong> {$row['BookingDate']} |
    <strong>Status:</strong> {$row['Status']}
  </div><hr>";
}
?>
<form action="update_booking_status.php" method="POST" style="display: inline;">
  <input type="hidden" name="booking_id" value="<?= $row['BookingID'] ?>">
  <button name="status" value="Approved">Approve</button>
  <button name="status" value="Rejected">Reject</button>
</form>
