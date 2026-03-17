<?php

require_once __DIR__ . '/../models/Order.php';

class OrderController
{
    private $order;

    public function __construct($conn)
    {
        $this->order = new Order($conn);
    }

    private function fetchCheckoutSession($checkoutSessionId)
    {
        $checkoutSessionId = trim((string)$checkoutSessionId);
        if ($checkoutSessionId === '') {
            return null;
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.paymongo.com/v1/checkout_sessions/' . rawurlencode($checkoutSessionId));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, PAYMONGO_SECRET . ':');

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode < 200 || $httpCode >= 300) {
            return null;
        }

        return json_decode($response, true);
    }

    public function success($order_id)
    {
        $order_id = (int)$order_id;
        $order = $this->order->getById($order_id);

        $checkoutSessionId = $_GET['checkout_session_id'] ?? ($_GET['id'] ?? '');
        $session = $this->fetchCheckoutSession($checkoutSessionId);

        if ($session && isset($session['data']['attributes']['payment_intent']['id'])) {
            $paymentStatus = $session['data']['attributes']['payment_intent']['attributes']['status'] ?? '';
            if ($paymentStatus === 'succeeded') {
                $this->order->updatePaymentStatus($order_id, 'paid', (string)$checkoutSessionId);
            }
        }

        $order = $this->order->getById($order_id);
        include __DIR__ . '/../views/orders/success.php';
    }

    public function cancel($order_id)
    {
        $order_id = (int)$order_id;
        $this->order->updatePaymentStatus($order_id, 'failed', '');
        $order = $this->order->getById($order_id);
        include __DIR__ . '/../views/orders/cancel.php';
    }
}
