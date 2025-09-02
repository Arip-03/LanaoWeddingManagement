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
  <title>Noryasmin Event - Lanao Wedding Management</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: "Segoe UI", sans-serif;
      background: url("./images/background.png") no-repeat center center fixed;
      background-size: cover;
      padding: 40px;
    }

    .wrapper {
      max-width: 1100px;
      margin: auto;
      background: rgba(255, 255, 255, 0.15);
      border-radius: 30px;
      overflow: hidden;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.25);
      backdrop-filter: blur(6px);
      padding: 30px;
    }

    .header {
      text-align: center;
      margin-bottom: 30px;
      color: white;
      text-shadow: 1px 1px 2px #000;
    }

    .header h1 {
      font-size: 32px;
      font-weight: bold;
      text-transform: uppercase;
    }

    .back-btn {
      background-color: #d988a1;
      color: white;
      border: none;
      padding: 10px 25px;
      font-weight: bold;
      border-radius: 25px;
      cursor: pointer;
      margin-bottom: 20px;
    }

    .back-btn:hover {
      background-color: #c26d8b;
    }

    .event-content {
      display: flex;
      flex-direction: column;
      gap: 30px;
    }

    .video-section, .carousel-section {
      width: 100%;
      background: rgba(0, 0, 0, 0.4);
      border-radius: 20px;
      padding: 20px;
      color: white;
    }

    .video-thumb {
      width: 100%;
      height: 300px;
      background: url('./images/noryasmin.jpg') no-repeat center center;
      background-size: cover;
      border-radius: 10px;
      position: relative;
    }

    .video-thumb::after {
      content: "NORYASMIN FUNCTION HALL";
      position: absolute;
      bottom: 10px;
      left: 15px;
      font-size: 16px;
      font-weight: bold;
      background: rgba(0,0,0,0.6);
      padding: 6px 12px;
      border-radius: 5px;
    }

    .carousel {
      position: relative;
    }

    .carousel img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 10px;
    }

    .next-btn {
      position: absolute;
      bottom: 10px;
      right: 10px;
      background-color: #8b005d;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 30px;
      cursor: pointer;
    }

    .next-btn:hover {
      background-color: #650044;
    }

    @media (max-width: 768px) {
      .video-thumb, .carousel img {
        height: 200px;
      }

      .header h1 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

  <div class="wrapper">
    <div class="header">
      <h1>Noryasmin Function Hall</h1>
    </div>

    <button class="back-btn" onclick="window.history.back()">← Back to Venues</button>

    <div class="event-content">
      
      <div class="video-section">
        <h2>Sample Video</h2>
        <div class="video-thumb"></div>
      </div>

     
      <div class="carousel-section">
        <h2>Sample Picture</h2>
        <div class="carousel">
          <img id="carousel-img" src="./images/noryasmin.jpg" alt="Noryasmin Hall" />
          <button class="next-btn" onclick="nextImage()">Next →</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    const images = [
      './images/noryasmin.jpg',
      './images/noryasmin_inside.jpg',
      './images/noryasmin_decor.jpg'
    ];
    let index = 0;

    function nextImage() {
      index = (index + 1) % images.length;
      document.getElementById("carousel-img").src = images[index];
    }
  </script>

</body>
</html>
