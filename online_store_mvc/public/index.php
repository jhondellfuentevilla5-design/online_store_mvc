<?php
require_once __DIR__ . '/../config/config.php';

$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base    = '/online_store_mvc/online_store_mvc/public';
$route   = str_replace($base, '', $request);
$route   = rtrim($route, '/') ?: '/';

if (preg_match('#^/orders/success/(\d+)$#', $route, $m)) {
    require_once __DIR__ . '/../app/controllers/OrderController.php';
    (new OrderController($conn))->success($m[1]);
    exit;
}

if (preg_match('#^/orders/cancel/(\d+)$#', $route, $m)) {
    require_once __DIR__ . '/../app/controllers/OrderController.php';
    (new OrderController($conn))->cancel($m[1]);
    exit;
}

switch ($route) {
    case '/':
        require_once __DIR__ . '/../app/controllers/ProductController.php';
        (new ProductController($conn))->index();
        break;

    case '/cart':
        require_once __DIR__ . '/../app/controllers/CartController.php';
        (new CartController($conn))->view();
        break;

    case '/cart/add':
        require_once __DIR__ . '/../app/controllers/CartController.php';
        (new CartController($conn))->add();
        break;

    case '/cart/remove':
        require_once __DIR__ . '/../app/controllers/CartController.php';
        (new CartController($conn))->remove();
        break;

    case '/checkout/process':
        require_once __DIR__ . '/../app/controllers/CheckoutController.php';
        (new CheckoutController($conn))->process();
        break;

    default:
        http_response_code(404);
        echo "<h2>404 – Page not found</h2><a href='" . BASE_URL . "/'>Go Home</a>";
        break;
}
