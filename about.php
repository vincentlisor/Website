<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Healthy Bites</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .back-arrow {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 40px;
            height: 40px;
            cursor: pointer;
        }

        .about-container {
            padding: 20px;
            margin-top: 60px; 
            text-align: center;
        }

        .logo {
            width: 150px;
            height: auto;
            margin-bottom: 20px;
        }

        .banner {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            margin-bottom: 30px;
        }

        .about-text {
            font-size: 1.2rem;
            color: #333;
            line-height: 1.6;
            max-width: 900px;
            margin: 0 auto;
            text-align: left;
        }

        footer {
            width: 100%;
            background-color: #333;
            color: white;
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            text-align: center;
        }

        footer .footer-left,
        footer .footer-right {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        footer .footer-left p,
        footer .footer-right p {
            margin-bottom: 10px;
            font-size: 14px;
        }

        footer .footer-left {
            grid-column: 1;
        }

        footer .footer-right {
            grid-column: 2;
        }

        footer .footer-left p,
        footer .footer-right p {
            text-align: center;
        }

        footer .footer-right a {
            color: #fff;
            text-decoration: none;
        }

        footer .footer-right a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<a href="index.php">
    <img src="food_images/arrow_icon.png" alt="Back to Home" class="back-arrow">
</a>

<div class="about-container">
    <img src="logo.jpg" alt="Logo" class="logo">
    <img src="food_images/banner.png" alt="Banner" class="banner">

    <div class="about-text">
        <h2>About Healthy Bites</h2>
        <p>
            Healthy Bites is an online marketplace dedicated to providing customers with a wide variety of high-quality beverages, snacks, and other food items. Our goal is to bring together the best flavors and deliver them to your doorstep, providing you with an exceptional experience every time you shop with us.
        </p>
        <p>
            We offer a diverse selection of products, ranging from refreshing cold drinks to delightful snacks, all sourced from trusted suppliers. Whether you're looking to quench your thirst or satisfy your cravings, Healthy Bites is the place to be. Our commitment to quality, customer satisfaction, and fast delivery ensures that your shopping experience is always smooth and enjoyable.
        </p>
        <p>
            Join us as we continue to grow and bring more delicious options to your doorstep. Thank you for choosing Healthy Bites – your go-to destination for all things delicious!
        </p>
    </div>
</div>

<footer>
    <div class="footer-left">
        <p>&copy; 2024 Healthy Bites</p>
    </div>
    <div class="footer-right">
        <p>Follow us on:</p>
        <a href="#">Facebook</a>  <a href="#">Instagram</a>  <a href="#">Twitter</a>
    </div>
</footer>

</body>
</html>
