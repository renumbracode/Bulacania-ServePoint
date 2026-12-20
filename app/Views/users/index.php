<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-12 col-xl-4">
    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Add User</h3><p class="panel-sub">Create a new system account.</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('users') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label fw-semibold">Name *</label><input name="name" class="form-control" required value="<?= esc(old('name')) ?>"></div>
          <div class="mb-2"><label class="form-label fw-semibold">Username *</label><input name="username" class="form-control" required value="<?= esc(old('username')) ?>"></div>
          <div class="mb-2"><label class="form-label fw-semibold">Email</label><input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>"></div>
          <div class="mb-2"><label class="form-label fw-semibold">Role *</label>
            <select name="role_id" class="form-select" required>
              <option value="">Select role</option>
              <?php foreach ($roles as $role): ?>
                <option value="<?= esc($role['id']) ?>" <?= old('role_id') == $role['id'] ? 'selected' : '' ?>><?= esc($role['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-2"><label class="form-label fw-semibold">Temporary Password *</label><input type="password" name="password" class="form-control" minlength="8" required></div>
          <div class="mb-3"><label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option></select>
          </div>
          <button class="btn btn-primary" type="submit">Create user</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-8">
    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Users</h3><p class="panel-sub"><?= count($users) ?> account(s)</p></div></div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead><tr><th>Name</th><th>Username</th><th>Role</th><th>Status</th><th>Last login</th><th class="text-end">Actions</th></tr></thead>
          <tbody>
            <?php foreach ($users as $u): $isSelf = (int)$u['id'] === (int)session('user_id'); ?>
              <tr>
                <td>
                  <div class="fw-semibold"><?= esc($u['name']) ?></div>
                  <div class="small text-muted"><?= esc($u['email'] ?? '') ?></div>
                </td>
                <td><?= esc($u['username']) ?></td>
                <td><span class="badge-soft badge-soft-secondary"><?= esc($u['role_name'] ?? '—') ?></span></td>
                <td>
                  <?php if (($u['status'] ?? '') === 'active'): ?>
                    <span class="badge-soft badge-soft-success">Active</span>
                  <?php else: ?>
                    <span class="badge-soft badge-soft-danger">Inactive</span>
                  <?php endif; ?>
                </td>
                <td class="small text-muted" style="white-space:nowrap;"><?= !empty($u['last_login_at']) ? esc(date('M j, Y g:i A', strtotime($u['last_login_at']))) : '—' ?></td>
                <td class="text-end" style="white-space:nowrap;">
                  <form action="<?= site_url('users/'.$u['id'].'/reset-password') ?>" method="post" class="d-inline" onsubmit="return confirm('Reset password for this user? A temporary password will be generated.');">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-secondary" type="submit">Reset PW</button>
                  </form>
                  <?php if (! $isSelf): ?>
                    <form action="<?= site_url('users/'.$u['id'].'/toggle') ?>" method="post" class="d-inline" onsubmit="return confirm('Change this user\'s status?');">
                      <?= csrf_field() ?>
                      <button class="btn btn-sm btn-outline-<?= ($u['status'] ?? '') === 'active' ? 'danger' : 'success' ?>" type="submit">
                        <?= ($u['status'] ?? '') === 'active' ? 'Deactivate' : 'Activate' ?>
                      </button>
                    </form>
                  <?php else: ?>
                    <span class="small text-muted ms-1">Current</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
