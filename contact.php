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
    <title>Contact Us - Healthy Bites</title>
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

        header {
            background-color: #333;
            color: white;
            padding: 15px;
            text-align: center;
            position: relative;
        }

        header .back-arrow {
            position: absolute;
            top: 15px;
            left: 15px;
            cursor: pointer;
        }

        header .back-arrow img {
            width: 30px;
            height: 30px;
        }

        .contact-container {
            padding: 40px 20px;
            text-align: center;
        }

        .contact-info {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 40px;
        }

        .contact-item {
            text-align: left;
            font-size: 1.2rem;
            color: #333;
        }

        .contact-item h3 {
            margin-bottom: 10px;
            color: #007bff;
        }

        .contact-item p {
            margin: 5px 0;
        }

        .contact-form {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
        }

        .contact-form button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1.1rem;
            cursor: pointer;
        }

        .contact-form button:hover {
            background-color: #0056b3;
        }

        footer {
            width: 100%;
            background-color: #333;
            color: white;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="back-arrow">
        <img src="food_images/arrow_icon.png" alt="Back to Home">
    </a>
    <h1>Contact Us - Healthy Bites</h1>
</header>

<div class="contact-container">
    <div class="contact-info">
        <div class="contact-item">
            <h3>Customer Support</h3>
            <p>Email: support@healthybites.com</p>
            <p>Phone: (+63) 0985-654-321</p>
            <p>Available: 9:00 AM - 6:00 PM (Mon-Fri)</p>
        </div>

        <div class="contact-item">
            <h3>Business Inquiries</h3>
            <p>Email: business@healthybites.com</p>
            <p>Phone: (+63) 0985-654-3210</p>
            <p>Available: 9:00 AM - 6:00 PM (Mon-Fri)</p>
        </div>
    </div>

    <div class="contact-form">
        <h2>Send Us a Message</h2>
        <form action="submit_contact.php" method="POST" id="contactForm">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Your Email</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Your Message</label>
            <textarea id="message" name="message" rows="5" required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </div>
</div>

<footer>
    <p>&copy; 2024 Healthy Bites. All rights reserved.</p>
</footer>

<script>
    document.getElementById("contactForm").addEventListener("submit", function(event) {
        event.preventDefault(); 
        alert("Your message has been sent successfully!");
        document.getElementById("contactForm").reset();
    });
</script>

</body>
</html>
