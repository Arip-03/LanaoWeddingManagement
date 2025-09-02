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
  <title>Samsara Rooms</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: "Segoe UI", sans-serif;
      background: url("./images/background.png") no-repeat center center fixed;
      background-size: cover;
      padding: 40px;
      color: white;
    }

    .wrapper {
      max-width: 1100px;
      margin: auto;
      background: rgba(255, 255, 255, 0.15);
      border-radius: 30px;
      padding: 30px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      backdrop-filter: blur(6px);
    }

    .header {
      text-align: center;
      margin-bottom: 30px;
    }

    .header h1 {
      font-size: 30px;
      font-weight: bold;
      text-shadow: 1px 1px 2px #000;
    }

    .room-grid {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      justify-content: center;
      margin-bottom: 30px;
    }

    .room-card {
      width: 220px;
      background: rgba(0, 0, 0, 0.4);
      border-radius: 15px;
      overflow: hidden;
      cursor: pointer;
      transition: transform 0.2s ease;
    }

    .room-card:hover {
      transform: scale(1.03);
    }

    .room-card img {
      width: 100%;
      height: 140px;
      object-fit: cover;
    }

    .room-card p {
      padding: 10px;
      text-align: center;
      font-weight: bold;
      color: #fff;
    }

    .room-details {
      display: none;
      background: rgba(0, 0, 0, 0.5);
      padding: 20px;
      border-radius: 20px;
    }

    .room-details.active {
      display: block;
    }

    .room-details img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .room-details h2 {
      margin-bottom: 10px;
    }

    .room-details ul {
      margin-left: 20px;
    }

    .book-btn {
      margin-top: 20px;
      background-color: #d988a1;
      color: white;
      padding: 10px 20px;
      font-weight: bold;
      border: none;
      border-radius: 25px;
      cursor: pointer;
    }

    .book-btn:hover {
      background-color: #c26d8b;
    }

    @media (max-width: 768px) {
      .room-card {
        width: 100%;
      }

      .room-details img {
        height: 200px;
      }
    }
  </style>
</head>
<body>

  <div class="wrapper">
    <div class="header">
      <h1>Samsara Hotel Rooms</h1>
    </div>

    <!-- Room Preview Cards -->
    <div class="room-grid">
      <div class="room-card" onclick="showRoom('deluxe')">
        <img src="./images/room_deluxe.jpg.jpg" alt="Deluxe Room" />
        <p>Deluxe Room</p>
      </div>
      <div class="room-card" onclick="showRoom('suite')">
        <img src="./images/room_suite.jpg.jpg" alt="Executive Suite" />
        <p>Executive Suite</p>
      </div>
      <div class="room-card" onclick="showRoom('honeymoon')">
        <img src="./images//room_honeymoon.jpg.jpg" alt="Honeymoon Suite" />
        <p>Honeymoon Suite</p>
      </div>
    </div>

    <!-- Room Information Sections -->
    <div id="deluxe" class="room-details">
      <img src="./images/room_deluxe.jpg.jpg" alt="Deluxe Room">
      <h2>Deluxe Room</h2>
      <p>Perfect for wedding guests or small families.</p>
      <ul>
        <li>Queen-sized bed</li>
        <li>Private bathroom</li>
        <li>Mini fridge + flat-screen TV</li>
        <li>City view window</li>
      </ul>
     <a href="/LanaoWeddingSystem/client/client_booking.php">
  <button class="book-btn">Book Now</button>
</a>


    </div>

    <div id="suite" class="room-details">
      <img src="./images/room_suite.jpg.jpg" alt="Executive Suite">
      <h2>Executive Suite</h2>
      <p>Spacious suite for couples and VIPs.</p>
      <ul>
        <li>King-sized bed with couch area</li>
        <li>Walk-in closet + work desk</li>
        <li>Modern bath with tub</li>
      </ul>
      <a href="/LanaoWeddingSystem/client/client_booking.php">
  <button class="book-btn">Book Now</button>
</a>

    </div>

    <div id="honeymoon" class="room-details">
      <img src="./images/room_honeymoon.jpg.jpg" alt="Honeymoon Suite">
      <h2>Honeymoon Suite</h2>
      <p>Luxury and romance combined for newlyweds.</p>
      <ul>
        <li>Canopy king bed</li>
        <li>Jacuzzi bath with rose petal setup</li>
        <li>Private balcony + champagne gift</li>
      </ul>
      <a href="/LanaoWeddingSystem/client/client_booking.php">
  <button class="book-btn">Book Now</button>
</a>

    </div>

  </div>

  <script>
    function showRoom(roomId) {
      const rooms = document.querySelectorAll('.room-details');
      rooms.forEach(room => {
        room.classList.remove('active');
      });
      document.getElementById(roomId).classList.add('active');
    }
  </script>

</body>
</html>
