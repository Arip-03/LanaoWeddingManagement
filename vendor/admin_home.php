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
    <meta charset="UTF-8" />
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/admin-style.css" />
</head>

<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Welcome, <?= $_SESSION['name'] ?>!</h1>
            <form method="POST" action="../auth/logout.php">
                <button class="logout-btn">Logout</button>
            </form>
        </div>

        <div class="admin-section">
            <h2>📊 Admin Dashboard</h2>
            <div class="admin-grid">
                <a href="../admin/manage_bookings.php" class="admin-card">📋 Manage Bookings</a>
                <a href="../admin/manage_clients.php" class="admin-card">👤 View Clients</a>
                <a href="../admin/manage_vendors.php" class="admin-card">🏢 View Vendors</a>
                <a href="../admin/manage_payments.php" class="admin-card">💳 View Payments</a>
            </div>
        </div>
    </div>
</body>

</html>