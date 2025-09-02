<?php
require '../inc/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = $_POST['fullname'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $vendorName = $_POST['vendorName'];
  $service = $_POST['serviceType'];
  $contact = $_POST['contactInfo'];
  $address = $_POST['address'];
  $role = 2;

  
  $check = mysqli_query($conn, "SELECT * FROM users_data WHERE Email = '$email'");
  if (mysqli_num_rows($check) > 0) {
    echo "<script>alert('This email is already registered. Please use a different one.'); window.history.back();</script>";
    exit;
  }

  $stmt = $conn->prepare("INSERT INTO users_data (FullName, Email, PasswordHash, RoleID) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("sssi", $name, $email, $password, $role);
  $stmt->execute();
  $userID = $conn->insert_id;

  $stmt2 = $conn->prepare("INSERT INTO vendor_information (UserID, VendorName, ServiceType, ContactInfo, Address, RoleID) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt2->bind_param("issssi", $userID, $vendorName, $service, $contact, $address, $role);
  $stmt2->execute();
  
  header("Location: ../login.html?registered=1");
  exit;


  
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Vendor Signup</title>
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
      <h3>Register as Vendor</h3>
      <form method="POST">
        <div class="form-group"><i class="fa fa-user"></i><input type="text" name="fullname" placeholder="Full Name" required></div>
        <div class="form-group"><i class="fa fa-envelope"></i><input type="email" name="email" placeholder="Email" required></div>
        <div class="form-group"><i class="fa fa-lock"></i><input type="password" name="password" placeholder="Password" required></div>
        <div class="form-group"><i class="fa fa-briefcase"></i><input type="text" name="vendorName" placeholder="Vendor Business Name" required></div>
        <div class="form-group"><i class="fa fa-cogs"></i><input type="text" name="serviceType" placeholder="Service Type (e.g. Catering)" required></div>
        <div class="form-group"><i class="fa fa-phone"></i><input type="text" name="contactInfo" placeholder="Contact Info" required></div>
        <div class="form-group"><i class="fa fa-map-marker-alt"></i><input type="text" name="address" placeholder="Address" required></div>
        <button type="submit">Register</button>
        <p class="footer-text">Already have an account? <a href="../login.html">Login here</a></p>
      </form>
    </div>
  </div>
</body>

</html>