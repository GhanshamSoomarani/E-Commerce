<?php
session_start();
include 'config.php'; 

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$action = $_POST['action'] ?? '';
$key = $_POST['key'] ?? '';

if(!isset($_SESSION['cart'][$key])){
    echo json_encode(['success'=>false,'message'=>'Item not found']);
    exit;
}

$product_id = $_SESSION['cart'][$key]['id'];
$result = $conn->query("SELECT stock FROM products WHERE id=$product_id");
if($result->num_rows == 0){
    echo json_encode(['success'=>false,'message'=>'Product not found']);
    exit;
}
$row = $result->fetch_assoc();
$currentStock = intval($row['stock']);

if($action === 'remove'){
   
    $qtyInCart = $_SESSION['cart'][$key]['qty'];
    $conn->query("UPDATE products SET stock = stock + $qtyInCart WHERE id = $product_id");

    unset($_SESSION['cart'][$key]);

} elseif($action === 'update'){
    $newQty = max(0,intval($_POST['qty']));
    $oldQty = $_SESSION['cart'][$key]['qty'];

    if($newQty > $oldQty){ 
        $diff = $newQty - $oldQty;
        if($diff > $currentStock){
            echo json_encode(['success'=>false,'message'=>"Only $currentStock items left in stock"]);
            exit;
        }
        $conn->query("UPDATE products SET stock = stock - $diff WHERE id=$product_id");
    } elseif($newQty < $oldQty){
        $diff = $oldQty - $newQty;
        $conn->query("UPDATE products SET stock = stock + $diff WHERE id=$product_id");
    }
    $_SESSION['cart'][$key]['qty'] = $newQty;

    if($newQty === 0){
        unset($_SESSION['cart'][$key]);
    }
}

$total = 0;
foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['qty'];
}

$response = [
    'success' => true,
    'grandTotal' => number_format($total,2),
    'lineTotal' => isset($_SESSION['cart'][$key]) ? number_format($_SESSION['cart'][$key]['price'] * $_SESSION['cart'][$key]['qty'],2) : '0.00'
];

echo json_encode($response);
exit;
