<?php
session_start();

// Set timezone to Philippine time
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

$order_history = [];

if (isset($_SESSION['order_history']) && is_array($_SESSION['order_history'])) {
    $order_history = $_SESSION['order_history'];
}

if (isset($_SESSION['last_order'])) {
    $found = false;
    foreach ($order_history as $order) {
        if ($order['order_id'] === $_SESSION['last_order']['order_id']) {
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $order_history[] = $_SESSION['last_order'];
        $_SESSION['order_history'] = $order_history;
    }
    
    unset($_SESSION['last_order']);
}

if (empty($order_history)) {
    $order_history = [
        [
            'order_id' => 'HB' . date('YmdHis', time() - 432000) . '01',
            'date' => date('F j, Y', time() - 432000),
            'total' => 450.50,
            'status' => 'delivered',
            'eta' => 'Delivered'
        ],
        [
            'order_id' => 'HB' . date('YmdHis', time() - 259200) . '02',
            'date' => date('F j, Y', time() - 259200),
            'total' => 625.75,
            'status' => 'transit',
            'eta' => '1 hour'
        ],
        [
            'order_id' => 'HB' . date('YmdHis', time() - 86400) . '03',
            'date' => date('F j, Y', time() - 86400),
            'total' => 320.00,
            'status' => 'preparing',
            'eta' => '30 minutes'
        ],
        [
            'order_id' => 'HB' . date('YmdHis', time() - 1800) . '04',
            'date' => date('F j, Y', time() - 1800),
            'total' => 180.25,
            'status' => 'processing',
            'eta' => '5 minutes'
        ]
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - Healthy Bites</title>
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

        .page-title {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        .page-title h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .page-title p {
            font-size: 1.1rem;
            color: #7f8c8d;
        }

        .orders-container {
            background: #ffffff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            max-width: 800px;
            margin: 0 auto;
        }

        .order-list {
            width: 100%;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #eee;
            transition: background-color 0.3s;
        }

        .order-item:hover {
            background-color: #f8f9fa;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-info {
            flex: 1;
        }

        .order-id {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .order-date {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .order-total {
            font-weight: 600;
            color: #e74c3c;
        }

        .order-status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .status-preparing {
            background-color: #f39c12;
            color: white;
        }

        .status-transit {
            background-color: #3498db;
            color: white;
        }

        .status-delivered {
            background-color: #27ae60;
            color: white;
        }

        .status-processing {
            background-color: #9b59b6;
            color: white;
        }

        .status-exception {
            background-color: #e74c3c;
            color: white;
        }

        .track-btn {
            padding: 5px 15px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 20px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
            margin-left: 10px;
        }

        .track-btn:hover {
            background-color: #2980b9;
            color: white;
            text-decoration: none;
            transform: scale(1.05);
        }

        .no-orders {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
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
            .order-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .track-btn {
                align-self: flex-end;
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
            <a href="cart.php" style="display: flex; align-items: center; text-decoration: none; color: #333;">
                <img src="food_images/arrow_icon.png" alt="Back" class="menu-icon" style="margin-right: 10px;">
                <span class="categories-text">Back to Cart</span>
            </a>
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
        <div class="page-title">
            <h1>📦 Order History</h1>
            <p>View and track your previous orders</p>
        </div>

        <div class="orders-container">
            <?php if (empty($order_history)): ?>
                <div class="no-orders">
                    <h3>No Order History</h3>
                    <p>You haven't placed any orders yet.</p>
                    <a href="index.php" class="track-btn" style="margin-top: 20px;">Back</a>
                </div>
            <?php else: ?>
                <div class="order-list">
                    <?php foreach ($order_history as $order): ?>
                        <div class="order-item">
                            <div class="order-info">
                                <div class="order-id"><?php echo htmlspecialchars($order['order_id']); ?></div>
                                <div class="order-date"><?php echo htmlspecialchars($order['date']); ?></div>
                                <div class="order-total">Total: ₱<?php echo number_format($order['total'], 2); ?></div>
                            </div>
                            <div>
                                <span class="order-status status-<?php echo $order['status']; ?>">
                                    <?php 
                                    $status_labels = [
                                        'processing' => 'Processing',
                                        'preparing' => 'Preparing',
                                        'transit' => 'In Transit',
                                        'delivered' => 'Delivered',
                                        'exception' => 'Exception'
                                    ];
                                    echo $status_labels[$order['status']] ?? 'Processing';
                                    ?>
                                </span>
                                <a href="track_order.php?order_id=<?php echo urlencode($order['order_id']); ?>" class="track-btn">Track</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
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
</body>
</html>