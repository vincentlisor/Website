<?php
session_start();

// Set timezone to Philippine time
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

function searchItems($query) {
    if (empty($query)) {
        return [];
    }
    
    $all_items = [
        // Valid items with existing JPG images
        ['name' => 'Pandan Iced Tea', 'price' => '165.00', 'image' => 'food_images/Pandan Iced Tea.jpg', 'category' => 'Drinks & Beverages'],
        ['name' => 'Calamansi Juice', 'price' => '130.00', 'image' => 'food_images/Calamansi juice.jpg', 'category' => 'Drinks & Beverages'],
        ['name' => 'Sinigang Hipon', 'price' => '390.00', 'image' => 'food_images/sinigang hipon.jpg', 'category' => 'Rice & Ulam'],
        ['name' => 'Rice', 'price' => '20.00', 'image' => 'food_images/rice.jpg', 'category' => 'Rice & Ulam'],
        ['name' => 'Garlic Rice', 'price' => '35.00', 'image' => 'food_images/garlic rice.jpg', 'category' => 'Rice & Ulam'],
        ['name' => 'Chicken Tinola', 'price' => '75.00', 'image' => 'food_images/chicken tinola.jpg', 'category' => 'Rice & Ulam'],
        ['name' => 'Sinigang Baboy', 'price' => '99.00', 'image' => 'food_images/sinigang baboy.jpg', 'category' => 'Rice & Ulam'],
        ['name' => 'Lumpiang Sariwa', 'price' => '165.00', 'image' => 'food_images/lumpia.jpg', 'category' => 'Rice & Ulam'],
        ['name' => 'Monggo', 'price' => '110.00', 'image' => 'food_images/monggo.jpg', 'category' => 'Rice & Ulam'],
        ['name' => 'Tortang Talong', 'price' => '55.00', 'image' => 'food_images/tortang talong.jpg', 'category' => 'Rice & Ulam'],
        ['name' => 'Ginataang Kalabasa at Sitaw', 'price' => '180.00', 'image' => 'food_images/Ginataang Kalabasa at Sitaw.jpg', 'category' => 'Rice & Ulam'],
        ['name' => 'Kare-Kare', 'price' => '95.00', 'image' => 'food_images/kare kare.jpg', 'category' => 'Rice & Ulam'],
        ['name' => 'Biko', 'price' => '15.00', 'image' => 'food_images/Biko.jpg', 'category' => 'Snacks/Merienda'],
        ['name' => 'Turon', 'price' => '130.00', 'image' => 'food_images/turon.jpg', 'category' => 'Snacks/Merienda'],
        ['name' => 'Kutsinta', 'price' => '65.00', 'image' => 'food_images/Kutsinta.jpg', 'category' => 'Snacks/Merienda'],
        ['name' => 'Buko Juice', 'price' => '55.00', 'image' => 'food_images/Buko juice.jpg', 'category' => 'Snacks/Merienda'],
        ['name' => 'Puto', 'price' => '15.00', 'image' => 'food_images/Puto.jpg', 'category' => 'Snacks/Merienda'],
        ['name' => 'Taho', 'price' => '30.00', 'image' => 'food_images/Taho.jpg', 'category' => 'Desserts'],
        ['name' => 'Yogurt', 'price' => '65.00', 'image' => 'food_images/yogurt.jpg', 'category' => 'Desserts'],
        ['name' => 'Cream Puff', 'price' => '55.00', 'image' => 'food_images/cream puff.jpg', 'category' => 'Desserts'],
        ['name' => 'Apple Pie', 'price' => '180.00', 'image' => 'food_images/apple pie.jpg', 'category' => 'Desserts'],
        ['name' => 'Cherry Tart', 'price' => '120.00', 'image' => 'food_images/cherry tart.jpg', 'category' => 'Desserts'],
        ['name' => 'Mango Sorbet', 'price' => '70.00', 'image' => 'food_images/mango sorbet.jpg', 'category' => 'Desserts']
    ];
    
    $results = [];
    foreach ($all_items as $item) {
        if (stripos($item['name'], $query) !== false) {
            $results[] = $item;
        }
    }
    
    return $results;
}

$search_results = searchItems($search_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - Healthy Bites</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            padding: 10px 20px;
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
            border: 1px solid #ccc;
            border-radius: 20px;
            overflow: hidden;
            background-color: #f9f9f9;
        }

        header .search-bar input {
            flex: 1;
            padding: 10px;
            border: none;
            outline: none;
        }

        header .search-bar button {
            background: none;
            border: none;
            padding: 10px;
            cursor: pointer;
        }

        header .search-bar button img {
            width: 20px;
            height: 20px;
        }

        header .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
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
        
        .nav-icon {
            width: 30px;
            height: 30px;
            margin: 0 10px;
            vertical-align: middle;
        }

        .navigation-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f8f8f8;
            padding: 10px 20px;
            width: 100%;
            position: fixed;
            top: 70px;
            left: 0;
            z-index: 999;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
            font-weight: bold;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f1f1f1;
            min-width: 160px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #ddd;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        .search-results-container {
            margin-top: 140px;
            padding: 20px;
        }

        .search-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .search-header h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .search-header p {
            color: #666;
        }

        .items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .item {
            text-align: center;
            background: #ffffff;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .item img {
            width: 100%;
            height: 150px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .item h3 {
            font-size: 16px;
            margin-bottom: 5px;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .item p {
            font-size: 18px;
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 10px;
        }

        .add-to-cart {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .add-to-cart:hover {
            background-color: #2980b9;
        }

        .no-results {
            text-align: center;
            padding: 50px;
            color: #666;
        }

        footer {
            background-color: #333;
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 40px;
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
            color: white;
            text-decoration: none;
            margin: 0 10px;
        }

        footer .footer-right a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .items {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
            
            footer .footer-content {
                flex-direction: column;
                text-align: center;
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
            <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search_query); ?>">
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

<div class="search-results-container">
    <div class="search-header">
        <h1>Search Results</h1>
        <p>Found <?php echo count($search_results); ?> result(s) for "<?php echo htmlspecialchars($search_query); ?>"</p>
    </div>

    <?php if (empty($search_results)): ?>
        <div class="no-results">
            <h2>No items found</h2>
            <p>Try searching for something else</p>
        </div>
    <?php else: ?>
        <div class="items">
            <?php foreach ($search_results as $item): ?>
                <div class="item">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                    <h3><?php echo $item['name']; ?></h3>
                    <p>₱<?php echo $item['price']; ?></p>
                    <form method="POST" action="add_to_cart.php">
                        <input type="hidden" name="itemName" value="<?php echo $item['name']; ?>">
                        <input type="hidden" name="itemPrice" value="<?php echo $item['price']; ?>">
                        <button type="submit" class="add-to-cart">Add to Cart</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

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