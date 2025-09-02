<?php
require '../inc/db_connection.php';
session_start();

$bookingID = $_POST['booking_id'];
$status = $_POST['status'];
$notes = $_POST['notes'];

mysqli_query($conn, "UPDATE bookings SET Status = '$status', Notes = '$notes' WHERE BookingID = $bookingID");
$logMsg = "Vendor updated booking status to: $status";
mysqli_query($conn, "INSERT INTO booking_logs (BookingID, Action) VALUES ($bookingID, '$logMsg')");


header("Location: vendor_bookings.php");
exit;
?>
