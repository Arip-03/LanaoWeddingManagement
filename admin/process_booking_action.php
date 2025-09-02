<?php
require '../inc/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bookingID = $_POST['booking_id'];
    $action = $_POST['action'];
    $vendorID = $_POST['vendor_id'] ?? null;

    if ($action === 'approve') {
        
        $update = mysqli_query($conn, "
      UPDATE bookings 
      SET Status = 'Approved', VendorID = $vendorID
      WHERE BookingID = $bookingID
    ");

        
        $weddingID = $_POST['wedding_id'];
        mysqli_query($conn, "UPDATE wedding_details SET VendorID = $vendorID WHERE WeddingID = $weddingID");

        echo "<script>alert('Booking Approved and Vendor Assigned!'); window.location.href='admin_manage_bookings.php';</script>";
    } elseif ($action === 'reject') {
        mysqli_query($conn, "
      UPDATE bookings 
      SET Status = 'Rejected' 
      WHERE BookingID = $bookingID
    ");
        echo "<script>alert('Booking Rejected.'); window.location.href='admin_manage_bookings.php';</script>";
    }
}
