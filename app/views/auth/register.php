<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="card">
    <div class="h1">Register</div>
    <p class="muted">Create your account.</p>

    <?php if (!empty($error)): ?>
        <div class="notice error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form class="form" method="POST" action="<?= htmlspecialchars(BASE_URL) ?>/register">
        <div>
            <label>Name</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Register</button>
    </form>

    <div class="divider"></div>
    <a class="btn secondary" href="<?= htmlspecialchars(BASE_URL) ?>/login">Back to login</a>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
