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
    <title>Drinks & Beverages - Healthy Bites</title>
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

        .item p {
            font-weight: bold;
            color: #333;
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
        
        .category-separator {
            grid-column: 1 / -1;
            text-align: center;
            margin: 30px 0 20px 0;
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            border-bottom: 2px solid #ff5c5c;
            padding-bottom: 10px;
        }
        
        .nav-icon {
            width: 30px;
            height: 30px;
            margin: 0 10px;
            vertical-align: middle;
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

<img src="food_images/banner.png" alt="Advertising Banner" class="banner">

<div class="beverages-heading">
    <h2>Drinks & Beverages</h2>
</div>

<div class="semi-header">
    <p>Quench your thirst with our refreshing drinks and satisfying beverages.</p>
</div>

<main>
    <div class="items">
        <!-- Drinks Section -->
        <div class="category-separator">Drinks & Beverages</div>
        
        <div class="item">
            <img src="food_images/Taho.jpg" alt="Taho">
            <h3>Taho</h3>
            <p>₱30.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Taho">
                <input type="hidden" name="itemPrice" value="30.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/Pandan Iced Tea.jpg" alt="Pandan Iced Tea">
            <h3>Pandan Iced Tea</h3>
            <p>₱165.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Pandan Iced Tea">
                <input type="hidden" name="itemPrice" value="165.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/Calamansi juice.jpg" alt="Calamansi Juice">
            <h3>Calamansi Juice</h3>
            <p>₱130.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Calamansi Juice">
                <input type="hidden" name="itemPrice" value="130.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/Ice tea.jpg" alt="Iced Tea">
            <h3>Iced Tea</h3>
            <p>₱95.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Iced Tea">
                <input type="hidden" name="itemPrice" value="95.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/Mango-Banana Smoothie.jpg" alt="Mango-Banana Smoothie">
            <h3>Mango-Banana Smoothie</h3>
            <p>₱145.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Smoothie">
                <input type="hidden" name="itemPrice" value="145.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/Cold-Brew-Coffee.jpg" alt="Cold Brew Coffee">
            <h3>Cold Brew Coffee</h3>
            <p>₱135.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Cold Brew Coffee">
                <input type="hidden" name="itemPrice" value="135.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/pineapple-juice.jpg" alt="Pineapple Juice">
            <h3>Pineapple Juice</h3>
            <p>₱125.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Pineapple Juice">
                <input type="hidden" name="itemPrice" value="125.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/green-tea-scaled.jpg" alt="Green Tea">
            <h3>Green Tea</h3>
            <p>₱110.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Green Tea">
                <input type="hidden" name="itemPrice" value="110.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/mango-shake-image.jpeg" alt="Mango Shake">
            <h3>Mango Shake</h3>
            <p>₱150.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Mango Shake">
                <input type="hidden" name="itemPrice" value="150.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/watermelon-pineapple-juice.jpg" alt="Watermelon Smoothie">
            <h3>Watermelon Smoothie</h3>
            <p>₱135.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Watermelon Smoothie">
                <input type="hidden" name="itemPrice" value="135.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/cranberry_juice.webp" alt="Cranberry Juice">
            <h3>Cranberry Juice</h3>
            <p>₱175.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Cranberry Juice">
                <input type="hidden" name="itemPrice" value="175.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/Grapefruit jouice.jpg" alt="Grapefruit Smoothie">
            <h3>Grapefruit Smoothie</h3>
            <p>₱145.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Grapefruit Smoothie">
                <input type="hidden" name="itemPrice" value="145.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/Strawberry.jpg" alt="Strawberry Smoothie">
            <h3>Strawberry Smoothie</h3>
            <p>₱165.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Strawberry Smoothie">
                <input type="hidden" name="itemPrice" value="165.00">
                <button type="button" class="add-to-cart">Add to Cart</button>
            </form>
        </div>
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
                if (event.target.classList.contains('add-to-cart')) {
                    // Prevent form submission
                    event.preventDefault();
                    
                    // Get drink info from the form
                    const form = event.target.closest('form');
                    const drinkName = form.querySelector('input[name="itemName"]').value;
                    const drinkPrice = parseFloat(form.querySelector('input[name="itemPrice"]').value);
                    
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
        });
    </script>
</body>
</html>