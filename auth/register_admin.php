<?php
require '../inc/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = $_POST['fullname'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $level = $_POST['adminLevel'];
  $title = $_POST['positionTitle'];
  $role = 3;

  $stmt = $conn->prepare("INSERT INTO users_data (FullName, Email, PasswordHash, RoleID) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("sssi", $name, $email, $password, $role);
  $stmt->execute();
  $userID = $conn->insert_id;

  $stmt2 = $conn->prepare("INSERT INTO admins (UserID, AdminLevel, PositionTitle, AssignedDate, RoleID) VALUES (?, ?, ?, NOW(), ?)");
  $stmt2->bind_param("issi", $userID, $level, $title, $role);
  $stmt2->execute();

  header("Location: ../login.html");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Signup</title>
  <link rel="stylesheet" href="../css/auth-style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>
  <div class="auth-wrapper">
    <div class="left-panel">
      <img src="../images/logo.png" alt="Logo" />
      <h2>Lanao Wedding Management</h2>
      <p>Planning and Management</p>
    </div>
    <div class="right-panel">
      <h3>Register as Admin</h3>
      <form method="POST">
        <div class="form-group"><i class="fa fa-user"></i><input type="text" name="fullname" placeholder="Full Name" required></div>
        <div class="form-group"><i class="fa fa-envelope"></i><input type="email" name="email" placeholder="Email" required></div>
        <div class="form-group"><i class="fa fa-lock"></i><input type="password" name="password" placeholder="Password" required></div>
        <div class="form-group"><i class="fa fa-layer-group"></i><input type="text" name="adminLevel" placeholder="Admin Level" required></div>
        <div class="form-group"><i class="fa fa-briefcase"></i><input type="text" name="positionTitle" placeholder="Position Title" required></div>
        <button type="submit">Register</button>
        <p class="footer-text">Already have an account? <a href="../login.html">Login here</a></p>
      </form>
    </div>
  </div>
</body>
</html>
