<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['id']);
    $size = $_POST['size'];
    $qty = intval($_POST['qty']);

    $result = $conn->query("SELECT * FROM products WHERE id=$product_id");
    if ($result->num_rows == 0) die("Product not found.");

    $product = $result->fetch_assoc();
    $stock = intval($product['stock']);

    if ($qty > $stock) die("Cannot add more than available stock.");

    $cart_key = $product_id . '-' . $size;

    
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    
    $prev_qty = $_SESSION['cart'][$cart_key]['qty'] ?? 0;

    if ($prev_qty + $qty > $stock) die("Cannot add more than available stock.");

    $_SESSION['cart'][$cart_key] = [
        'id' => $product_id,
        'name' => $product['name'],
        'price' => $product['price'],
        'size' => $size,
        'qty' => $prev_qty + $qty,
        'image' => $product['image']
    ];

   
    $conn->query("UPDATE products SET stock=stock-$qty WHERE id=$product_id");

    header("Location: cart.php");
    exit;
}
?>
