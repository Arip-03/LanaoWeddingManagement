<?php
session_start();
require '../inc/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
  header("Location: ../auth/login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
  $bookingID = intval($_POST['booking_id']);


  $update = $conn->prepare("UPDATE bookings SET Status = 'Cancelled by Client' WHERE BookingID = ?");
  $update->bind_param("i", $bookingID);
  $update->execute();

  
  $log = $conn->prepare("INSERT INTO booking_logs (BookingID, Action) VALUES (?, 'Booking cancelled by client')");
  $log->bind_param("i", $bookingID);
  $log->execute();
}

header("Location: client_booking.php?cancel=success");
exit;
