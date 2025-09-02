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
  <title>Samsara Event - Lanao Wedding Management</title>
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
      background: url('./images/grass-thumbnail.jpg') no-repeat center center;
      background-size: cover;
      border-radius: 10px;
      position: relative;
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
      .video-thumb,
      .carousel img {
        height: 200px;
      }

      .header h1 {
        font-size: 24px;
      }
    }
   .image-row {
  display: flex;
  gap: 25px;
  justify-content: center;
  flex-wrap: wrap;
  margin-top: 20px;
  margin-bottom: 40px; /* More space before next button */
}

.image-row img {
  width: 32%;
  height: 280px; /* Bigger height */
  object-fit: cover;
  border-radius: 15px;
  transition: transform 0.3s ease;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
}

.image-row img:hover {
  transform: scale(1.05);
}

.next-btn {
  display: block;
  margin: 0 auto;
  margin-top: 20px;
  background-color: #8b005d;
  color: white;
  border: none;
  padding: 12px 25px;
  border-radius: 30px;
  font-weight: bold;
  cursor: pointer;
}

.next-btn:hover {
  background-color: #650044;
}

@media screen and (max-width: 768px) {
  .image-row img {
    width: 100%;
    height: 200px;
  }

  .next-btn {
    margin-top: 30px;
  }
}


  </style>
</head>
<body>

  <div class="wrapper">
    <div class="header">
      <h1>Samsara Palace Event</h1>
    </div>

    <button class="back-btn" onclick="window.history.back()">← Back to Venues</button>
<div class="carousel-section">
  <h2>Sample Pictures</h2>
  <div class="image-row">
    <img src="./images/samsara1.jpg" alt="Samsara Hall 1" />
    <img src="./images/samsara2.jpg" alt="Samsara Hall 2" />
    
  </div>
  <a href="samsara_room.php">
    <button class="next-btn">Next →</button>
  </a>
</div>

</div>


        </div>
      </div>
    </div>
  </div>

  <script>
    const images = [
      './images/hall-preview.jpg',
      './images/floral-hall.jpg',
      './images/ceiling-chandelier.jpg'
    ];
    let index = 0;

    function nextImage() {
      index = (index + 1) % images.length;
      document.getElementById("carousel-img").src = images[index];
    }
  </script>

</body>
</html>
