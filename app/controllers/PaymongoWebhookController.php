<?php

require_once __DIR__ . '/../models/Order.php';

class PaymongoWebhookController
{
    private $order;

    public function __construct($conn)
    {
        $this->order = new Order($conn);
    }

    private function verifySignature($payload)
    {
        $secret = (string)PAYMONGO_WEBHOOK_SECRET;
        if ($secret === '') {
            return true;
        }

        $header = $_SERVER['HTTP_PAYMONGO_SIGNATURE'] ?? '';
        if ($header === '') {
            return false;
        }

        $parts = explode(',', $header);
        $timestamp = null;
        $sig = null;

        foreach ($parts as $part) {
            $kv = explode('=', trim($part), 2);
            if (count($kv) !== 2) {
                continue;
            }
            if ($kv[0] === 't') {
                $timestamp = $kv[1];
            }
            if ($kv[0] === 'v1') {
                $sig = $kv[1];
            }
        }

        if ($timestamp === null || $sig === null) {
            return false;
        }

        $signedPayload = $timestamp . '.' . $payload;
        $expected = hash_hmac('sha256', $signedPayload, $secret);

        return hash_equals($expected, $sig);
    }

    public function handle()
    {
        $payload = file_get_contents('php://input');

        if (!$this->verifySignature($payload)) {
            http_response_code(400);
            echo 'Invalid signature';
            return;
        }

        $event = json_decode($payload, true);
        if (!is_array($event)) {
            http_response_code(400);
            echo 'Invalid payload';
            return;
        }

        $type = $event['data']['attributes']['type'] ?? ($event['data']['type'] ?? '');
        $data = $event['data']['attributes']['data'] ?? ($event['data']['attributes'] ?? []);

        $status = null;
        if ($type === 'checkout_session.payment.paid' || $type === 'payment.paid') {
            $status = 'paid';
        }
        if ($type === 'checkout_session.payment.failed' || $type === 'payment.failed') {
            $status = 'failed';
        }

        if ($status === null) {
            http_response_code(200);
            echo 'Ignored';
            return;
        }

        $checkoutSessionId = $data['id'] ?? ($data['attributes']['id'] ?? '');
        $metaOrderId = $data['attributes']['metadata']['order_id'] ?? ($data['metadata']['order_id'] ?? null);

        $orderId = $metaOrderId ? (int)$metaOrderId : 0;
        if ($orderId <= 0 && $checkoutSessionId !== '') {
            $order = $this->order->findByPaymentReference((string)$checkoutSessionId);
            if ($order) {
                $orderId = (int)$order['id'];
            }
        }

        if ($orderId > 0) {
            $this->order->updatePaymentStatus($orderId, $status, (string)$checkoutSessionId);
        }

        http_response_code(200);
        echo 'OK';
    }
}
