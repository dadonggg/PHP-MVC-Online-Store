<?php

require_once __DIR__ . '/../config/config.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$appBasePath = parse_url(BASE_URL, PHP_URL_PATH);
$appBasePath = rtrim((string)$appBasePath, '/');
if ($appBasePath !== '' && strpos($path, $appBasePath) === 0) {
    $path = substr($path, strlen($appBasePath));
}

if (strpos($path, '/public') === 0) {
    $path = substr($path, strlen('/public'));
}

if ($path === '' || $path === false) {
    $path = '/';
}

require_once __DIR__ . '/../app/controllers/ProductController.php';
require_once __DIR__ . '/../app/controllers/CartController.php';
require_once __DIR__ . '/../app/controllers/CheckoutController.php';
require_once __DIR__ . '/../app/controllers/OrderController.php';
require_once __DIR__ . '/../app/controllers/PaymongoWebhookController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$publicRoutes = [
    '/login',
    '/register',
    '/logout',
    '/paymongo/webhook',
];

$isPublic = in_array($path, $publicRoutes, true);
if (!$isPublic && empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/login');
    exit;
}

switch (true) {
    case $path === '/':
        $ctrl = new ProductController($conn);
        $ctrl->index();
        break;

    case $path === '/login' && $_SERVER['REQUEST_METHOD'] === 'GET':
        $ctrl = new AuthController($conn);
        $ctrl->showLogin();
        break;

    case $path === '/login' && $_SERVER['REQUEST_METHOD'] === 'POST':
        $ctrl = new AuthController($conn);
        $ctrl->login();
        break;

    case $path === '/register' && $_SERVER['REQUEST_METHOD'] === 'GET':
        $ctrl = new AuthController($conn);
        $ctrl->showRegister();
        break;

    case $path === '/register' && $_SERVER['REQUEST_METHOD'] === 'POST':
        $ctrl = new AuthController($conn);
        $ctrl->register();
        break;

    case $path === '/logout':
        $ctrl = new AuthController($conn);
        $ctrl->logout();
        break;

    case $path === '/cart':
        $ctrl = new CartController($conn);
        $ctrl->view($conn);
        break;

    case $path === '/cart/add':
        $ctrl = new CartController($conn);
        $ctrl->add();
        break;

    case $path === '/cart/remove':
        $ctrl = new CartController($conn);
        $ctrl->remove();
        break;

    case $path === '/checkout':
        $ctrl = new CheckoutController($conn);
        $ctrl->view($conn);
        break;

    case $path === '/checkout/process':
        $ctrl = new CheckoutController($conn);
        $ctrl->process($conn);
        break;

    case preg_match('#^/orders/success/(\d+)$#', $path, $m) === 1:
        $ctrl = new OrderController($conn);
        $ctrl->success((int)$m[1]);
        break;

    case preg_match('#^/orders/cancel/(\d+)$#', $path, $m) === 1:
        $ctrl = new OrderController($conn);
        $ctrl->cancel((int)$m[1]);
        break;

    case $path === '/paymongo/webhook':
        $ctrl = new PaymongoWebhookController($conn);
        $ctrl->handle();
        break;

    default:
        http_response_code(404);
        echo 'Page not found';
        break;
}
