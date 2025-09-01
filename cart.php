<?php
session_start();
$total = 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Elvora</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 28px;
            color: #333;
        }

        img {
            width: 80px;
            border-radius: 8px;
        }

        .checkout-btn {
            display: inline-block;
            background: #28a745;
            color: #fff;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
        }

        .checkout-btn.disabled {
            background: #ccc;
            pointer-events: none;
        }
    </style>
</head>

<body>

    <?php include "navbar.php"; ?>

    <div class="container">
        <h2>🛒 Your Shopping Cart</h2>

        <?php if (!empty($_SESSION['cart'])): ?>
            <table id="cart-table">
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Size</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($_SESSION['cart'] as $key => $item):
                    $lineTotal = $item['price'] * $item['qty'];
                    $total += $lineTotal;
                ?>
                    <tr data-key="<?= $key ?>">
                        <td><img src="<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>"></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= htmlspecialchars($item['size']) ?></td>
                        <td>$<?= number_format($item['price'], 2) ?></td>
                        <td><input type="number" class="qty-input" data-key="<?= $key ?>" value="<?= $item['qty'] ?>" min="0"></td>
                        <td class="line-total">$<?= number_format($lineTotal, 2) ?></td>
                        <td><button class="remove-btn" data-key="<?= $key ?>">Remove</button></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <div class="total-box">Grand Total: $<span id="grand-total"><?= number_format($total, 2) ?></span></div>
            <div style="text-align:right; margin-top:20px;">
                <a href="checkout.php" class="checkout-btn <?= $total == 0 ? 'disabled' : '' ?>" id="checkout-btn">Proceed to Checkout ➝</a>
            </div>

        <?php else: ?>
            <div class="empty">Your cart is empty 😢</div>
        <?php endif; ?>
    </div>

    <script>
        $(document).ready(function() {

            function updateCheckoutButton(grandTotal) {
                if (parseFloat(grandTotal) === 0) {
                    $('#checkout-btn').addClass('disabled');
                } else {
                    $('#checkout-btn').removeClass('disabled');
                }
            }

            // Initialize button state
            updateCheckoutButton($('#grand-total').text());

            // Remove item on click
            $('.remove-btn').click(function() {
                let key = $(this).data('key');
                $.post('ajax_cart.php', {
                    action: 'remove',
                    key: key
                }, function(res) {
                    let response = JSON.parse(res);
                    if (response.success) {
                        $('tr[data-key="' + key + '"]').remove();
                        $('#grand-total').text(response.grandTotal);
                        updateCheckoutButton(response.grandTotal);
                        if (response.grandTotal == "0.00") {
                            $('#cart-table').after('<div class="empty">Your cart is empty 😢</div>');
                            $('#cart-table').remove();
                        }
                    }
                });
            });
            $('.qty-input').on('change', function() {
                let key = $(this).data('key');
                let qty = parseInt($(this).val());
                if (qty < 0) qty = 0;
                $.post('ajax_cart.php', {
                    action: 'update',
                    key: key,
                    qty: qty
                }, function(res) {
                    let response = JSON.parse(res);
                    if (response.success) {
                        if (qty === 0) {
                            $('tr[data-key="' + key + '"]').remove();
                        } else {
                            $('tr[data-key="' + key + '"] .line-total').text('$' + response.lineTotal);
                        }
                        $('#grand-total').text(response.grandTotal);
                        updateCheckoutButton(response.grandTotal);
                        if (response.grandTotal == "0.00") {
                            $('#cart-table').after('<div class="empty">Your cart is empty 😢</div>');
                            $('#cart-table').remove();
                        }
                    } else {
                        alert(response.message);
                    }
                });
            });

        });
    </script>

</body>

</html>