<?php
session_start();
require '../inc/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];
  $role = $_POST['role'];

  $stmt = $conn->prepare("SELECT * FROM users_data WHERE Email = ? AND roleID = ?");
  $stmt->bind_param("si", $email, $role);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($row = $result->fetch_assoc()) {
    if (password_verify($password, $row['PasswordHash'])) {
      $_SESSION['user_id'] = $row['UserID'];
      $_SESSION['role'] = $row['roleID'];
      $_SESSION['name'] = $row['FullName'];

      if ($row['roleID'] == 1) {
        header("Location: ../index.php");
      } elseif ($row['roleID'] == 2) {
        header("Location: ../dashboard/vendor_home.php");
      } elseif ($row['roleID'] == 3) {
        header("Location: ../dashboard/admin_home.php");
      } else {
        echo "Unknown role.";
      }
    } else {
      echo "Incorrect password.";
    }
  } else {
    echo "User not found.";
  }
}
