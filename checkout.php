<?php
session_start();

$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['qty'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['cart'] = [];

    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Order Placed</title>
        <style>
            body { font-family: 'Segoe UI', sans-serif; background:#f8f9fa; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
            .success-box { background:#fff; padding:40px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.1); text-align:center; }
            .success-box h2 { color:#28a745; margin-bottom:15px; }
            a { display:inline-block; margin-top:15px; padding:10px 20px; background:#28a745; color:#fff; text-decoration:none; border-radius:8px; transition:0.3s; }
            a:hover { background:#218838; }
        </style>
    </head>
    <body>
        <div class='success-box'>
            <h2>✅ Thank you! Your order has been placed.</h2>
            <p>We’ll contact you soon with delivery details.</p>
            <a href='shop.php'>Continue Shopping</a>
        </div>
    </body>
    </html>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Elvora</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .checkout-container {
            max-width: 500px;
            width: 100%;
            background: #fff;
            padding: 30px;
            margin: 50px auto;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        label {
            font-weight: bold;
            margin-top: 15px;
            display: block;
            color: #444;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #28a745;
            outline: none;
            box-shadow: 0 0 5px rgba(40, 167, 69, 0.3);
        }

        textarea {
            resize: none;
            height: 100px;
        }

        button {
            width: 100%;
            background: #28a745;
            color: #fff;
            padding: 14px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 25px;
            transition: 0.3s;
        }

        button:hover {
            background: #218838;
        }

        .total-box {
            text-align: right;
            font-size: 18px;
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <?php include "navbar.php"; ?>

    <div class="checkout-container">
        <h2>🛍️ Checkout</h2>

        <div class="total-box">Grand Total: $<?= number_format($total, 2) ?></div>

        <form method="post">
            <label>Full Name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Address</label>
            <textarea name="address" required></textarea>

            <label>Payment Method</label>
            <select name="payment" required>
                <option value="">Select Payment</option>
                <option>Cash on Delivery</option>
                <option>Credit Card</option>
            </select>

            <button type="submit">Place Order ➝</button>
        </form>
    </div>

    <?php include "footer.php"; ?>

</body>

</html>