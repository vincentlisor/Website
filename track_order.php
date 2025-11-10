<?php
session_start();

// Set timezone to Philippine time
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

function send_req($url){
    $ch = curl_init();
    $opt = [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "Accept: application/json"
        ]
    ];
    curl_setopt_array($ch, $opt);
    $results = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'data' => json_decode($results),
        'http_code' => $httpcode
    ];
}

// Function to simulate a real tracking API response
function getTrackingData($order_id) {
    // In a real implementation, this would call an external API
    // For now, we'll use our local API but format the response like a real tracking API
    
    $api_url = "http://localhost/Market/api/tracking_api.php?tracking_number=" . urlencode($order_id);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code == 200 && $response) {
        $data = json_decode($response, true);
        
        // Format response to match real tracking API structure
        return [
            'tracking_number' => $order_id,
            'status' => $data['status'],
            'eta' => $data['eta'],
            'tracking_details' => $data['tracking_details'],
            'updated_at' => date('Y-m-d H:i:s')
        ];
    }
    
    // Return default data if API call fails
    return [
        'tracking_number' => $order_id,
        'status' => 'processing',
        'eta' => '45 minutes',
        'tracking_details' => [
            [
                'date' => date('Y-m-d H:i:s'),
                'status' => 'Order received',
                'location' => 'Healthy Bites Central Kitchen'
            ]
        ],
        'updated_at' => date('Y-m-d H:i:s')
    ];
}

$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;

if (!$order_id) {
    header("Location: order_history.php");
    exit();
}

$order_status = null;
if (isset($_SESSION['order_history']) && is_array($_SESSION['order_history'])) {
    foreach ($_SESSION['order_history'] as $order) {
        if ($order['order_id'] === $order_id) {
            $order_status = $order['status'];
            break;
        }
    }
}

// Use our enhanced tracking function that simulates a real API
$tracking_result = getTrackingData($order_id);

$tracking_data = null;
if ($tracking_result) {
    $tracking_data = $tracking_result;
    // Define status priority (higher number = more advanced)
    $status_priority = [
        'processing' => 1,
        'preparing' => 2,
        'packaging' => 3,
        'transit' => 4,
        'delivered' => 5
    ];
    
    // Only use session status if it's more advanced than API status
    // This ensures we don't show an older status when API has newer info
    if ($order_status !== null) {
        $api_status_priority = $status_priority[$tracking_data['status']] ?? 0;
        $session_status_priority = $status_priority[$order_status] ?? 0;
        
        if ($session_status_priority > $api_status_priority) {
            // Use the more advanced session status
            $tracking_data['status'] = $order_status;
        } else if ($session_status_priority < $api_status_priority) {
            // API has a more advanced status, update session
            if (isset($_SESSION['order_history']) && is_array($_SESSION['order_history'])) {
                $order_history = $_SESSION['order_history'];
                foreach ($order_history as &$order) {
                    if ($order['order_id'] === $order_id) {
                        $order['status'] = $tracking_data['status'];
                        // Also update ETA if available
                        if (isset($tracking_data['eta'])) {
                            $order['eta'] = $tracking_data['eta'];
                        }
                        break;
                    }
                }
                // Update the session
                $_SESSION['order_history'] = $order_history;
            }
        }
        // If priorities are equal, we can use either (keeping session for consistency)
    }
}

// Format fallback data to match real API structure
if (!$tracking_data || !isset($tracking_data['eta']) || $tracking_data['eta'] === 'Not Available') {
    $tracking_data = [
        'tracking_number' => $order_id,
        'status' => $order_status ?? 'processing',
        'eta' => '45 minutes',
        'tracking_details' => [
            [
                'date' => date('Y-m-d H:i:s', time() - 2700),
                'status' => 'Order confirmed',
                'location' => 'Healthy Bites Central Kitchen'
            ],
            [
                'date' => date('Y-m-d H:i:s', time() - 1500),
                'status' => 'Food preparation started',
                'location' => 'Healthy Bites Kitchen'
            ],
            [
                'date' => date('Y-m-d H:i:s', time() - 600),
                'status' => 'Food preparation completed',
                'location' => 'Healthy Bites Kitchen'
            ],
            [
                'date' => date('Y-m-d H:i:s', time() - 300),
                'status' => 'Out for delivery',
                'location' => 'On the way to you'
            ],
            [
                'date' => date('Y-m-d H:i:s'),
                'status' => 'Delivered',
                'location' => 'Your doorstep'
            ]
        ],
        'updated_at' => date('Y-m-d H:i:s')
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking - Healthy Bites</title>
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
            width: 100%;
            box-sizing: border-box;
        }

        .page-title {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
            width: 100%;
            box-sizing: border-box;
        }

        .page-title h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .page-title p {
            font-size: 1.1rem;
            color: #7f8c8d;
        }

        .tracking-container {
            background: #ffffff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            max-width: 800px;
            margin: 0 auto;
            overflow: hidden;
        }

        .order-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
            width: 100%;
            box-sizing: border-box;
        }

        .info-card {
            flex: 1;
            min-width: 200px;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-sizing: border-box;
        }

        .info-card h3 {
            font-size: 1rem;
            color: #7f8c8d;
            margin-bottom: 10px;
        }

        .info-card p {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .status-indicator {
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

        .status-processing {
            background-color: #9b59b6;
            color: white;
        }

        .status-packaging {
            background-color: #34495e;
            color: white;
        }
        
        .status-delivered {
            background-color: #27ae60;
            color: white;
        }

        .tracking-timeline {
            margin-top: 30px;
        }

        .timeline-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .timeline-header h2 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        

        

        .timeline-steps {
            position: relative;
            margin-left: 20px;
            padding-left: 20px;
            border-left: 2px solid #bdc3c7;
            width: 100%;
            box-sizing: border-box;
        }

        .timeline-step {
            position: relative;
            display: flex;
            margin-bottom: 30px;
            padding-left: 30px;
        }
        
        .timeline-step:last-child {
            margin-bottom: 0;
        }
        
        .step-indicator {
            position: absolute;
            left: -22px;
            top: 0;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #3498db;
            border: 2px solid #3498db;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .step-content {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            width: 100%;
            box-sizing: border-box;
            flex: 1;
        }

        .step-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .step-status {
            font-weight: 600;
            color: #2c3e50;
        }

        .step-date {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .step-location {
            color: #3498db;
            font-weight: 500;
        }
        


        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-refresh {
            background-color: #3498db;
            color: white;
        }

        .btn-refresh:hover {
            background-color: #2980b9;
        }

        .btn-back {
            background-color: #95a5a6;
            color: white;
        }

        .btn-back:hover {
            background-color: #7f8c8d;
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
            .order-info {
                flex-direction: column;
            }
            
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
        <div class="page-title">
            <h1>🚚 Track Your Order</h1>
            <p>Stay updated with your delivery status</p>
        </div>

        <div class="tracking-container">
            <div class="order-info">
                <div class="info-card">
                    <h3>Order ID</h3>
                    <p><?php echo htmlspecialchars($order_id); ?></p>
                </div>
                <div class="info-card">
                    <h3>Status</h3>
                    <p>
                        <span class="status-indicator status-<?php echo $tracking_data['status']; ?>">
                            <?php 
                            $status_labels = [
                                'processing' => 'Order Received',
                                'preparing' => 'Food Preparation',
                                'packaging' => 'Quality Check',
                                'transit' => 'Out for Delivery',
                                'delivered' => 'Delivered'
                            ];
                            echo $status_labels[$tracking_data['status']] ?? 'Order Received';
                            ?>
                        </span>
                    </p>
                    <p style="font-size: 0.8rem; color: #7f8c8d; margin-top: 5px;">Current tracking status</p>
                </div>
                <div class="info-card">
                    <h3>Estimated Delivery</h3>
                    <p><?php 
                    $eta = $tracking_data['eta'] ?? 'Not Available';
                    // Display ETA properly based on format
                    if ($eta === 'Delivered') {
                        echo 'Delivered';
                    } elseif (strpos($eta, 'minutes') !== false || strpos($eta, 'hour') !== false) {
                        echo htmlspecialchars($eta);
                    } else {
                        echo htmlspecialchars($eta);
                    }
                    ?></p>
                    <p style="font-size: 0.8rem; color: #7f8c8d; margin-top: 5px;">Food delivery estimate</p>
                </div>
            </div>

            <div class="tracking-timeline">
                <div class="timeline-header">
                    <h2>Delivery Timeline</h2>
                    <p>Track your order progress in real-time</p>
                </div>

                <!-- Vertical timeline details -->
                <div class="timeline-steps">
                    <?php 
                    $steps = $tracking_data['tracking_details'] ?? [];
                    foreach ($steps as $index => $step): 
                    ?>
                    <div class="timeline-step">
                        <div class="step-indicator">
                            <div class="step-number"><?php echo $index + 1; ?></div>
                        </div>
                        <div class="step-content">
                            <div class="step-header">
                                <div class="step-status"><?php echo htmlspecialchars($step['status']); ?></div>
                                <div class="step-date"><?php echo date('M j, Y g:i A', strtotime($step['date'])); ?></div>
                            </div>
                            <div class="step-location"><?php echo htmlspecialchars($step['location']); ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="action-buttons">
                <a href="track_order.php?order_id=<?php echo urlencode($order_id); ?>" class="btn btn-refresh">Refresh Status</a>
                <a href="order_history.php" class="btn btn-back">Back</a>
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
</body>
</html>