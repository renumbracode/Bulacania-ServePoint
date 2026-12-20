<?= $this->extend('layout/auth') ?>

<?= $this->section('content') ?>
<div class="auth-shell">
    <div class="animate-in auth-brand-panel" data-animate="fade-up">
        <div class="brand-logo-wrap">
            <img src="<?= esc(brand_logo_url()) ?>" alt="Bulacania ServePoint" class="logo">
        </div>
        <span class="brand-kicker">Bulacania ServePoint</span>
        <h1>Choose a new<br>password.</h1>
        <p>Use a strong password you don’t use elsewhere.</p>
        <div class="auth-brand-footer">Bulacania-ServePoint | Smart Carinderia Solutions</div>
    </div>

    <div class="auth-form-panel">
        <div class="auth-card login-card">
            <h2>Reset Password</h2>
            <p class="auth-sub">Enter your new password below.</p>

            <?php if ($msg = session()->getFlashdata('error')): ?>
                <div class="alert alert-danger mb-3"><?= esc($msg) ?></div>
            <?php endif; ?>
            <?php if ($errors = session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0">
                        <?php foreach ((array) $errors as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('reset-password') ?>" method="post" autocomplete="off">
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= esc($token ?? '') ?>">
                <div class="mb-3">
                    <label for="password" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="At least 8 characters" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password_confirm" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Re-enter new password" required>
                </div>
                <button type="submit" class="btn-login">Reset Password</button>
            </form>

            <div class="text-center mt-3">
                <a href="<?= site_url('login') ?>" class="small">Back to login</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
