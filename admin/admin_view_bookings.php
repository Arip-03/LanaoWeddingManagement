<?php
session_start();
require '../inc/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}


$query = "
  SELECT 
    b.BookingID, b.BookingDate, b.Cost, b.Status, b.Notes,
    wd.WeddingDate, wd.Venue,
    u.FullName AS ClientName,
    v.VendorName
  FROM bookings b
  JOIN wedding_details wd ON wd.WeddingID = b.WeddingID
  JOIN client_info ci ON ci.ClientID = wd.ClientID
  JOIN users_data u ON u.UserID = ci.UserID
  LEFT JOIN vendor_information v ON b.VendorID = v.VendorID
  ORDER BY b.BookingDate DESC
";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - View Bookings</title>
    <link rel="stylesheet" href="../css/admin-style.css">
</head>

<body>
    <div class="container">
        <h2>📋 All Client Bookings</h2>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Vendor</th>
                    <th>Wedding Date</th>
                    <th>Venue</th>
                    <th>Booking Date</th>
                    <th>Cost</th>
                    <th>Status</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    $count = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>{$count}</td>";
                        echo "<td>{$row['ClientName']}</td>";
                        echo "<td>{$row['VendorName']}</td>";
                        echo "<td>{$row['WeddingDate']}</td>";
                        echo "<td>{$row['Venue']}</td>";
                        echo "<td>{$row['BookingDate']}</td>";
                        echo "<td>₱" . number_format($row['Cost'], 2) . "</td>";
                        echo "<td>{$row['Status']}</td>";
                        echo "<td>{$row['Notes']}</td>";
                        echo "</tr>";
                        $count++;
                    }
                } else {
                    echo "<tr><td colspan='9' style='text-align:center;'>No bookings found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>