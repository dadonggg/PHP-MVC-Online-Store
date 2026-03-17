<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="h1">Checkout</div>

<div class="card">
    <?php if (!empty($cart_items)): ?>
        <p class="muted">Review your total, then proceed to payment.</p>
        <div class="row" style="justify-content:space-between">
            <div class="muted">Total</div>
            <div class="price">₱<?= htmlspecialchars(number_format($total, 2)) ?></div>
        </div>
        <div class="divider"></div>

        <form method="POST" action="<?= htmlspecialchars(BASE_URL) ?>/checkout/process">
            <button type="submit">Pay with GCash / Card</button>
        </form>

        <div class="divider"></div>
        <a class="btn secondary" href="<?= htmlspecialchars(BASE_URL) ?>/cart">Back to cart</a>
    <?php else: ?>
        <p class="muted">Cart is empty</p>
        <a class="btn secondary" href="<?= htmlspecialchars(BASE_URL) ?>/">Back to products</a>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
