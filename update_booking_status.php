<?php
require '../inc/db_connection.php';
session_start();

$bookingID = $_POST['booking_id'];
$status = $_POST['status'];

mysqli_query($conn, "UPDATE bookings SET Status = '$status' WHERE BookingID = $bookingID");
$logMessage = "Booking $status by Admin";
mysqli_query($conn, "INSERT INTO booking_logs (BookingID, Action) VALUES ($bookingID, '$logMessage')");


header("Location: admin_bookings.php");
exit;
?>
