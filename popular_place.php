<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
  header("Location: login.html");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Popular Place - Lanao Wedding Management</title>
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
    background-attachment: fixed;
    padding: 40px 20px;
    }


    .container {
      display: flex;
      max-width: 1100px;
      width: 100%;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 30px;
      overflow: hidden;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
      backdrop-filter: blur(5px);
    }

    .container img {
      width: 50%;
      object-fit: cover;
    }

    .description {
      width: 50%;
      padding: 40px;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: rgba(0, 0, 0, 0.4);
    }

    .description h2 {
      font-size: 24px;
      font-weight: bold;
      color: #fff;
      text-decoration: underline;
      margin-bottom: 20px;
    }

    .description p {
      font-size: 16px;
      line-height: 1.6;
    }

    .visit-btn {
      margin-top: 30px;
      padding: 10px 25px;
      background-color: #d988a1;
      color: white;
      border: none;
      border-radius: 25px;
      font-weight: bold;
      cursor: pointer;
      align-self: start;
    }

    .visit-btn:hover {
      background-color: #c26d8b;
    }

    @media screen and (max-width: 768px) {
      .container {
        flex-direction: column;
      }

      .container img,
      .description {
        width: 100%;
      }
    }
    .wrapper {
  display: flex;
  flex-direction: column;
  gap: 40px;
  max-width: 1100px;
  margin: auto;
}

  </style>
</head>
<body>
  <body>
  <div class="wrapper">
    <div class="container">
      <img src="./images/samsara.jpg" alt="Samsara Palace" />
      <div class="description">
        <h2>Description</h2>
        <p>
          <strong>Samsara Palace Hotel and Events</strong> is the newest grandeur site in Marawi City.
          <br /><br />
          The establishment will soon open on <strong>March 31, 2020</strong> to accommodate your next big event.
          Be it a wedding, kanduri, etc., we wish to give you a marvelous celebration.
        </p>
        <a href="samsara_event.php">
  <button class="visit-btn">Visit Us</button>
</a>

      </div>
    </div>
    <div class="container">
      <img src="./images/janna.jpg" alt="Lakeview Resort" />
      <div class="description">
        <h2>Description</h2>
        <p>
          <strong>Prencess Jannah Wedding Resort</strong> in Ragayan, Marantao LDS, is your premier venue for weddings and events. Enjoy exceptional catering and design services.
          <br /><br />
         Where every occasion becomes a celebration and every dream comes to life
        </p>
        <a href="jannah_event.php">
  <button class="visit-btn">Visit Us</button>
</a>
      </div>
    </div>
    <div class="container">
      <img src="./images/janna.jpg" alt="Lakeview Resort" />
      <div class="description">
        <h2>Description</h2>
        <p>
          <strong>Noryasmin Function Hall </strong> in Daanaingud, Marantao LDS, is your premier venue for weddings and events. Enjoy exceptional catering and design services.
          <br /><br />
         Where every occasion becomes a celebration and every dream comes to life
        </p>
        <a href="noryasmin_event.php">
  <button class="visit-btn">Visit Us</button>
</a>
      </div>
    </div>
  </div>
   
 
  
</body>

</body>
</html>
