<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="h1">Products</div>
<p class="muted">Pick an item and add it to your cart.</p>

<div class="grid">
    <?php foreach ($products as $p): ?>
        <div class="card col-4">
            <h3><?= htmlspecialchars($p['name']) ?></h3>
            <p class="muted"><?= htmlspecialchars($p['description']) ?></p>
            <p class="price">₱<?= htmlspecialchars(number_format((float)$p['price'], 2)) ?></p>

            <form class="row" action="<?= htmlspecialchars(BASE_URL) ?>/cart/add" method="POST">
                <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                <input style="max-width:100px" type="number" name="quantity" value="1" min="1">
                <button type="submit">Add</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
