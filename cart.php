<?php
session_start();

// Set timezone to Philippine time
date_default_timezone_set('Asia/Manila');

$message = isset($_GET['message']) ? $_GET['message'] : '';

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

if (isset($_GET['action']) && isset($_GET['item'])) {
    $action = $_GET['action'];
    $item_name = $_GET['item'];
    
    if ($action == 'increase') {
        foreach ($_SESSION['cart'] as $item) {
            if ($item['name'] == $item_name) {
                $_SESSION['cart'][] = [
                    'name' => $item['name'],
                    'price' => $item['price']
                ];
                break;
            }
        }
    } elseif ($action == 'decrease') {
        foreach ($_SESSION['cart'] as $index => $item) {
            if ($item['name'] == $item_name) {
                unset($_SESSION['cart'][$index]);
                $_SESSION['cart'] = array_values($_SESSION['cart']);
                break;
            }
        }
    }
    
    header("Location: cart.php");
    exit();
}

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$grouped_cart_items = groupCartItems($cart_items);

if (isset($_GET['remove'])) {
    $item_to_remove = $_GET['remove'];
    
    $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($item_to_remove) {
        return $item['name'] !== $item_to_remove;
    });
    
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    
    header("Location: cart.php");
    exit();
}

if (isset($_POST['checkout'])) {
    $user_address = isset($_SESSION['user_address']) ? $_SESSION['user_address'] : '';
    $user_contact = isset($_SESSION['user_contact']) ? $_SESSION['user_contact'] : '';
    
    if (empty($user_address) || empty($user_contact)) {
        header("Location: profile.php?redirect=payment");
        exit();
    }
    
    header("Location: payment_method.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Healthy Bites</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            position: relative;
            min-height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            margin-top: 60px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f8f8f8;
        }

        .item-row {
            transition: background-color 0.2s;
        }

        .item-row:hover {
            background-color: #f9f9f9;
        }

        button {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #ff5c5c;
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        button:hover {
            background-color: #ff2a2a;
        }

        .track-order-btn {
            display: inline-block;
            padding: 12px 25px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-weight: bold;
            transition: background-color 0.3s;
            margin-top: 20px;
            text-align: center;
        }

        .track-order-btn:hover {
            background-color: #2980b9;
            color: white;
            text-decoration: none;
        }

        .arrow {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 30px;
            height: 30px;
            cursor: pointer;
        }

        .remove-btn {
            width: 20px; 
            height: 20px; 
            vertical-align: middle; 
            margin-left: 10px;
            cursor: pointer;
        }

        .total-price {
            font-weight: bold;
            font-size: 1.3em;
            margin-top: 20px;
            text-align: right;
            padding: 10px;
            background-color: #f8f8f8;
            border-radius: 5px;
        }

        .empty-cart {
            text-align: center;
            padding: 30px;
            color: #666;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s;
            line-height: 1;
        }

        .quantity-btn:hover {
            background-color: #45a049;
        }

        .quantity-btn.decrease {
            background-color: #f44336;
        }

        .quantity-btn.decrease:hover {
            background-color: #d32f2f;
        }

        .quantity-display {
            min-width: 40px;
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 5px;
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
    </style>
    <script>
        window.onload = function() {
            const message = '<?php echo $message; ?>';
            if (message) {
                alert(message);
            }
        };
    </script>
</head>
<body>

<img src="food_images/arrow_icon.png" alt="Back Arrow" class="arrow" onclick="window.location.href='index.php';">
<a href="order_history.php" class="track-order-btn" style="position: absolute; top: 20px; right: 20px;">Track Previous Order</a>

<div class="container">
    <h2>Your Cart</h2>

    <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <p>Your cart is empty.</p>
        </div>
    <?php else: ?>
        <div style="max-height: 500px; overflow-y: auto;">
            <table>
                <tr>
                    <th>Item Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
                <?php 
                $total = 0;
                foreach ($grouped_cart_items as $item): 
                    $total += $item['total_price'];
                ?>
                    <tr class="item-row">
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>₱<?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <div class="quantity-control">
                                <button class="quantity-btn decrease" onclick="window.location.href='cart.php?action=decrease&item=<?php echo urlencode($item['name']); ?>'">-</button>
                                <span class="quantity-display"><?php echo $item['quantity']; ?></span>
                                <button class="quantity-btn" onclick="window.location.href='cart.php?action=increase&item=<?php echo urlencode($item['name']); ?>'">+</button>
                            </div>
                        </td>
                        <td>₱<?php echo number_format($item['total_price'], 2); ?></td>
                        <td>
                            <a href="cart.php?remove=<?php echo urlencode($item['name']); ?>">
                                <img src="food_images/remove.webp" alt="Remove Item" class="remove-btn">
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="total-price">
            Total: ₱<?php echo number_format($total, 2); ?>
        </div>

        <form method="POST">
            <button type="submit" name="checkout">Checkout</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>