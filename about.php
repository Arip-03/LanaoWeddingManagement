<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>About Us • Lanao Wedding Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: url('./images/background.png') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #333;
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

        .container {
            max-width: 900px;
            margin: 80px auto;
            background: rgba(255, 255, 255, 0.2);

            padding: 40px 50px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(5px);

        }


        h1 {
            color: gray;

            font-size: 32px;
            margin-bottom: 20px;
            text-align: center;
        }

        p {
            font-size: 17px;
            line-height: 1.7;
            margin-bottom: 15px;
            text-align: justify;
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

            .container {
                padding: 25px;
                margin: 40px 20px;
            }

            h1 {
                font-size: 26px;
            }

            p {
                font-size: 15px;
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
            <a href="auth/logout.php" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
        </div>
    </div>

    
    <div class="container">
        <h1><b>About Us</b></h1>
        <p>
            Welcome to <strong>Lanao Wedding Management</strong> — your trusted partner in planning unforgettable weddings in Lanao del Sur.
        </p>
        <p>
            Our platform is designed to simplify the process of connecting clients with the best wedding vendors. From booking venues to finalizing payments, everything can be managed in one place.
        </p>
        <p>
            Whether you're a client looking to plan your dream wedding or a vendor offering services, we provide a seamless experience with complete transparency and ease of access.
        </p>
        <p>
            Thank you for trusting us to be part of your special day. 💍
        </p>
    </div>

</body>

</html>