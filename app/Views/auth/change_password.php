<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-6 col-xl-5">
    <div class="panel-card">
      <div class="panel-header">
        <div>
          <h3 class="panel-title">Change Password</h3>
          <p class="panel-sub">Use your current password, then choose a new one.</p>
        </div>
      </div>
      <div class="panel-body">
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

        <form action="<?= site_url('change-password') ?>" method="post" autocomplete="off">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label fw-semibold">Current Password</label>
            <input type="password" name="current_password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">New Password</label>
            <input type="password" name="password" class="form-control" minlength="8" required>
            <div class="small text-muted mt-1">Minimum 8 characters.</div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Confirm New Password</label>
            <input type="password" name="password_confirm" class="form-control" minlength="8" required>
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update Password</button>
            <a href="<?= site_url('settings') ?>" class="btn btn-outline-secondary">Back</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
