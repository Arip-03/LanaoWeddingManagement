<?php
session_start();
require '../inc/db_connection.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}


$bookingID = isset($_GET['booking_id']) ? (int) $_GET['booking_id'] : 0;


$vendors = $conn->query("SELECT VendorID, VendorName FROM vendor_information");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $selectedVendor = $_POST['vendor_id'];

    
    $stmt = $conn->prepare("UPDATE bookings SET VendorID = ? WHERE BookingID = ?");
    $stmt->bind_param("ii", $selectedVendor, $bookingID);
    if ($stmt->execute()) {
        header("Location: view_bookings.php?msg=assigned");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Assign Vendor</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f7f7f7;
            padding: 40px;
        }

        .box {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ddd;
        }

        h2 {
            margin-bottom: 20px;
        }

        select,
        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            font-size: 16px;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #6c5ce7;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="box">
        <h2>Assign Vendor to Booking #<?= htmlspecialchars($bookingID) ?></h2>

        <form method="POST">
            <label>Select Vendor:</label>
            <select name="vendor_id" required>
                <option value="">-- Choose a Vendor --</option>
                <?php while ($row = $vendors->fetch_assoc()): ?>
                    <option value="<?= $row['VendorID'] ?>"><?= htmlspecialchars($row['VendorName']) ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Assign Vendor</button>
        </form>

        <a href="view_bookings.php">⬅ Back to Booking List</a>
    </div>
</body>

</html>