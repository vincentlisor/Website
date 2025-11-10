<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// Define all items across categories with randomized but consistent prices
$all_items = [
    // Valid items with existing JPG images
    ['name' => 'Pandan Iced Tea', 'price' => '145.00', 'image' => 'food_images/Pandan Iced Tea.jpg', 'category' => 'Drinks & Beverages'],
    ['name' => 'Calamansi Juice', 'price' => '115.00', 'image' => 'food_images/Calamansi juice.jpg', 'category' => 'Drinks & Beverages'],
    ['name' => 'Iced Tea', 'price' => '105.00', 'image' => 'food_images/Ice tea.jpg', 'category' => 'Drinks & Beverages'],
    ['name' => 'Mango-Banana Smoothie', 'price' => '135.00', 'image' => 'food_images/Mango-Banana Smoothie.JPG', 'category' => 'Drinks & Beverages'],
    ['name' => 'Cold Brew Coffee', 'price' => '125.00', 'image' => 'food_images/Cold-Brew-Coffee.jpg', 'category' => 'Drinks & Beverages'],
    ['name' => 'Buko Juice', 'price' => '65.00', 'image' => 'food_images/Buko juice.jpg', 'category' => 'Drinks & Beverages'],
    ['name' => 'Pineapple Juice', 'price' => '110.00', 'image' => 'food_images/pineapple-juice.jpg', 'category' => 'Drinks & Beverages'],
    ['name' => 'Green Tea', 'price' => '95.00', 'image' => 'food_images/green-tea-scaled.jpg', 'category' => 'Drinks & Beverages'],
    ['name' => 'Mango Shake', 'price' => '140.00', 'image' => 'food_images/mango-shake-image.jpeg', 'category' => 'Drinks & Beverages'],
    ['name' => 'Watermelon Pineapple Juice', 'price' => '120.00', 'image' => 'food_images/watermelon-pineapple-juice.jpg', 'category' => 'Drinks & Beverages'],
    ['name' => 'Cranberry Juice', 'price' => '130.00', 'image' => 'food_images/cranberry_juice.webp', 'category' => 'Drinks & Beverages'],
    ['name' => 'Grapefruit Juice', 'price' => '135.00', 'image' => 'food_images/Grapefruit jouice.jpg', 'category' => 'Drinks & Beverages'],
    ['name' => 'Strawberry', 'price' => '150.00', 'image' => 'food_images/Strawberry.jpg', 'category' => 'Drinks & Beverages'],
    ['name' => 'Taho', 'price' => '30.00', 'image' => 'food_images/Taho.jpg', 'category' => 'Drinks & Beverages'],
    ['name' => 'Sinigang Hipon', 'price' => '375.00', 'image' => 'food_images/sinigang hipon.jpg', 'category' => 'Rice & Ulam'],
    ['name' => 'Rice', 'price' => '20.00', 'image' => 'food_images/rice.jpg', 'category' => 'Rice & Ulam'],
    ['name' => 'Garlic Rice', 'price' => '35.00', 'image' => 'food_images/Garlic rice.jpg', 'category' => 'Rice & Ulam'],
    ['name' => 'Chicken Tinola', 'price' => '85.00', 'image' => 'food_images/chicken tinola.jpg', 'category' => 'Rice & Ulam'],
    ['name' => 'Chicken Leg', 'price' => '135.00', 'image' => 'food_images/chicken adobo.jpg', 'category' => 'Rice & Ulam'],
    ['name' => 'Sinigang Baboy', 'price' => '99.00', 'image' => 'food_images/sinigang baboy.jpg', 'category' => 'Rice & Ulam'],
    ['name' => 'Lumpiang Sariwa', 'price' => '165.00', 'image' => 'food_images/lumpia.jpg', 'category' => 'Rice & Ulam'],
    ['name' => 'Monggo', 'price' => '110.00', 'image' => 'food_images/monggo.jpg', 'category' => 'Rice & Ulam'],
    ['name' => 'Tortang Talong', 'price' => '55.00', 'image' => 'food_images/tortang talong.jpg', 'category' => 'Rice & Ulam'],
    ['name' => 'Ginataang Kalabasa at Sitaw', 'price' => '175.00', 'image' => 'food_images/Ginataang Kalabasa at Sitaw.jpg', 'category' => 'Rice & Ulam'],
    ['name' => 'Kare-Kare', 'price' => '105.00', 'image' => 'food_images/kare kare.jpg', 'category' => 'Rice & Ulam'],
    ['name' => 'Biko', 'price' => '15.00', 'image' => 'food_images/Biko.jpg', 'category' => 'Snacks/Merienda'],
    ['name' => 'Turon', 'price' => '125.00', 'image' => 'food_images/turon.jpg', 'category' => 'Snacks/Merienda'],
    ['name' => 'Kutsinta', 'price' => '65.00', 'image' => 'food_images/Kutsinta.jpg', 'category' => 'Snacks/Merienda'],
    ['name' => 'Puto', 'price' => '15.00', 'image' => 'food_images/Puto.jpg', 'category' => 'Snacks/Merienda'],
    ['name' => 'Cheesecake (Slice)', 'price' => '95.00', 'image' => 'food_images/cheesecake.jpg', 'category' => 'Desserts'],
    ['name' => 'Cookies (Pack)', 'price' => '115.00', 'image' => 'food_images/cookies.jpg', 'category' => 'Desserts'],
    ['name' => 'Croissant', 'price' => '45.00', 'image' => 'food_images/croissant.jpg', 'category' => 'Desserts'],
    ['name' => 'Biscotti (Pack)', 'price' => '85.00', 'image' => 'food_images/biscotti.jpg', 'category' => 'Desserts'],
    ['name' => 'Yogurt', 'price' => '65.00', 'image' => 'food_images/yogurt.jpg', 'category' => 'Desserts'],
    ['name' => 'Cream Puff', 'price' => '55.00', 'image' => 'food_images/cream puff.jpg', 'category' => 'Desserts'],
    ['name' => 'Apple Pie', 'price' => '175.00', 'image' => 'food_images/apple pie.jpg', 'category' => 'Desserts'],
    ['name' => 'Cherry Tart', 'price' => '115.00', 'image' => 'food_images/cherry tart.jpg', 'category' => 'Desserts'],
    ['name' => 'Mango Sorbet', 'price' => '70.00', 'image' => 'food_images/mango sorbet.jpg', 'category' => 'Desserts']
];

// Group items by category for easier display
$items_by_category = [];
foreach ($all_items as $item) {
    $category = $item['category'];
    if (!isset($items_by_category[$category])) {
        $items_by_category[$category] = [];
    }
    $items_by_category[$category][] = $item;
}

// Debug: Check if all items are being grouped correctly
// echo "<!-- Total items: " . count($all_items) . " -->";
// echo "<!-- Categories: " . print_r(array_keys($items_by_category), true) . " -->";
// foreach ($items_by_category as $category => $items) {
//     echo "<!-- Category: " . $category . " has " . count($items) . " items -->";
//     // Print first item in each category for debugging
//     if (!empty($items)) {
//         echo "<!-- First item in " . $category . ": " . $items[0]['name'] . " -->";
//     }
// }

// Get the selected category from URL parameter and decode it
$selected_category = isset($_GET['category']) ? rawurldecode($_GET['category']) : '';

// Available categories for validation - MUST be defined before use
$valid_categories = [
    'Desserts',
    'Snacks/Merienda',
    'Rice & Ulam',
    'Drinks & Beverages'
];

// Debug: Show what category was selected
// echo "<!-- Selected category: '" . htmlspecialchars($selected_category) . "' -->";

// Set display text
$display_text = $selected_category && in_array($selected_category, $valid_categories) ? $selected_category : 'All Products';

// Debug: Show valid categories
// echo "<!-- Valid categories: " . implode(', ', $valid_categories) . " -->";
// echo "<!-- Is selected category valid: " . (in_array($selected_category, $valid_categories) ? 'Yes' : 'No') . " -->";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - Healthy Bites</title>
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
            background-color: #f4f4f4;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            padding: 15px 20px;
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

        .navigation-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f8f8f8;
            padding: 10px 20px;
            width: 100%;
            position: fixed;
            top: 80px;
            left: 0;
            z-index: 999;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .navigation-right {
            display: flex;
            align-items: center;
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
            z-index: 1001;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f1f1f1;
            min-width: 160px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 9999; /* Increased z-index to ensure it's above all other elements */
            left: 0;
            top: 100%;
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
        
        /* Ensure dropdown works on touch devices */
        .dropdown:focus-within .dropdown-content {
            display: block;
        }

        .items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
            padding: 20px;
            margin-top: 160px;
        }
        
        .item {
            text-align: center;
            background: #ffffff;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .item:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .item h3 {
            font-size: 16px;
            margin: 10px 0;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .item p {
            font-weight: bold;
            color: #e74c3c;
            font-size: 18px;
            margin: 5px 0;
        }

        .item button.add-to-cart {
            background-color: #ff5c5c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            margin-top: 10px;
            font-size: 14px;
            transition: background-color 0.3s ease, transform 0.3s ease;
            width: 100%;
        }

        .item button.add-to-cart:hover {
            background-color: #ff2a2a;
            transform: scale(1.05);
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

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        .nav-icon {
            width: 30px;
            height: 30px;
            margin: 0 10px;
            vertical-align: middle;
            transition: transform 0.2s ease;
        }
        
        .nav-icon:hover {
            transform: scale(1.1);
        }
        
        .nav-icon-container:hover .nav-icon {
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
        
        .nav-icon-container.active .nav-icon {
            filter: brightness(1.2);
        }
        
        /* Modal styles for drink size selection */
        .modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .modal-header {
            margin-bottom: 20px;
        }
        
        .modal-header h2 {
            margin: 0;
            color: #333;
        }
        
        .size-options {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
        }
        
        .size-option {
            flex: 1;
            margin: 0 10px;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .size-option:hover {
            border-color: #ff5c5c;
            background-color: #fff5f5;
        }
        
        .size-option.selected {
            border-color: #ff5c5c;
            background-color: #fff5f5;
            font-weight: bold;
        }
        
        .size-option h3 {
            margin: 0 0 5px 0;
        }
        
        .size-option p {
            margin: 0;
            font-size: 14px;
            color: #666;
        }
        
        .modal-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        
        .modal-button {
            padding: 12px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        
        .cancel-button {
            background-color: #ccc;
            color: #333;
            flex: 1;
            margin-right: 10px;
        }
        
        .cancel-button:hover {
            background-color: #999;
        }
        
        .confirm-button {
            background-color: #ff5c5c;
            color: white;
            flex: 1;
            margin-left: 10px;
        }
        
        .confirm-button:hover {
            background-color: #ff2a2a;
        }
        
        .price-display {
            font-size: 24px;
            font-weight: bold;
            color: #e74c3c;
            margin: 10px 0;
        }
        
        /* Modal styles for meal selection */
        .meal-modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }
        
        .meal-modal-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .meal-modal-header {
            margin-bottom: 20px;
        }
        
        .meal-modal-header h2 {
            margin: 0;
            color: #333;
        }
        
        .meal-options {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin: 20px 0;
        }
        
        .meal-option {
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: left;
        }
        
        .meal-option:hover {
            border-color: #ff5c5c;
            background-color: #fff5f5;
        }
        
        .meal-option.selected {
            border-color: #ff5c5c;
            background-color: #fff5f5;
            font-weight: bold;
        }
        
        .meal-option h3 {
            margin: 0 0 5px 0;
            color: #333;
        }
        
        .meal-option p {
            margin: 0;
            font-size: 14px;
            color: #666;
        }
        
        .meal-option-price {
            font-weight: bold;
            color: #e74c3c;
            float: right;
        }
        
        .meal-modal-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        
        .meal-modal-button {
            padding: 12px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        
        .meal-cancel-button {
            background-color: #ccc;
            color: #333;
            flex: 1;
            margin-right: 10px;
        }
        
        .meal-cancel-button:hover {
            background-color: #999;
        }
        
        .meal-confirm-button {
            background-color: #ff5c5c;
            color: white;
            flex: 1;
            margin-left: 10px;
        }
        
        .meal-confirm-button:hover {
            background-color: #ff2a2a;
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
                <a href="?category=<?php echo rawurlencode('Desserts'); ?>">Desserts</a>
                <a href="?category=<?php echo rawurlencode('Snacks/Merienda'); ?>">Snacks/Merienda</a>
                <a href="?category=<?php echo rawurlencode('Rice & Ulam'); ?>">Rice & Ulam</a>
                <a href="?category=<?php echo rawurlencode('Drinks & Beverages'); ?>">Drinks & Beverages</a>
            </div>
        </div>
        <span class="categories-text"><?php echo htmlspecialchars($display_text); ?></span>
    </div>
    <div class="navigation-right">
        <a href="index.php" class="nav-icon-container">
            <img src="NavIcon/home.png" alt="Home" class="nav-icon">
        </a>
        <a href="shop.php" class="nav-icon-container active">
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
    <div class="items">
        <?php 
        // Check if we should display all products or filter by category
        // Show all products when no valid category is selected
        $show_specific_category = !empty($selected_category) && in_array($selected_category, $valid_categories);
        
        // Debug information (can be removed later)
        // echo "<!-- Selected category: '" . htmlspecialchars($selected_category) . "' -->";
        // echo "<!-- Show specific category: " . ($show_specific_category ? 'true' : 'false') . " -->";
        // echo "<!-- Valid categories: " . implode(', ', $valid_categories) . " -->";
        
        if ($show_specific_category) {
            // Display items from a specific category
            // echo "<!-- Displaying specific category: " . htmlspecialchars($selected_category) . " -->";
            // Debug: Show how many total items we have
            // echo "<!-- Total items: " . count($all_items) . " -->";
            
            $display_items = array_filter($all_items, function($item) use ($selected_category) {
                return $item['category'] === $selected_category;
            });
            
            // Debug: Show how many items match the filter
            // echo "<!-- Filtered items count: " . count($display_items) . " -->";
            
            foreach ($display_items as $item): ?>
                <div class="item">
                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                    <p>₱<?php echo number_format($item['price'], 2); ?></p>
                    <?php if ($item['category'] === 'Drinks & Beverages'): ?>
                        <!-- For drinks, show button that opens size modal -->
                        <button type="button" class="add-to-cart drink-item" 
                                data-name="<?php echo htmlspecialchars($item['name']); ?>" 
                                data-price="<?php echo $item['price']; ?>">
                            Add to Cart
                        </button>
                    <?php elseif ($item['category'] === 'Rice & Ulam' && $item['name'] !== 'Rice' && $item['name'] !== 'Garlic Rice'): ?>
                        <!-- For ulam items (except plain rice), show button that opens meal modal -->
                        <form method="POST" action="add_to_cart.php">
                            <input type="hidden" name="itemName" value="<?php echo htmlspecialchars($item['name']); ?>">
                            <input type="hidden" name="itemPrice" value="<?php echo $item['price']; ?>">
                            <button type="button" class="add-to-cart meal-item" data-category="ulam">Add to Cart</button>
                        </form>
                    <?php else: ?>
                        <!-- For non-drinks and non-ulam items, use direct form submission -->
                        <form method="POST" action="add_to_cart.php">
                            <input type="hidden" name="itemName" value="<?php echo htmlspecialchars($item['name']); ?>">
                            <input type="hidden" name="itemPrice" value="<?php echo $item['price']; ?>">
                            <button type="submit" class="add-to-cart">Add to Cart</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            
            <?php if (empty($display_items)): ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                    <p>No items found in this category.</p>
                </div>
            <?php endif; ?>
        <?php } else { 
            // Display all items without category separators
            // This should happen when no category is selected or when on the main shop page
            // Debug information (can be removed later)
            // echo "<!-- Displaying all products -->";
            // echo "<!-- Total categories: " . count($items_by_category) . " -->";
            
            // Make sure we have items to display
            if (empty($items_by_category)) {
                // echo "<!-- No items to display -->";
                echo "<div style='grid-column: 1 / -1; text-align: center; padding: 40px;'>";
                echo "<p>No products available at the moment.</p>";
                echo "</div>";
            } else {
                // Display all items in a single grid without category headers
                foreach ($all_items as $item): ?>
                    <div class="item">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p>₱<?php echo number_format($item['price'], 2); ?></p>
                        <?php if ($item['category'] === 'Drinks & Beverages'): ?>
                            <!-- For drinks, show button that opens size modal -->
                            <button type="button" class="add-to-cart drink-item" 
                                    data-name="<?php echo htmlspecialchars($item['name']); ?>" 
                                    data-price="<?php echo $item['price']; ?>">
                                Add to Cart
                            </button>
                        <?php elseif ($item['category'] === 'Rice & Ulam' && $item['name'] !== 'Rice' && $item['name'] !== 'Garlic Rice'): ?>
                            <!-- For ulam items (except plain rice), show button that opens meal modal -->
                            <form method="POST" action="add_to_cart.php">
                                <input type="hidden" name="itemName" value="<?php echo htmlspecialchars($item['name']); ?>">
                                <input type="hidden" name="itemPrice" value="<?php echo $item['price']; ?>">
                                <button type="button" class="add-to-cart meal-item" data-category="ulam">Add to Cart</button>
                            </form>
                        <?php else: ?>
                            <!-- For non-drinks and non-ulam items, use direct form submission -->
                            <form method="POST" action="add_to_cart.php">
                                <input type="hidden" name="itemName" value="<?php echo htmlspecialchars($item['name']); ?>">
                                <input type="hidden" name="itemPrice" value="<?php echo $item['price']; ?>">
                                <button type="submit" class="add-to-cart">Add to Cart</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; 
            }
        } ?>
    </div>
</main>

<footer>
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
</footer>

<!-- Size selection modal -->
<div class="modal" id="sizeModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Select Drink Size</h2>
            <p id="modal-drink-name"></p>
            <div class="price-display">₱<span id="modal-drink-price">0.00</span></div>
        </div>
        <div class="size-options">
            <div class="size-option" data-size="Small" data-multiplier="0.8">
                <h3>Small</h3>
                <p>-20% Price</p>
            </div>
            <div class="size-option" data-size="Medium" data-multiplier="1.0">
                <h3>Medium</h3>
                <p>Regular Price</p>
            </div>
            <div class="size-option" data-size="Large" data-multiplier="1.2">
                <h3>Large</h3>
                <p>+20% Price</p>
            </div>
        </div>
        <div class="modal-buttons">
            <button class="modal-button cancel-button" id="cancelSize">Cancel</button>
            <button class="modal-button confirm-button" id="confirmSize">Add to Cart</button>
        </div>
    </div>
</div>

<!-- Meal selection modal -->
<div class="meal-modal" id="mealModal">
    <div class="meal-modal-content">
        <div class="meal-modal-header">
            <h2>Select Meal Option</h2>
            <p id="modal-meal-name"></p>
        </div>
        <div class="meal-options">
            <div class="meal-option" data-option="solo" data-price="0">
                <h3>Solo Ulam Only</h3>
                <p class="meal-option-description">Just the ulam without rice or drinks</p>
                <p class="meal-option-price">₱<span class="price-value">0.00</span></p>
            </div>
            <div class="meal-option" data-option="with-rice" data-price="20">
                <h3>Ulam with Rice</h3>
                <p class="meal-option-description">Add a serving of steamed rice</p>
                <p class="meal-option-price">₱<span class="price-value">0.00</span></p>
            </div>
            <div class="meal-option" data-option="with-rice-drink" data-price="40">
                <h3>Ulam Rice w/ Drinks</h3>
                <p class="meal-option-description">Add rice and your choice of drink</p>
                <p class="meal-option-price">₱<span class="price-value">0.00</span></p>
            </div>
        </div>
        <div class="meal-modal-buttons">
            <button class="meal-modal-button meal-cancel-button" id="cancelMeal">Cancel</button>
            <button class="meal-modal-button meal-confirm-button" id="confirmMeal">Add to Cart</button>
        </div>
    </div>
</div>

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
        
        // Drink size selection modal functionality
        const modal = document.getElementById('sizeModal');
        const sizeOptions = document.querySelectorAll('.size-option');
        const cancelBtn = document.getElementById('cancelSize');
        const confirmBtn = document.getElementById('confirmSize');
        const drinkNameElement = document.getElementById('modal-drink-name');
        const drinkPriceElement = document.getElementById('modal-drink-price');
        
        let selectedSize = null;
        let currentDrink = null;
        let basePrice = 0;
        
        // Add click event to size options
        sizeOptions.forEach(option => {
            option.addEventListener('click', function() {
                // Remove selected class from all options
                sizeOptions.forEach(opt => opt.classList.remove('selected'));
                // Add selected class to clicked option
                this.classList.add('selected');
                selectedSize = this;
                
                // Update price display based on selected size
                if (currentDrink) {
                    const multiplier = parseFloat(selectedSize.getAttribute('data-multiplier'));
                    const adjustedPrice = (basePrice * multiplier).toFixed(2);
                    drinkPriceElement.textContent = adjustedPrice;
                }
            });
        });
        
        // Use event delegation for drink item buttons
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('drink-item')) {
                const drinkName = event.target.getAttribute('data-name');
                const drinkPrice = parseFloat(event.target.getAttribute('data-price'));
                
                // Set current drink info
                currentDrink = {
                    name: drinkName,
                    price: drinkPrice
                };
                basePrice = drinkPrice;
                
                // Update modal content
                drinkNameElement.textContent = drinkName;
                drinkPriceElement.textContent = drinkPrice.toFixed(2);
                
                // Reset size selection
                sizeOptions.forEach(opt => opt.classList.remove('selected'));
                selectedSize = null;
                
                // Select medium size by default
                const mediumOption = document.querySelector('.size-option[data-size="Medium"]');
                if (mediumOption) {
                    mediumOption.classList.add('selected');
                    selectedSize = mediumOption;
                }
                
                // Show modal
                modal.style.display = 'flex';
            }
        });
        
        // Cancel button functionality
        cancelBtn.addEventListener('click', function() {
            modal.style.display = 'none';
            selectedSize = null;
            currentDrink = null;
        });
        
        // Confirm button functionality
        confirmBtn.addEventListener('click', function() {
            if (selectedSize && currentDrink) {
                // Get size and price multiplier
                const size = selectedSize.getAttribute('data-size');
                const multiplier = parseFloat(selectedSize.getAttribute('data-multiplier'));
                const adjustedPrice = (basePrice * multiplier).toFixed(2);
                
                // Update the hidden form with size information
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'add_to_cart.php';
                
                const nameInput = document.createElement('input');
                nameInput.type = 'hidden';
                nameInput.name = 'itemName';
                nameInput.value = currentDrink.name + ' (' + size + ')';
                form.appendChild(nameInput);
                
                const priceInput = document.createElement('input');
                priceInput.type = 'hidden';
                priceInput.name = 'itemPrice';
                priceInput.value = adjustedPrice;
                form.appendChild(priceInput);
                
                const scrollInput = document.createElement('input');
                scrollInput.type = 'hidden';
                scrollInput.name = 'scrollPosition';
                scrollInput.value = window.pageYOffset || document.documentElement.scrollTop;
                form.appendChild(scrollInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        });
        
        // Close modal when clicking outside of it
        window.addEventListener('click', function(event) {
            if (event.target === modal) {
                modal.style.display = 'none';
                selectedSize = null;
                currentDrink = null;
            }
        });
        
        // Meal selection modal functionality
        const mealModal = document.getElementById('mealModal');
        const mealOptions = document.querySelectorAll('.meal-option');
        const cancelMealBtn = document.getElementById('cancelMeal');
        const confirmMealBtn = document.getElementById('confirmMeal');
        const mealNameElement = document.getElementById('modal-meal-name');
        
        let selectedMealOption = null;
        let currentMeal = null;
        let mealBasePrice = 0;
        
        // Function to update meal option prices
        function updateMealOptionPrices() {
            mealOptions.forEach(option => {
                const priceAdjustment = parseFloat(option.getAttribute('data-price'));
                const totalPrice = mealBasePrice + priceAdjustment;
                const priceElement = option.querySelector('.price-value');
                if (priceElement) {
                    priceElement.textContent = totalPrice.toFixed(2);
                }
            });
        }
        
        // Add click event to meal options
        mealOptions.forEach(option => {
            option.addEventListener('click', function() {
                // Remove selected class from all options
                mealOptions.forEach(opt => opt.classList.remove('selected'));
                // Add selected class to clicked option
                this.classList.add('selected');
                selectedMealOption = this;
            });
        });
        
        // Use event delegation for meal item buttons - MORE SPECIFIC CHECK
        document.addEventListener('click', function(event) {
            // Check if the clicked element is a meal item (has BOTH add-to-cart AND meal-item class)
            if (event.target.classList.contains('add-to-cart') && event.target.classList.contains('meal-item')) {
                // Prevent form submission
                event.preventDefault();
                event.stopPropagation(); // Stop propagation to prevent other handlers from firing
                
                // Get meal info from the form
                const form = event.target.closest('form');
                const mealName = form.querySelector('input[name="itemName"]').value;
                const mealPrice = parseFloat(form.querySelector('input[name="itemPrice"]').value);
                
                // Set current meal info
                currentMeal = {
                    name: mealName,
                    price: mealPrice
                };
                mealBasePrice = mealPrice;
                
                // Update modal content
                mealNameElement.textContent = mealName;
                
                // Update meal option prices with calculated totals
                updateMealOptionPrices();
                
                // Reset meal selection
                mealOptions.forEach(opt => opt.classList.remove('selected'));
                selectedMealOption = null;
                
                // Select "Solo Ulam Only" by default
                const soloOption = document.querySelector('.meal-option[data-option="solo"]');
                if (soloOption) {
                    soloOption.classList.add('selected');
                    selectedMealOption = soloOption;
                }
                
                // Show modal
                mealModal.style.display = 'flex';
            }
        });
        
        // Cancel meal button functionality
        cancelMealBtn.addEventListener('click', function() {
            mealModal.style.display = 'none';
            selectedMealOption = null;
            currentMeal = null;
        });
        
        // Confirm meal button functionality
        confirmMealBtn.addEventListener('click', function() {
            if (selectedMealOption && currentMeal) {
                // Get meal option and price adjustment
                const option = selectedMealOption.getAttribute('data-option');
                const priceAdjustment = parseFloat(selectedMealOption.getAttribute('data-price'));
                const adjustedPrice = (mealBasePrice + priceAdjustment).toFixed(2);
                
                // Create meal description
                let mealDescription = currentMeal.name;
                if (option === 'with-rice') {
                    mealDescription += ' with Rice';
                } else if (option === 'with-rice-drink') {
                    mealDescription += ' with Rice and Drink';
                }
                
                // Update the hidden form with meal information
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'add_to_cart.php';
                
                const nameInput = document.createElement('input');
                nameInput.type = 'hidden';
                nameInput.name = 'itemName';
                nameInput.value = mealDescription;
                form.appendChild(nameInput);
                
                const priceInput = document.createElement('input');
                priceInput.type = 'hidden';
                priceInput.name = 'itemPrice';
                priceInput.value = adjustedPrice;
                form.appendChild(priceInput);
                
                const scrollInput = document.createElement('input');
                scrollInput.type = 'hidden';
                scrollInput.name = 'scrollPosition';
                scrollInput.value = window.pageYOffset || document.documentElement.scrollTop;
                form.appendChild(scrollInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        });
        
        // Close meal modal when clicking outside of it
        window.addEventListener('click', function(event) {
            if (event.target === mealModal) {
                mealModal.style.display = 'none';
                selectedMealOption = null;
                currentMeal = null;
            }
        });
    });
</script>
</body>
</html>