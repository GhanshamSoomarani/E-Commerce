<?php
session_start();
if (isset($_POST['update']) && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $sizes) {
        foreach ($sizes as $size => $qty) {
            $qty = intval($qty);
            if ($qty > 0 && isset($_SESSION['cart'][$id][$size])) {
                $_SESSION['cart'][$id][$size]['quantity'] = $qty;
            }
        }
    }
}

if (isset($_POST['remove'])) {
    list($id, $size) = explode(":", $_POST['remove']);
    unset($_SESSION['cart'][$id][$size]);
    if (empty($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
}

header("Location: cart.php");
exit;
