<?php

require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Product.php';

class CheckoutController
{
    private $cart;
    private $order;
    private $product;

    public function __construct($conn)
    {
        $this->cart = new Cart();
        $this->order = new Order($conn);
        $this->product = new Product($conn);
    }

    public function view($conn)
    {
        $cart_items = $this->cart->getCart();
        $total = 0.0;

        foreach ($cart_items as $id => $qty) {
            $p = $this->product->getProductById((int)$id);
            if (!$p) {
                continue;
            }

            $total += ((float)$p['price']) * (int)$qty;
        }

        include __DIR__ . '/../views/checkout/checkout.php';
    }

    public function process($conn)
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $cart_items = $this->cart->getCart();
        if (!$cart_items) {
            die('Cart is empty');
        }

        $total = 0.0;
        foreach ($cart_items as $id => $qty) {
            $p = $this->product->getProductById((int)$id);
            if (!$p) {
                continue;
            }
            $total += ((float)$p['price']) * (int)$qty;
        }

        if ($total <= 0) {
            die('Invalid cart total');
        }

        $order_id = $this->order->create((int)$_SESSION['user_id'], $total, $cart_items);

        $amount = (int)round($total * 100);

        $data = [
            'data' => [
                'attributes' => [
                    'line_items' => [
                        [
                            'name' => 'Order #' . $order_id,
                            'amount' => $amount,
                            'currency' => 'PHP',
                            'quantity' => 1,
                        ],
                    ],
                    'payment_method_types' => ['gcash', 'card'],
                    'metadata' => [
                        'order_id' => (string)$order_id,
                    ],
                    'success_url' => BASE_URL . '/orders/success/' . $order_id,
                    'cancel_url' => BASE_URL . '/orders/cancel/' . $order_id,
                ],
            ],
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.paymongo.com/v1/checkout_sessions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, PAYMONGO_SECRET . ':');
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        $curlErrNo = curl_errno($ch);
        $curlErr = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $result = json_decode($response, true);

        if ($response === false || $curlErrNo) {
            http_response_code(500);
            echo 'PayMongo request failed. cURL error (' . (int)$curlErrNo . '): ' . htmlspecialchars((string)$curlErr);
            exit;
        }

        if ($httpCode < 200 || $httpCode >= 300) {
            $detail = '';
            if (is_array($result) && isset($result['errors'][0]['detail'])) {
                $detail = (string)$result['errors'][0]['detail'];
            }

            http_response_code(500);
            echo 'PayMongo error (HTTP ' . (int)$httpCode . '): ' . htmlspecialchars($detail) . "\n\n";
            echo htmlspecialchars((string)$response);
            exit;
        }

        $checkoutUrl = $result['data']['attributes']['checkout_url'] ?? null;
        $checkoutId = $result['data']['id'] ?? '';

        if (!$checkoutUrl) {
            die('Missing checkout_url from PayMongo');
        }

        $this->order->updatePaymentStatus($order_id, 'pending', $checkoutId);

        header('Location: ' . $checkoutUrl);
        exit;
    }
}
