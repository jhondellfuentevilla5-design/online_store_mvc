<?php
require_once __DIR__ . '/../../app/models/Order.php';
require_once __DIR__ . '/../../app/models/Cart.php';

class OrderController {
    private $order;
    private $cart;

    public function __construct($conn) {
        $this->order = new Order($conn);
        $this->cart  = new Cart();
    }

    public function success($order_id) {
        $order_id = (int)$order_id;
        $order    = $this->order->getOrderById($order_id);

        if (!$order) {
            http_response_code(404);
            die("Order not found.");
        }

        $this->order->updatePaymentStatus($order_id, 'paid');
        $this->cart->clear();

        $items = $this->order->getOrderItems($order_id);
        include __DIR__ . '/../views/orders/success.php';
    }

    public function cancel($order_id) {
        $order_id = (int)$order_id;
        $this->order->updatePaymentStatus($order_id, 'failed');
        header("Location: " . BASE_URL . "/cart");
        exit;
    }
}
