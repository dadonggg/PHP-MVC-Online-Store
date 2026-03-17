<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="h1">Payment Cancelled</div>

<div class="card">
    <?php if ($order): ?>
        <div class="notice error">Payment was cancelled or failed.</div>
        <div class="divider"></div>
        <p><strong>Order ID:</strong> <?= (int)$order['id'] ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($order['payment_status']) ?></p>
    <?php else: ?>
        <div class="notice error">Order not found.</div>
    <?php endif; ?>

    <div class="divider"></div>
    <a class="btn secondary" href="<?= htmlspecialchars(BASE_URL) ?>/cart">Back to cart</a>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
