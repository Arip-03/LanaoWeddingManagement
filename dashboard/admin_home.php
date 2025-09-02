<?php
session_start();
require '../inc/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            background: url('../images/background.png') no-repeat center center fixed;
            background-size: cover;
        }

        .admin-header {
            background-color: rgba(108, 92, 231, 0.95);
            padding: 20px 40px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .logo-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .site-logo {
            height: 45px;
            width: auto;
            border-radius: 8px;
            background-color: white;
            padding: 4px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .admin-header h1 {
            margin: 0;
            font-size: 24px;
        }

        .logout-btn {
            background-color: #fff;
            color: #6c5ce7;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #e6e6ff;
        }

        .admin-container {
            max-width: 1200px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px 40px;
            border-radius: 16px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
        }

        .summary-cards {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            flex: 1 1 23%;
            background: darkgray;
            border-left: 6px solid #6c5ce7;
            padding: 20px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .card span {
            font-size: 24px;
            display: block;
            margin-top: 10px;
            color: #333;
        }

        .admin-section h2 {
            font-size: 20px;
            margin-bottom: 20px;
            color: #6c5ce7;
        }

        .admin-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .admin-card {
            display: block;
            background-color: #6c5ce7;
            color: #fff;
            text-decoration: none;
            padding: 20px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
            transition: background 0.3s ease;
        }

        .admin-card:hover {
            background-color: #4834d4;
        }

        @media (max-width: 768px) {
            .summary-cards {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <header class="admin-header">
        <div class="logo-title">
            <img src="../images/logo.png" alt="Logo" class="site-logo">
            <h1>Lanao Wedding Administritor </h1>
        </div>
        <form method="POST" action="../auth/logout.php">
            <button class="logout-btn">Logout</button>
        </form>
    </header>

    <div class="admin-container">

        <?php
        $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings"))['total'];
        $pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS pending FROM bookings WHERE Status = 'Pending'"))['pending'];
        $inProgress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS progress FROM bookings WHERE Status = 'In Progress'"))['progress'];
        $completed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS completed FROM bookings WHERE Status = 'Completed'"))['completed'];
        ?>

        <div class="summary-cards">
            <div class="card total">📊 Total Bookings<br><span><?= $total ?></span></div>
            <div class="card pending">🕒 Pending<br><span><?= $pending ?></span></div>
            <div class="card progress">⚙️ In Progress<br><span><?= $inProgress ?></span></div>
            <div class="card completed">✅ Completed<br><span><?= $completed ?></span></div>
        </div>

        <section class="admin-section">
            <h2>📋 Quick Actions</h2>
            <div class="admin-cards">
                <a href="manage_clients.php" class="admin-card">👤 Manage Clients</a>
                <a href="manage_vendors.php" class="admin-card">🧑‍🔧 Manage Vendors</a>
                <a href="view_bookings.php" class="admin-card">💍 View Bookings</a>
                <a href="manage_payments.php" class="admin-card">💳 View Payments</a>
                <a href="assign_vendor.php" class="admin-card">🔗 Assign Vendors</a>
            </div>
        </section>
    </div>

</body>

</html>