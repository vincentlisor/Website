<?php
session_start();

if (isset($_POST['itemName']) && isset($_POST['itemPrice'])) {

    $item_name = $_POST['itemName'];
    $item_price = $_POST['itemPrice'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = []; 
    }

    $item = [
        'name' => $item_name,
        'price' => $item_price
    ];

    $_SESSION['cart'][] = $item;

    $referrer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
    
    $scrollPosition = isset($_POST['scrollPosition']) ? intval($_POST['scrollPosition']) : 0;
    $redirectUrl = $referrer . (strpos($referrer, '?') !== false ? '&' : '?') . 'scrollPosition=' . $scrollPosition;
    
    header("Location: " . $redirectUrl);
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
