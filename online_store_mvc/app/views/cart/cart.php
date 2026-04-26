<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <a class="brand" href="<?= BASE_URL ?>/">🛒 Online<span>Store</span></a>
    <div class="nav-links">
        <a href="<?= BASE_URL ?>/">Products</a>
        <a href="<?= BASE_URL ?>/cart">
            Cart <span class="cart-badge"><?= array_sum($_SESSION['cart'] ?? []) ?></span>
        </a>
    </div>
</nav>

<div class="container">
    <h1 class="page-title">Your Cart</h1>

    <?php if (!empty($cart_items)): ?>
        <?php
        $total = 0;
        $products_in_cart = [];
        foreach ($cart_items as $id => $qty) {
            $id = (int)$id;
            $product = $GLOBALS['conn']->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
            if ($product) {
                $products_in_cart[] = ['product' => $product, 'qty' => $qty];
                $total += $product['price'] * $qty;
            }
        }
        ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Unit Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products_in_cart as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['product']['name']) ?></td>
                    <td>₱<?= number_format($item['product']['price'], 2) ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>₱<?= number_format($item['product']['price'] * $item['qty'], 2) ?></td>
                    <td>
                        <a class="btn btn-danger" href="<?= BASE_URL ?>/cart/remove?product_id=<?= $item['product']['id'] ?>">Remove</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="3">Total</td>
                    <td colspan="2">₱<?= number_format($total, 2) ?></td>
                </tr>
            </tbody>
        </table>

        <div class="cart-actions">
            <a class="btn btn-outline" href="<?= BASE_URL ?>/">← Continue Shopping</a>
            <form action="<?= BASE_URL ?>/checkout/process" method="POST">
                <button type="submit" class="btn btn-primary">Proceed to Checkout</button>
            </form>
        </div>

    <?php else: ?>
        <div class="empty-state">
            <div class="icon">🛒</div>
            <p>Your cart is empty.</p>
            <a class="btn btn-primary" href="<?= BASE_URL ?>/">Shop Now</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
