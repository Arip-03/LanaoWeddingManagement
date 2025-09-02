<?php
session_start();
require '../inc/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 2) {
  header("Location: ../auth/login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $bookingID = $_POST['booking_id'];
  $newStatus = $_POST['new_status'];

  // Update the status in the database
  $stmt = $conn->prepare("UPDATE bookings SET Status = ? WHERE BookingID = ?");
  $stmt->bind_param("si", $newStatus, $bookingID);
  $stmt->execute();

  // Log the update using the new status value
  $action = "Status updated to $newStatus";
  $log = $conn->prepare("INSERT INTO booking_logs (BookingID, Action) VALUES (?, ?)");
  $log->bind_param("is", $bookingID, $action);
  $log->execute();


  header("Location: ../dashboard/vendor_home.php?status=updated");
  exit;
}
?>
