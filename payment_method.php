<?php
session_start();

// Set timezone to Philippine time
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$user_address = isset($_SESSION['user_address']) ? $_SESSION['user_address'] : '';
$user_contact = isset($_SESSION['user_contact']) ? $_SESSION['user_contact'] : '';

if (empty($user_address) || empty($user_contact)) {
    header("Location: profile.php?redirect=payment");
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'] ?? '';
    
    if ($payment_method === 'cod') {
        header("Location: order_confirmation.php?method=cod");
        exit();
    } elseif ($payment_method === 'gcash') {
        header("Location: gcash_payment.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Payment Method - Healthy Bites</title>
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

        .payment-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 40px;
        }

        .order-summary {
            flex: 1;
            min-width: 300px;
            background: #ffffff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .order-summary h2 {
            margin-bottom: 20px;
            color: #2c3e50;
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .item-quantity {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .item-price {
            font-weight: 600;
            color: #e74c3c;
        }

        .total-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .total-amount {
            font-size: 1.3rem;
            font-weight: 700;
            color: #e74c3c;
        }

        .delivery-info {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }

        .delivery-info h3 {
            margin-bottom: 15px;
            color: #2c3e50;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .delivery-info p {
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .payment-methods {
            flex: 1;
            min-width: 300px;
            background: #ffffff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .payment-methods h2 {
            margin-bottom: 20px;
            color: #2c3e50;
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
        }

        .payment-option {
            margin-bottom: 20px;
            border: 2px solid #eee;
            border-radius: 10px;
            padding: 20px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .payment-option:hover {
            border-color: #3498db;
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.1);
        }

        .payment-option.selected {
            border-color: #3498db;
            background-color: #f8fbfe;
        }

        .payment-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .payment-icon {
            width: 50px;
            height: 50px;
            margin-right: 15px;
            border-radius: 8px;
        }

        .payment-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .payment-description {
            color: #7f8c8d;
            margin-bottom: 15px;
        }

        .payment-details {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            font-size: 0.9rem;
        }

        .payment-details ul {
            padding-left: 20px;
        }

        .payment-details li {
            margin-bottom: 8px;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-back {
            background-color: #95a5a6;
            color: white;
        }

        .btn-back:hover {
            background-color: #7f8c8d;
        }

        .btn-confirm {
            background-color: #3498db;
            color: white;
        }

        .btn-confirm:hover {
            background-color: #2980b9;
        }

        .btn-confirm:disabled {
            background-color: #bdc3c7;
            cursor: not-allowed;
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
            .payment-container {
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
            <a href="index.php"><img src="NavIcon/home.png" alt="Home" class="nav-icon"></a>
            <a href="shop.php"><img src="NavIcon/store.png" alt="Shop" class="nav-icon"></a>
            <a href="about.php"><img src="NavIcon/information.png" alt="About Us" class="nav-icon"></a>
            <a href="contact.php"><img src="NavIcon/contact-us.png" alt="Contact Us" class="nav-icon"></a>
        </div>
    </div>

    <main>
        <div class="page-title">
            <h1>Select Payment Method</h1>
            <p>Choose your preferred payment option to complete your order</p>
        </div>

        <form method="POST" id="paymentForm">
            <div class="payment-container">
                <div class="order-summary">
                    <h2>Order Summary</h2>
                    <?php foreach ($grouped_cart_items as $item): ?>
                        <div class="cart-item">
                            <div class="item-details">
                                <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                <div class="item-quantity">Quantity: <?php echo $item['quantity']; ?></div>
                            </div>
                            <div class="item-price">₱<?php echo number_format($item['total_price'], 2); ?></div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="delivery-info">
                        <h3>Delivery Information</h3>
                        <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($user_address); ?></p>
                        <p><strong>Contact Number:</strong> <?php echo htmlspecialchars($user_contact); ?></p>
                    </div>
                    
                    <div class="total-section">
                        <div class="total-row">
                            <span>Total Amount:</span>
                            <span class="total-amount">₱<?php echo number_format($total_amount, 2); ?></span>
                        </div>
                    </div>
                </div>

                <div class="payment-methods">
                    <h2>Payment Options</h2>
                    
                    <div class="payment-option" onclick="selectPaymentMethod('cod', event)">
                        <div class="payment-header">
                            <img src="NavIcon/cod.png" alt="Cash on Delivery" class="payment-icon">
                            <div class="payment-title">Cash on Delivery</div>
                        </div>
                        <div class="payment-description">
                            Pay in cash when your order is delivered to your doorstep.
                        </div>
                        <div class="payment-details">
                            <ul>
                                <li>No advance payment required</li>
                                <li>Pay directly to the delivery person</li>
                                <li>Delivery fee may apply</li>
                            </ul>
                        </div>
                        <input type="radio" name="payment_method" value="cod" id="cod" style="display: none;">
                    </div>

                    <div class="payment-option" onclick="selectPaymentMethod('gcash', event)">
                        <div class="payment-header">
                            <img src="NavIcon/gcash.png" alt="GCash" class="payment-icon">
                            <div class="payment-title">GCash Payment</div>
                        </div>
                        <div class="payment-description">
                            Pay securely using your GCash account before delivery.
                        </div>
                        <div class="payment-details">
                            <ul>
                                <li>Instant payment confirmation</li>
                                <li>Safe and secure transactions</li>
                                <li>Send payment to: +639123456789</li>
                            </ul>
                        </div>
                        <input type="radio" name="payment_method" value="gcash" id="gcash" style="display: none;">
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <a href="cart.php" class="btn btn-back">Back to Cart</a>
                <button type="submit" class="btn btn-confirm" id="confirmButton" disabled>Confirm Payment Method</button>
            </div>
        </form>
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
        // Function to select payment method
        function selectPaymentMethod(method, event) {
            // Reset all payment options
            document.querySelectorAll('.payment-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Select the clicked option
            event.currentTarget.classList.add('selected');
            
            // Check the corresponding radio button
            document.getElementById(method).checked = true;
            
            // Enable the confirm button
            document.getElementById('confirmButton').disabled = false;
        }
        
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