<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Store</title>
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
    <h1 class="page-title">Our Products</h1>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <div class="icon">📦</div>
            <p>No products available yet.</p>
        </div>
    <?php else: ?>
    <div class="products-grid">
        <?php foreach ($products as $p): ?>
        <div class="product-card">
            <?php if ($p['image']): ?>
                <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
            <?php else: ?>
                <img src="https://placehold.co/400x180/e2e8f0/94a3b8?text=No+Image" alt="No image">
            <?php endif; ?>
            <div class="card-body">
                <h3><?= htmlspecialchars($p['name']) ?></h3>
                <p><?= htmlspecialchars($p['description']) ?></p>
                <p class="price">₱<?= number_format($p['price'], 2) ?></p>
                <form action="<?= BASE_URL ?>/cart/add" method="POST">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1" aria-label="Quantity">
                    <button type="submit" class="btn btn-primary">Add to Cart</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
