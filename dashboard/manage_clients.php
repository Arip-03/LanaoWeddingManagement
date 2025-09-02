<?php
session_start();
require '../inc/db_connection.php';

// Must be admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch all clients
$sql = "SELECT 
    c.ClientID,
    u.FullName,
    u.Email,
    c.Phone,
    c.address,
    c.DateRegistered
FROM client_info c
JOIN users_data u ON c.userID = u.UserID
ORDER BY c.DateRegistered DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Clients</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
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
            background: rgba(255, 255, 255, 0.96);
            padding: 30px 40px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #6c5ce7;
            font-size: 28px;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
            border-radius: 10px;
            overflow: hidden;
            background: white;
        }

        th,
        td {
            padding: 14px 16px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #6c5ce7;
            color: #fff;
            text-align: left;
        }

        tr:hover {
            background-color: #f4f1ff;
        }

        .action-btn {
            background-color: #6c5ce7;
            color: #fff;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .action-btn:hover {
            background-color: #4834d4;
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
        <h1> Manage Clients</h1>

        <table>
            <thead>
                <tr>
                    <th>Client ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Date Registered</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['ClientID']) ?></td>
                            <td><?= htmlspecialchars($row['FullName']) ?></td>
                            <td><?= htmlspecialchars($row['Email']) ?></td>
                            <td><?= htmlspecialchars($row['Phone']) ?></td>
                            <td><?= htmlspecialchars($row['address']) ?></td>
                            <td><?= htmlspecialchars($row['DateRegistered']) ?></td>
                            <td>
                                <a class="action-btn" href="client_bookings.php?client_id=<?= $row['ClientID'] ?>">View Bookings</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No clients found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a class="back-btn" href="admin_home.php">⬅ Back to Dashboard</a>
    </div>

</body>

</html>