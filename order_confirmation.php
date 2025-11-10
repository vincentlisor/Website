<?php
session_start();

// Set timezone to Philippine time
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

function groupCartItems($cart) {
    $grouped = [];
    
    foreach ($cart as $item) {
        $name = $item['name'];
        $price = $item['price'];
        
        if (isset($grouped[$name])) {
            $grouped[$name]['quantity']++;
            $grouped[$name]['total_price'] += $price;
        } else {
            $grouped[$name] = [
                'name' => $name,
                'price' => $price,
                'quantity' => 1,
                'total_price' => $price
            ];
        }
    }
    
    return $grouped;
}

$grouped_cart_items = groupCartItems($cart_items);

$total_amount = 0;
foreach ($grouped_cart_items as $item) {
    $total_amount += $item['total_price'];
}

$payment_method = $_GET['method'] ?? '';

$order_details = [
    'order_id' => 'HB' . date('YmdHis') . sprintf('%02d', rand(10, 99)),
    'date' => date('F j, Y'),
    'total' => $total_amount,
    'status' => 'processing',
    'payment_method' => $payment_method,
    'eta' => '5 minutes'
];

$_SESSION['last_order'] = $order_details;

if (!isset($_SESSION['order_history'])) {
    $_SESSION['order_history'] = [];
}

if (!empty($cart_items)) {
    unset($_SESSION['cart']);
}

$order_id = $order_details['order_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - Healthy Bites</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            padding: 15px 30px;
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        header .header-left {
            display: flex;
            align-items: center;
        }

        header .profile-pic {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }

        header .header-middle {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        header .search-bar {
            display: flex;
            align-items: center;
            width: 100%;
            max-width: 500px;
            border: 1px solid #ddd;
            border-radius: 25px;
            overflow: hidden;
            background-color: #f8f9fa;
        }

        header .search-bar input {
            flex: 1;
            padding: 12px 20px;
            border: none;
            outline: none;
            background: transparent;
        }

        header .search-bar button {
            background: none;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
        }

        header .search-bar button img {
            width: 20px;
            height: 20px;
        }

        header .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        header .icon {
            width: 30px;
            height: 30px;
            cursor: pointer;
        }

        .cart-container {
            position: relative;
            display: inline-block;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 12px;
            font-weight: bold;
        }

        .navigation-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            padding: 15px 30px;
            width: 100%;
            position: fixed;
            top: 80px;
            left: 0;
            z-index: 999;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .navigation-left {
            display: flex;
            align-items: center;
        }

        .navigation-left .menu-icon {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            cursor: pointer;
        }

        .navigation-left .categories-text {
            font-size: 16px;
            font-weight: 600;
            color: #555;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #ffffff;
            min-width: 180px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            z-index: 1;
            border-radius: 8px;
            overflow: hidden;
        }

        .dropdown-content a {
            color: #333;
            padding: 15px 20px;
            text-decoration: none;
            display: block;
            transition: background-color 0.3s;
        }

        .dropdown-content a:hover {
            background-color: #f8f9fa;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .navigation-right {
            display: flex;
            align-items: center;
        }

        .nav-icon {
            width: 30px;
            height: 30px;
            margin: 0 12px;
            transition: transform 0.3s;
        }

        .nav-icon:hover {
            transform: scale(1.1);
        }
        
        .nav-icon-container {
            position: relative;
            display: inline-block;
        }
        
        .nav-icon-container.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            right: 0;
            height: 3px;
            background-color: #3498db;
            border-radius: 2px;
        }

        main {
            margin-top: 160px;
            padding: 30px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .confirmation-container {
            text-align: center;
            background: #ffffff;
            border-radius: 12px;
            padding: 50px 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            max-width: 800px;
            margin: 0 auto;
        }

        .success-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 30px;
        }

        .confirmation-title {
            color: #27ae60;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .confirmation-message {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        .order-details {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 30px;
            margin: 30px 0;
            text-align: left;
        }

        .order-details h3 {
            margin-bottom: 20px;
            color: #2c3e50;
            text-align: center;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #555;
        }

        .detail-value {
            font-weight: 600;
            color: #2c3e50;
        }

        .total-amount {
            color: #e74c3c;
            font-size: 1.3rem;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-continue {
            background-color: #3498db;
            color: white;
        }

        .btn-continue:hover {
            background-color: #2980b9;
        }

        .btn-track {
            background-color: #27ae60;
            color: white;
        }

        .btn-track:hover {
            background-color: #219653;
        }

        footer {
            background-color: #2c3e50;
            color: white;
            padding: 30px;
            text-align: center;
        }

        footer .footer-content {
            display: flex;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            flex-wrap: wrap;
        }

        footer .footer-left,
        footer .footer-right {
            flex: 1;
            min-width: 200px;
            margin: 10px;
        }

        footer .footer-right a {
            color: #3498db;
            text-decoration: none;
            margin: 0 10px;
        }

        footer .footer-right a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header id="top-header">
        <div class="header-left">
            <img src="logo.jpg" alt="Profile Picture" class="profile-pic">
        </div>
        <div class="header-middle">
            <form action="search_results.php" method="GET" class="search-bar">
                <input type="text" name="search" placeholder="Search...">
                <button type="submit">
                    <img src="food_images/search.png" alt="Search Icon">
                </button>
            </form>
        </div>
        <div class="header-right">
            <a href="profile.php">
                <img src="food_images/user.png" alt="User Icon" class="icon">
            </a>
            <div class="cart-container">
                <a href="cart.php">
                    <img src="food_images/cart.png" alt="Cart Icon" class="icon">
                    <?php if ($cart_count > 0): ?>
                        <span class="cart-badge"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </header>

    <div class="navigation-bar">
        <div class="navigation-left">
            <div class="dropdown">
                <img src="food_images/menu.png" alt="Menu Icon" class="menu-icon">
                <div class="dropdown-content">
                    <a href="desserts.php">Desserts</a>
                    <a href="snacks_merienda.php">Snacks/Merienda</a>
                    <a href="rice_and_ulam.php">Rice & Ulam</a>
                    <a href="drinks_beverages.php">Drinks & Beverages</a>
                </div>
            </div>
            <span class="categories-text">Categories</span>
        </div>
        <div class="navigation-right">
            <a href="index.php" class="nav-icon-container">
                <img src="NavIcon/home.png" alt="Home" class="nav-icon">
            </a>
            <a href="shop.php" class="nav-icon-container">
                <img src="NavIcon/store.png" alt="Shop" class="nav-icon">
            </a>
            <a href="about.php" class="nav-icon-container">
                <img src="NavIcon/information.png" alt="About Us" class="nav-icon">
            </a>
            <a href="contact.php" class="nav-icon-container">
                <img src="NavIcon/contact-us.png" alt="Contact Us" class="nav-icon">
            </a>
        </div>
    </div>

    <main>
        <div class="confirmation-container">
            <img src="NavIcon/gcash.png" alt="Success" class="success-icon">
            <h1 class="confirmation-title">Order Confirmed!</h1>
            <p class="confirmation-message">
                Thank you for your order. Your payment has been successfully processed and your order is now being prepared for delivery.
            </p>
            
            <div class="order-details">
                <h3>Order Details</h3>
                <div class="detail-row">
                    <span class="detail-label">Order ID:</span>
                    <span class="detail-value"><?php echo $order_id; ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Payment Method:</span>
                    <span class="detail-value"><?php echo ($payment_method === 'cod') ? 'Cash on Delivery' : 'GCash'; ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Items Ordered:</span>
                    <span class="detail-value"><?php echo count($grouped_cart_items); ?> item(s)</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Total Amount:</span>
                    <span class="detail-value total-amount">₱<?php echo number_format($total_amount, 2); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Order Status:</span>
                    <span class="detail-value">Processing</span>
                </div>
            </div>
            
            <p class="confirmation-message">
                You will receive a confirmation email shortly with your order details. Our team will contact you when your order is ready for delivery.
            </p>
            
            <div class="action-buttons">
                <a href="index.php" class="btn btn-continue">Continue Shopping</a>
                <a href="track_order.php?order_id=<?php echo urlencode($order_id); ?>" class="btn btn-track">Track Order</a>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-left">
                <p>Healthy Bites</p>
                <p>All Rights Reserved</p>
            </div>
            <div class="footer-right">
                <p>Follow Us:</p>
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
                <a href="#">Twitter</a>
            </div>
        </div>
    </footer>

    <script>
        // Add scroll position to all forms when submitting
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form[action="add_to_cart.php"]');
            
            forms.forEach(form => {
                // Add hidden input for scroll position
                const scrollInput = document.createElement('input');
                scrollInput.type = 'hidden';
                scrollInput.name = 'scrollPosition';
                scrollInput.value = '0';
                form.appendChild(scrollInput);
                
                // Update scroll position before form submission
                form.addEventListener('submit', function() {
                    scrollInput.value = window.pageYOffset || document.documentElement.scrollTop;
                });
            });
            
            // Restore scroll position if provided in URL
            const urlParams = new URLSearchParams(window.location.search);
            const scrollPosition = urlParams.get('scrollPosition');
            if (scrollPosition) {
                window.scrollTo(0, parseInt(scrollPosition));
            }
        });
    </script>
</body>
</html>