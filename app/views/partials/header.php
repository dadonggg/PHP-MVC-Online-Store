<?php $isLoggedIn = !empty($_SESSION['user_id']); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Store</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_URL) ?>/assets/style.css">
</head>
<body>
<div class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="<?= htmlspecialchars(BASE_URL) ?>/">Online Store</a>
        <div class="nav">
            <?php if ($isLoggedIn): ?>
                <span class="pill">Hi, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
                <a class="pill" href="<?= htmlspecialchars(BASE_URL) ?>/cart">Cart</a>
                <a class="pill" href="<?= htmlspecialchars(BASE_URL) ?>/logout">Logout</a>
            <?php else: ?>
                <a class="pill" href="<?= htmlspecialchars(BASE_URL) ?>/login">Login</a>
                <a class="pill" href="<?= htmlspecialchars(BASE_URL) ?>/register">Register</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<div class="container">
