<?php

require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Product.php';

class CartController
{
    private $cart;
    private $productModel;

    public function __construct($conn)
    {
        $this->cart = new Cart();
        $this->productModel = new Product($conn);
    }

    public function add()
    {
        $productId = $_POST['product_id'] ?? null;
        $quantity = $_POST['quantity'] ?? 1;

        if (!$productId) {
            header('Location: ' . BASE_URL . '/');
            exit;
        }

        $this->cart->add($productId, $quantity);
        header('Location: ' . BASE_URL . '/cart');
        exit;
    }

    public function remove()
    {
        $productId = $_GET['product_id'] ?? null;
        if ($productId) {
            $this->cart->remove($productId);
        }

        header('Location: ' . BASE_URL . '/cart');
        exit;
    }

    public function view($conn)
    {
        $cart_items = $this->cart->getCart();
        $productsById = [];
        $total = 0.0;

        foreach ($cart_items as $id => $qty) {
            $product = $this->productModel->getProductById((int)$id);
            if (!$product) {
                continue;
            }

            $productsById[$id] = $product;
            $total += ((float)$product['price']) * (int)$qty;
        }

        include __DIR__ . '/../views/cart/cart.php';
    }
}
