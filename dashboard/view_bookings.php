<?php
session_start();
require '../inc/db_connection.php';

// Admin role check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}

// Booking query
$sql = "SELECT 
    b.BookingID AS booking_id,
    c.ClientID AS client_name,
    v.VendorName AS vendor_name,
    b.status,
    w.WeddingDate AS wedding_date,
    
    b.BookingDate AS date_booked
FROM bookings b
JOIN wedding_details w ON b.WeddingID = w.WeddingID
LEFT JOIN client_info c ON w.ClientID = c.ClientID
LEFT JOIN vendor_information v ON b.VendorID = v.VendorID
ORDER BY b.BookingDate DESC;
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin • View Bookings</title>
    <link rel="stylesheet" href="../css/admin-style.css"> <!-- Optional if you're using a shared CSS file -->

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: url('../images/background.png') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            padding: 30px 40px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 28px;
            color: #6c5ce7;
            margin-bottom: 25px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
            border-radius: 10px;
            overflow: hidden;
            background-color: white;
        }

        th,
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #6c5ce7;
            color: white;
        }

        tr:hover {
            background-color: #f4f1ff;
        }

        .status-completed {
            background-color: #d4edda;
            color: #2e7d32;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
        }

        .status-inprogress {
            background-color: #cce5ff;
            color: #004085;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
        }

        .assign-btn {
            background-color: #6c5ce7;
            color: white;
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
        }

        .assign-btn:hover {
            background-color: #4834d4;
        }

        .back-btn {
            margin-top: 20px;
            display: inline-block;
            text-decoration: none;
            color: #fff;
            background-color: #6c5ce7;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .back-btn:hover {
            background-color: #4834d4;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>📋 Wedding Booking Records</h1>

        <table>
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Client</th>
                    <th>Vendor</th>
                    <th>Wedding Date</th>
                    <th>Date Booked</th>
                    <th>Status</th>
                    <th>Action</th> <!-- ✅ NEW -->
                </tr>

            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php if (empty($row['vendor_name'])): ?>
                                    <a href="assign_vendor.php?booking_id=<?= $row['booking_id'] ?>">Assign</a>
                                <?php else: ?>
                                    <i>Assigned</i>
                                <?php endif; ?>
                            </td>

                            <td><?= htmlspecialchars($row['booking_id']) ?></td>
                            <td><?= htmlspecialchars($row['client_name']) ?></td>
                            <td><?= $row['vendor_name'] ? htmlspecialchars($row['vendor_name']) : '<i>Unassigned</i>' ?></td>
                            <td><?= htmlspecialchars($row['wedding_date']) ?></td>
                            <td><?= htmlspecialchars($row['date_booked']) ?></td>
                            <td class="<?php
                                        if ($row['status'] === 'Completed') echo 'status-completed';
                                        elseif ($row['status'] === 'In Progress') echo 'status-inprogress';
                                        else echo 'status-pending';
                                        ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No bookings found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a class="back-btn" href="admin_home.php">⬅ Back to Dashboard</a>
    </div>

</body>

</html>