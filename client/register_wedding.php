<?php
session_start();
require '../inc/db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
  header("Location: ../auth/login.php");
  exit;
}

$userId = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT ClientID FROM client_info WHERE UserID = $userId");
$row = mysqli_fetch_assoc($result);
$clientID = $row['ClientID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $weddingDate = $_POST['wedding_date'];
  $venue = $_POST['venue'];
  $theme = $_POST['theme'];

  $insert = $conn->prepare("INSERT INTO wedding_details (ClientID, WeddingDate, Venue, Theme, Status)
                            VALUES (?, ?, ?, ?, 'Pending')");
  $insert->bind_param("isss", $clientID, $weddingDate, $venue, $theme);
  $insert->execute();

  header("Location: client_booking.php");
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register Wedding</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background: url("../images/background.png");
      background-size: cover;
      background-attachment: fixed;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .form-container {
      width: 450px;
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(6px);
      border-radius: 20px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
      padding: 30px 40px;
      color: #333;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #8b005d;
    }

    label {
      font-weight: bold;
      margin-top: 15px;
      display: block;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin-top: 8px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
    }

    button {
      width: 100%;
      margin-top: 25px;
      padding: 12px;
      background-color: #8b005d;
      color: white;
      border: none;
      border-radius: 25px;
      font-weight: bold;
      cursor: pointer;
      font-size: 16px;
    }

    button:hover {
      background-color: #650044;
    }

    @media (max-width: 500px) {
      .form-container {
        width: 90%;
      }
    }
  </style>
</head>
<body>

<div class="form-container">
  <h2>💒 Register Wedding Details</h2>
  <form method="POST">
    <label>Wedding Date:</label>
    <input type="date" name="wedding_date" required>

    <label>Venue:</label>
    <select name="venue" required>
      <option value="">-- Select Venue --</option>
      <option value="Samsara Palace Hotel">Samsara Palace Hotel</option>
      <option value="Princess Jannah Resort">Princess Jannah Resort</option>
      <option value="Noryasmin Function Hall">Noryasmin Function Hall</option>
    </select>

    <label>Theme:</label>
    <select name="theme" required>
      <option value="">-- Select Theme --</option>
      <option value="Floral Fantasy">Floral Fantasy</option>
      <option value="Classic Elegance">Classic Elegance</option>
      <option value="Garden Romance">Garden Romance</option>
      <option value="Rustic Modern">Rustic Modern</option>
    </select>

    <button type="submit">Register</button>
  </form>
</div>

</body>
</html>
