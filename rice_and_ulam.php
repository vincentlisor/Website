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
    <title>Rice & Ulam - Healthy Bites</title>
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
        
        .nav-icon {
            width: 30px;
            height: 30px;
            margin: 0 10px;
            vertical-align: middle;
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
    <h2>Rice & Ulam</h2>
</div>

<div class="semi-header">
    <p>Fill your plate with our delicious rice meals and ulam.</p>
</div>

<main>
    <div class="items">

        <div class="item">
            <img src="food_images/rice.jpg" alt="Sinigang Hipon">
            <h3>Rice</h3>
            <p>₱20.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Rice">
                <input type="hidden" name="itemPrice" value="20.00">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/chicken tinola.jpg" alt="Radish">
            <h3>Chicken Tinola</h3>
            <p>₱85.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Chicken Tinola">
                <input type="hidden" name="itemPrice" value="85.00">
                <button type="button" class="add-to-cart meal-item" data-category="ulam">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/Garlic rice.jpg" alt="Garlic Rice">
            <h3>Garlic Rice</h3>
            <p>₱35.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Garlic Rice">
                <input type="hidden" name="itemPrice" value="35.00">
                <button type="submit" class="add-to-cart">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/chicken adobo.jpg" alt="Adobo">
            <h3>Chicken Leg</h3>
            <p>₱135.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Chicken Leg">
                <input type="hidden" name="itemPrice" value="135.00">
                <button type="button" class="add-to-cart meal-item" data-category="ulam">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/sinigang baboy.jpg" alt="Longganisa">
            <h3>Sinigang Baboy</h3>
            <p>₱99.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Sinigang Baboy">
                <input type="hidden" name="itemPrice" value="99.00">
                <button type="button" class="add-to-cart meal-item" data-category="ulam">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/lumpia.jpg" alt="Pork Steak">
            <h3>Lumpiang Sariwa</h3>
            <p>₱165.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Lumpiang Sariwa">
                <input type="hidden" name="itemPrice" value="165.00">
                <button type="button" class="add-to-cart meal-item" data-category="ulam">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/monggo.jpg" alt="Tapa">
            <h3>Monggo</h3>
            <p>₱110.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Monggo">
                <input type="hidden" name="itemPrice" value="110.00">
                <button type="button" class="add-to-cart meal-item" data-category="ulam">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/tortang talong.jpg" alt="Hotdog">
            <h3>Tortang Talong</h3>
            <p>₱55.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Tortang Talong">
                <input type="hidden" name="itemPrice" value="55.00">
                <button type="button" class="add-to-cart meal-item" data-category="ulam">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/Ginataang Kalabasa at Sitaw.jpg" alt="Lechon Kawali">
            <h3>Ginataang Kalabasa at Sitaw</h3>
            <p>₱175.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Ginataang Kalabasa at Sitaw">
                <input type="hidden" name="itemPrice" value="175.00">
                <button type="button" class="add-to-cart meal-item" data-category="ulam">Add to Cart</button>
            </form>
        </div>

        <div class="item">
            <img src="food_images/kare kare.jpg" alt="Pancit">
            <h3>Kare-Kare</h3>
            <p>₱105.00</p>
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="itemName" value="Kare-Kare">
                <input type="hidden" name="itemPrice" value="105.00">
                <button type="button" class="add-to-cart meal-item" data-category="ulam">Add to Cart</button>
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