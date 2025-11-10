<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drinks - Healthy Bites</title>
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

        /* Dropdown Menu */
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
        .banner {
            margin-top: 140px;
            width: 100%;
            display: block;
        }

        .items {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            padding: 20px;
            margin-top: -200px;
        }

        .item {
            text-align: center;
            background: #ffffff;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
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
        }

        .item button.add-to-cart:hover {
            background-color: #ff2a2a;
            transform: scale(1.1);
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

        main {
            padding-top: 220px;
            padding-bottom: 100px;
        }
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .beverages-heading {
            text-align: center;
            font-size: 2rem;
            font-weight: bold;
            margin: 30px 0;
            color: #333;
        }

        .semi-header {
            text-align: center;
            font-size: 1.25rem;
            margin: 20px 0;
            font-weight: normal;
            color: #666;
        }
        
        .nav-icon {
            width: 30px;
            height: 30px;
            margin: 0 10px;
            vertical-align: middle;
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
                <a href="vegetables.php">Vegetables</a>
                <a href="fruits.php">Fruits</a>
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

<img src="food_images/banner.png" alt="Advertising Banner" class="banner">

<div class="beverages-heading">
    <h2>Fruits</h2>
</div>

<div class="semi-header">
    <p>Nature’s Sweetness, Bursting with Flavor.</p>
</div>

<main>
    <div class="items">

        <div class="item">
            <img src="food_images/banana.png" alt="Beverage 1">
            <h3>Banana (1kg)</h3>
            <p>74.84</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Banana (1kg)">
                <input type="hidden" name="itemPrice" value="74.84">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/apple.png" alt="Beverage 2">
            <h3>Apple (1kg)</h3>
            <p>₱159.20</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Apple (1kg)">
                <input type="hidden" name="itemPrice" value="159.20">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/orange.png" alt="Beverage 3">
            <h3>Orange (1kg)</h3>
            <p>₱39.20</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Orange (1kg)">
                <input type="hidden" name="itemPrice" value="39.20">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/mango.png" alt="Beverage 4">
            <h3>Mango (1kg)</h3>
            <p>₱155.80</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Mango (1kg)">
                <input type="hidden" name="itemPrice" value="155.80">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/grapes.png" alt="Beverage 5">
            <h3>Grapes (1kg)</h3>
            <p>₱269.68</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Grapes (1kg)">
                <input type="hidden" name="itemPrice" value="269.68">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/pineapple.png" alt="Beverage 6">
            <h3>Pineapple (1kg)</h3>
            <p>₱62.82</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Pineapple (1kg)">
                <input type="hidden" name="itemPrice" value="62.82">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/watermelon.png" alt="Beverage 7">
            <h3>Watermelon (2.8kg)</h3>
            <p>₱187.46</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Watermelon (2.8kg)">
                <input type="hidden" name="itemPrice" value="187.46">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/papaya.png" alt="Beverage 8">
            <h3>Papaya (600g)</h3>
            <p>₱36.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Papaya (600g)">
                <input type="hidden" name="itemPrice" value="36.00">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/peach.png" alt="Beverage 9">
            <h3>Peach (1kg)</h3>
            <p>₱435.08</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Peach (1kg)">
                <input type="hidden" name="itemPrice" value="435.08">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/kiwi.png" alt="Beverage 10">
            <h3>Kiwi (Regular Price)</h3>
            <p>₱200.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Kiwi (Regular Price)">
                <input type="hidden" name="itemPrice" value="₱200.00">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/dragonfruit.png" alt="Beverage 11">
            <h3>Dragon Fruit (Regular Price)</h3>
            <p>₱399.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Dragon Fruit (Regular Price)">
                <input type="hidden" name="itemPrice" value="399.00">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/guava.png" alt="Beverage 12">
            <h3>Guava (1kg)</h3>
            <p>₱135.76</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Guava (1kg)">
                <input type="hidden" name="itemPrice" value="135.76">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>
        
        <div class="item">
            <img src="food_images/pear.png" alt="Beverage 13">
            <h3>Pears 10pcs</h3>
            <p>₱237.95</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Pears 10pcs">
                <input type="hidden" name="itemPrice" value="237.95">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/fig.png" alt="Beverage 14">
            <h3>Fig (1kg)</h3>
            <p>₱404.67</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Fig (1kg)">
                <input type="hidden" name="itemPrice" value="404.67">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/cherry.png" alt="Beverage 15">
            <h3>Cherry (Regular Price)</h3>
            <p>₱700.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Cherry (Regular Price)">
                <input type="hidden" name="itemPrice" value="700.00">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>
    </div>


</main>

<footer>
    <div class="footer-left">
        <p>&copy; 2024 Healthy Bites. All Rights Reserved.</p>
    </div>
    <div class="footer-right">
        <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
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
