<?php
session_start();
require '../inc/db_connection.php';
require_once '../functions/send_email.php'; // Make sure this file exists

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
  header("Location: ../auth/login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $clientID = $_SESSION['user_id'];
  $vendorID = $_POST['vendor_id'];
  $weddingDate = $_POST['wedding_date'];
  $venue = $_POST['venue'];
  $notes = $_POST['notes'];
  $cost = $_POST['cost'];
  $status = 'Pending';

  
  mysqli_query($conn, "INSERT INTO wedding_details (ClientID, WeddingDate, Venue) 
                      VALUES ($clientID, '$weddingDate', '$venue')");
  $weddingID = mysqli_insert_id($conn);


  mysqli_query($conn, "INSERT INTO bookings (WeddingID, VendorID, Cost, Notes, Status) 
                      VALUES ($weddingID, $vendorID, '$cost', '$notes', '$status')");
  $bookingID = mysqli_insert_id($conn);

  mysqli_query($conn, "INSERT INTO booking_logs (BookingID, Action) 
                      VALUES ($bookingID, 'New booking created by client')");

  $getClient = mysqli_query($conn, "SELECT FullName FROM users_data WHERE UserID = $clientID");
  $clientName = mysqli_fetch_assoc($getClient)['FullName'];

  
  $getVendor = mysqli_query($conn, "SELECT v.VendorName, u.Email 
    FROM vendor_information v 
    JOIN users_data u ON v.UserID = u.UserID 
    WHERE v.VendorID = $vendorID");

  if ($vendor = mysqli_fetch_assoc($getVendor)) {
    $vendorEmail = $vendor['Email'];
    $vendorName = $vendor['VendorName'];

   
    sendVendorNotification($vendorEmail, $vendorName, $clientName, $weddingDate, $venue);
  }

  header("Location: client_booking.php?success=1");
  exit;
}
?>
