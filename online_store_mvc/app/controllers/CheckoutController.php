<?php
require_once __DIR__ . '/../../app/models/Cart.php';
require_once __DIR__ . '/../../app/models/Order.php';

class CheckoutController {
    private $cart;
    private $order;
    private $conn;

    public function __construct($conn) {
        $this->cart  = new Cart();
        $this->order = new Order($conn);
        $this->conn  = $conn;
    }

    public function process() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/cart");
            exit;
        }

        $cart_items = $this->cart->getCart();
        if (empty($cart_items)) {
            die("Cart is empty.");
        }

        $total = 0;
        foreach ($cart_items as $id => $qty) {
            $id      = (int)$id;
            $product = $this->conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
            if ($product) {
                $total += $product['price'] * $qty;
            }
        }

        $user_id  = $_SESSION['user_id'] ?? 1;
        $order_id = $this->order->create($user_id, $total, $cart_items);

        $amount = (int)round($total * 100);
        $data = [
            "data" => [
                "attributes" => [
                    "line_items" => [[
                        "name"     => "Order #$order_id",
                        "amount"   => $amount,
                        "currency" => "PHP",
                        "quantity" => 1
                    ]],
                    "payment_method_types" => ["gcash"],
                    "success_url" => BASE_URL . "/orders/success/$order_id",
                    "cancel_url"  => BASE_URL . "/orders/cancel/$order_id"
                ]
            ]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.paymongo.com/v1/checkout_sessions");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, PAYMONGO_SECRET . ":");
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $result = json_decode($response, true);

        if ($httpCode !== 200 || empty($result['data']['attributes']['checkout_url'])) {
            $error = $result['errors'][0]['detail'] ?? 'Unknown PayMongo error.';
            die("Payment error: " . htmlspecialchars($error));
        }

        $_SESSION['pending_order_id'] = $order_id;

        header("Location: " . $result['data']['attributes']['checkout_url']);
        exit;
    }
}
