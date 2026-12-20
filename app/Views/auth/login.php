<?= $this->extend('layout/auth') ?>

<?= $this->section('content') ?>
<div class="auth-shell">
        <!-- Left Section -->
        <div class="animate-in auth-brand-panel" data-animate="fade-up">
            <div class="brand-logo-wrap">
                <img src="<?= esc(brand_logo_url()) ?>" alt="Bulacania ServePoint" class="logo">
            </div>
            <span class="brand-kicker">Bulacania ServePoint</span>
            <h1>Your Carinderia,<br>Made Smarter.</h1>
            <p>Simplify your daily operations, manage your sales, and keep your carinderia running smoothly with one smart business solution.</p>
            <div class="auth-brand-footer">Bulacania-ServePoint | Smart Carinderia Solutions</div>
        </div>
        <!-- Right Section -->
        <div class="auth-form-panel">
            <div class="auth-card login-card">
                <h2>Welcome Back!</h2>
                <p class="auth-sub">Sign in to manage your carinderia business.</p>
                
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

                <form action="<?= site_url('login') ?>" method="post" autocomplete="off" id="loginForm">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username or Email</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username or email" required autofocus>
                    </div>
                    <div class="mb-3 password-row">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                        <span class="toggle-password" onclick="togglePasswordVisibility(this)">
                            <i data-lucide="eye-off" style="width:16px;height:16px;"></i>
                        </span>
                    </div>
                    <div class="mb-3 remember-row">
                        <div>
                            <input type="checkbox" id="remember" name="remember" value="1">
                            <label for="remember">Remember Me</label>
                        </div>
                        <a href="<?= site_url('forgot-password') ?>" class="forgot-password">Forgot Password?</a>
                    </div>
                    <button type="submit" class="btn-login">
                        Sign In
                    </button>
                </form>
                <div class="login-footer">
                    <p>Bulacania-ServePoint | Smart Carinderia Solutions</p>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>