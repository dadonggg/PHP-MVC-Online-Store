<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="h1">Your Cart</div>

<div class="card">
    <?php if (!empty($cart_items)): ?>
        <div class="table">
            <?php foreach ($cart_items as $id => $qty): ?>
                <?php if (!isset($productsById[$id])) continue; ?>
                <?php $product = $productsById[$id]; ?>
                <?php $subtotal = ((float)$product['price']) * (int)$qty; ?>

                <div class="row" style="justify-content:space-between">
                    <div>
                        <div><strong><?= htmlspecialchars($product['name']) ?></strong></div>
                        <div class="muted">₱<?= htmlspecialchars(number_format((float)$product['price'], 2)) ?> x <?= (int)$qty ?></div>
                    </div>
                    <div class="row">
                        <div class="price">₱<?= htmlspecialchars(number_format($subtotal, 2)) ?></div>
                        <a class="btn danger" href="<?= htmlspecialchars(BASE_URL) ?>/cart/remove?product_id=<?= (int)$id ?>">Remove</a>
                    </div>
                </div>
                <div class="divider"></div>
            <?php endforeach; ?>
        </div>

        <div class="row" style="justify-content:space-between">
            <div class="muted">Total</div>
            <div class="price">₱<?= htmlspecialchars(number_format($total, 2)) ?></div>
        </div>
        <div class="divider"></div>

        <div class="row">
            <a class="btn secondary" href="<?= htmlspecialchars(BASE_URL) ?>/">Continue shopping</a>
            <a class="btn" href="<?= htmlspecialchars(BASE_URL) ?>/checkout">Checkout</a>
        </div>
    <?php else: ?>
        <p class="muted">Cart is empty</p>
        <a class="btn secondary" href="<?= htmlspecialchars(BASE_URL) ?>/">Back to products</a>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
