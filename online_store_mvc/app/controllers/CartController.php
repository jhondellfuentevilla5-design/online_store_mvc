<?php
require_once __DIR__ . '/../../app/models/Cart.php';
require_once __DIR__ . '/../../app/models/Product.php';

class CartController {
    private $cart;
    private $productModel;

    public function __construct($conn) {
        $this->cart = new Cart();
        $this->productModel = new Product($conn);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/");
            exit;
        }
        $product_id = (int)($_POST['product_id'] ?? 0);
        $quantity   = (int)($_POST['quantity']   ?? 1);
        if ($product_id > 0 && $quantity > 0) {
            $this->cart->add($product_id, $quantity);
        }
        header("Location: " . BASE_URL . "/cart");
        exit;
    }

    public function remove() {
        $product_id = (int)($_GET['product_id'] ?? 0);
        if ($product_id > 0) {
            $this->cart->remove($product_id);
        }
        header("Location: " . BASE_URL . "/cart");
        exit;
    }

    public function view() {
        $cart_items = $this->cart->getCart();
        include __DIR__ . '/../views/cart/cart.php';
    }
}
