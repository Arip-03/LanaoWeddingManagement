<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Lanao Wedding Management</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Segoe UI", sans-serif;
      background: url("./images/background.png");
      background-size: cover;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .navbar {
      width: 100%;
      padding: 20px 60px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: rgba(206, 206, 206, 0.4);
    }

    .navbar-left {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .logo {
      height: 50px;
    }

    .text-group {
      display: flex;
      flex-direction: column;
      color: white;
    }

    .text-group h2 {
      font-size: 20px;
      margin: 0;
    }

    .text-group p {
      font-size: 14px;
      color: yellow;
      margin-top: 2px;
    }

    .navbar-right a {
      margin-left: 30px;
      color: white;
      text-decoration: none;
      font-weight: bold;
    }

    .navbar-right a:hover {
      text-decoration: underline;
    }

    .hero {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: white;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.6);
      padding: 20px;
    }

    .hero h1 {
      font-size: 48px;
      margin-bottom: 10px;
    }

    .hero p {
      font-size: 35px;
      margin-bottom: 20px;
    }

    .btn {
      padding: 12px 30px;
      background-color: #333;
      color: white;
      border-radius: 30px;
      border: none;
      font-weight: bold;
      cursor: pointer;
      margin-bottom: 20px;
    }

    .footer-link {
      color: black;
      font-size: 16px;
      text-shadow: none;
    }

    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        align-items: flex-start;
        padding: 20px;
      }

      .navbar-right {
        margin-top: 10px;
      }

      .hero h1 {
        font-size: 36px;
      }

      .btn {
        padding: 10px 20px;
      }
    }
  </style>
</head>

<body>

 
  <div class="navbar">
    <div class="navbar-left">
      <img src="./images/logo.png" alt="Logo" class="logo" />
      <div class="text-group">
        <h2>Lanao Wedding Management</h2>
        <p>Planning and Management</p>
      </div>
    </div>
    <div class="navbar-right">
      <a href="index.php">Home</a>
      <a href="about.php">About Us</a>
      <a href="popular_place.php">Events</a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="auth/logout.php" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
      <?php else: ?>
        <a href="auth/login.php">Login</a>
      <?php endif; ?>
    </div>
  </div>


  <div class="hero">
    <h1>Weddings</h1>
    <p>THE PERFECT LOCATION FOR YOUR SPECIAL DAY</p>
    <a href="popular_place.php">
      <button class="btn">Popular Place</button>
    </a>
  </div>

</body>

</html>