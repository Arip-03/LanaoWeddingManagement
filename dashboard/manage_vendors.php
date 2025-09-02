<?php
session_start();
require '../inc/db_connection.php';

// Admin access only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch vendors
$sql = "SELECT VendorID, VendorName, ServiceType, ContactInfo, Address FROM vendor_information ORDER BY VendorID DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Vendors</title>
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
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            background-color: white;
        }

        th,
        td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #6c5ce7;
            color: white;
        }

        tr:hover {
            background-color: #f4f1ff;
        }

        .action-btn {
            padding: 6px 12px;
            background-color: #6c5ce7;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            margin-right: 5px;
        }

        .action-btn.delete {
            background-color: #e74c3c;
        }

        .back-btn {
            margin-top: 25px;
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
        <h1>Manage Vendors</h1>

        <table>
            <thead>
                <tr>
                    <th>Vendor Name</th>
                    <th>Service Type</th>
                    <th>Contact Info</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['VendorName']) ?></td>
                            <td><?= htmlspecialchars($row['ServiceType']) ?></td>
                            <td><?= htmlspecialchars($row['ContactInfo']) ?></td>
                            <td><?= htmlspecialchars($row['Address']) ?></td>
                            <td>
                                <a href="#" class="action-btn">Edit</a>
                                <a href="#" class="action-btn delete">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No vendors found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a class="back-btn" href="admin_home.php">⬅ Back to Dashboard</a>
    </div>

</body>

</html>