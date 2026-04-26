<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <a class="brand" href="<?= BASE_URL ?>/">🛒 Online<span>Store</span></a>
    <div class="nav-links">
        <a href="<?= BASE_URL ?>/">Products</a>
    </div>
</nav>

<div class="success-card">
    <div class="icon">✅</div>
    <h1>Payment Successful!</h1>
    <p>Thank you! Your order <strong>#<?= $order['id'] ?></strong> has been confirmed.</p>

    <table class="order-table">
        <thead>
            <tr><th>Product</th><th>Qty</th><th>Price</th></tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>₱<?= number_format($item['price'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="2">Total</td>
                <td>₱<?= number_format($order['total_amount'], 2) ?></td>
            </tr>
        </tbody>
    </table>

    <a class="btn btn-success" href="<?= BASE_URL ?>/">Continue Shopping</a>
</div>

</body>
</html>
