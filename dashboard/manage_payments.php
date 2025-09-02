<?php
session_start();
require '../inc/db_connection.php';

// Admin only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch payments with wedding and client details
$sql = "SELECT 
            p.PaymentID,
            p.AmountPaid,
            p.PaymentDate,
            p.PaymentMethod,
            w.WeddingDate,
            u.FullName AS client_name,
            b.Cost
        FROM payments p
        LEFT JOIN wedding_details w ON p.WeddingID = w.WeddingID
        LEFT JOIN client_info ci ON w.ClientID = ci.ClientID
        LEFT JOIN users_data u ON ci.userID = u.UserID
        LEFT JOIN bookings b ON b.WeddingID = w.WeddingID
        ORDER BY p.PaymentDate DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Payments</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            padding: 40px;
            background: url('../images/background.png') no-repeat center center fixed;
            background-size: cover;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: rgba(255, 255, 255, 0.96);
            padding: 30px 40px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #6c5ce7;
            font-size: 28px;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
        }

        th,
        td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background-color: #6c5ce7;
            color: #fff;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        td {
            font-size: 14px;
            color: #333;
        }

        tr:hover {
            background-color: #f8f6ff;
        }

        .back-btn {
            margin-top: 30px;
            display: inline-block;
            text-decoration: none;
            color: #fff;
            background-color: #6c5ce7;
            padding: 10px 22px;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s ease;
        }

        .back-btn:hover {
            background-color: #4834d4;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            table {
                font-size: 13px;
            }

            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Payment Records</h1>

        <table>
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Wedding Date</th>
                    <th>Booking Cost</th>
                    <th>Amount Paid</th>
                    <th>Payment Method</th>
                    <th>Payment Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['client_name'] ?? 'Unknown') ?></td>
                            <td><?= htmlspecialchars($row['WeddingDate']) ?></td>
                            <td>₱<?= number_format($row['Cost'] ?? 0, 2) ?></td>
                            <td>₱<?= number_format($row['AmountPaid'], 2) ?></td>
                            <td><?= htmlspecialchars($row['PaymentMethod']) ?></td>
                            <td><?= htmlspecialchars($row['PaymentDate']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #999;">No payment records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>

        <a class="back-btn" href="admin_home.php">⬅ Back to Dashboard</a>
    </div>
</body>

</html>