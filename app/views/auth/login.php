<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="card">
    <div class="h1">Login</div>
    <p class="muted">Sign in to continue.</p>

    <?php if (!empty($error)): ?>
        <div class="notice error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form class="form" method="POST" action="<?= htmlspecialchars(BASE_URL) ?>/login">
        <div>
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Login</button>
    </form>

    <div class="divider"></div>
    <a class="btn secondary" href="<?= htmlspecialchars(BASE_URL) ?>/register">Create account</a>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
