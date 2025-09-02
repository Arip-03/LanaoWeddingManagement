<?php
session_start();
require '../inc/db_connection.php';
require_once '../functions/send_email.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
  header("Location: ../auth/login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $userId = $_SESSION['user_id'];
  $weddingID = $_POST['wedding_id'];
  $vendorID = $_POST['vendor_id'];
  $bookingDate = $_POST['booking_date'];
  $cost = $_POST['cost'];
  $notes = $_POST['notes'];

  // Save booking
  $stmt = $conn->prepare("INSERT INTO bookings (WeddingID, VendorID, BookingDate, Cost, Notes, Status) VALUES (?, ?, ?, ?, ?, 'Pending')");
  $stmt->bind_param("iisds", $weddingID, $vendorID, $bookingDate, $cost, $notes);
  $stmt->execute();

  // Get client name and wedding details
  $clientQuery = mysqli_query($conn, "
    SELECT u.FullName, wd.WeddingDate, wd.Venue
    FROM users_data u
    JOIN client_info ci ON ci.UserID = u.UserID
    JOIN wedding_details wd ON wd.ClientID = ci.ClientID
    WHERE u.UserID = $userId
  ");
  $client = mysqli_fetch_assoc($clientQuery);
  $clientName = $client['FullName'];
  $weddingDate = $client['WeddingDate'];
  $venue = $client['Venue'];

  // Get vendor email & name
  $vendorQuery = mysqli_query($conn, "
    SELECT u.Email, v.VendorName
    FROM vendor_information v
    JOIN users_data u ON v.UserID = u.UserID
    WHERE v.VendorID = $vendorID
  ");
  $vendor = mysqli_fetch_assoc($vendorQuery);
  $vendorEmail = $vendor['Email'];
  $vendorName = $vendor['VendorName'];

  // Send notification email
  sendVendorNotification($vendorEmail, $vendorName, $clientName, $weddingDate, $venue);

  header("Location: client_booking.php?success=1");
  exit;
}
?>
