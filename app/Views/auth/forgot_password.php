<?= $this->extend('layout/auth') ?>

<?= $this->section('content') ?>
<div class="auth-shell">
    <div class="animate-in auth-brand-panel" data-animate="fade-up">
        <div class="brand-logo-wrap">
            <img src="<?= esc(brand_logo_url()) ?>" alt="Bulacania ServePoint" class="logo">
        </div>
        <span class="brand-kicker">Bulacania ServePoint</span>
        <h1>Reset your<br>password.</h1>
        <p>Enter your username or email and we’ll prepare a secure reset link.</p>
        <div class="auth-brand-footer">Bulacania-ServePoint | Smart Carinderia Solutions</div>
    </div>

    <div class="auth-form-panel">
        <div class="auth-card login-card">
            <h2>Forgot Password</h2>
            <p class="auth-sub">We’ll help you get back into your account.</p>

            <?php if ($msg = session()->getFlashdata('success')): ?>
                <div class="alert alert-success mb-3"><?= esc($msg) ?></div>
            <?php endif; ?>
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

            <?php if ($resetLink = session()->getFlashdata('reset_link')): ?>
                <div class="alert alert-warning mb-3">
                    <div class="fw-semibold mb-1">Local reset link (development)</div>
                    <div class="small mb-2">Email delivery may not be configured. Use this link to reset the password:</div>
                    <a href="<?= esc($resetLink) ?>" class="small text-break"><?= esc($resetLink) ?></a>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('forgot-password') ?>" method="post" autocomplete="off">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="identity" class="form-label">Username or Email</label>
                    <input type="text" class="form-control" id="identity" name="identity" value="<?= esc(old('identity')) ?>" placeholder="Enter your username or email" required autofocus>
                </div>
                <button type="submit" class="btn-login">Generate Reset Link</button>
            </form>

            <div class="text-center mt-3">
                <a href="<?= site_url('login') ?>" class="small">Back to login</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
