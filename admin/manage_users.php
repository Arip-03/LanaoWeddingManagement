<?php
session_start();
require '../inc/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}

$vendors = mysqli_query($conn, "
  SELECT vi.*, u.Email, u.FullName 
  FROM vendor_information vi
  JOIN users_data u ON vi.UserID = u.UserID
");

$clients = mysqli_query($conn, "
  SELECT ci.*, u.Email, u.FullName 
  FROM client_info ci
  JOIN users_data u ON ci.ClientID = u.ClientID
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <link rel="stylesheet" href="../css/admin-style.css">
</head>

<body>
    <div class="container">
        <h1>👤 Manage Users</h1>

        <section class="user-section">
            <h2>📦 Registered Vendors</h2>
            <table>
                <thead>
                    <tr>
                        <th>Vendor Name</th>
                        <th>Service</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($v = mysqli_fetch_assoc($vendors)) : ?>
                        <tr>
                            <td><?= $v['VendorName'] ?></td>
                            <td><?= $v['ServiceType'] ?></td>
                            <td><?= $v['ContactInfo'] ?></td>
                            <td><?= $v['Email'] ?></td>
                            <td><?= $v['Address'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

        <section class="user-section">
            <h2>📦 Registered Clients</h2>
            <table>
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Date Registered</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($c = mysqli_fetch_assoc($clients)) : ?>
                        <tr>
                            <td><?= $c['FullName'] ?></td>
                            <td><?= $c['Phone'] ?></td>
                            <td><?= $c['Email'] ?></td>
                            <td><?= $c['address'] ?></td>
                            <td><?= $c['DateRegistered'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

        <a href="admin_home.php" class="back-btn">⬅ Back to Dashboard</a>
    </div>
</body>

</html>