<?php
session_start();
require '../inc/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 2) {
  header("Location: ../auth/login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file']) && isset($_POST['booking_id'])) {
  $bookingID = $_POST['booking_id'];
  $file = $_FILES['file'];
  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

  if (in_array($ext, $allowed)) {
    $uploadDir = "../uploads/";
    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0777, true);
    }

    $fileName = "confirmation_" . $bookingID . "." . $ext;
    $targetPath = $uploadDir . $fileName;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
      // Optional: Log the upload
      $log = $conn->prepare("INSERT INTO booking_logs (BookingID, Action) VALUES (?, ?)");
      $action = "Vendor uploaded confirmation file";
      $log->bind_param("is", $bookingID, $action);
      $log->execute();
    }
  }
}

header("Location: ../dashboard/vendor_home.php");
exit;
?>
