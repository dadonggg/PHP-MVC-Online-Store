<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="h1">Order</div>

<div class="card">
    <?php if ($order): ?>
        <div class="notice success">Payment page completed. Your order status is shown below.</div>
        <div class="divider"></div>
        <p><strong>Order ID:</strong> <?= (int)$order['id'] ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($order['payment_status']) ?></p>
        <p><strong>Total:</strong> ₱<?= htmlspecialchars(number_format((float)$order['total_amount'], 2)) ?></p>
    <?php else: ?>
        <div class="notice error">Order not found.</div>
    <?php endif; ?>

    <div class="divider"></div>
    <a class="btn secondary" href="<?= htmlspecialchars(BASE_URL) ?>/">Back to products</a>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
