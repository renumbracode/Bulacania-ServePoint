<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-12 col-xl-4">
    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Add Employee</h3><p class="panel-sub">Employee record (can link to a system user).</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('employees') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label small fw-semibold">Full name *</label><input name="full_name" class="form-control" required></div>
          <div class="mb-2"><label class="form-label small fw-semibold">Role / Position</label><input name="role_title" class="form-control" placeholder="e.g. Cook, Cashier"></div>
          <div class="mb-2"><label class="form-label small fw-semibold">Link to user account (optional)</label>
            <select name="user_id" class="form-select"><option value="">None</option><?php foreach($users as $u): ?><option value="<?= $u['id'] ?>"><?= esc($u['name']) ?> (<?= esc($u['username']) ?>)</option><?php endforeach; ?></select>
          </div>
          <div class="row g-2 mb-2">
            <div class="col-6"><label class="form-label small fw-semibold">Daily rate (₱)</label><input type="number" step="0.01" min="0" name="daily_rate" class="form-control" value="0"></div>
            <div class="col-6"><label class="form-label small fw-semibold">Hire date</label><input type="date" name="hire_date" class="form-control"></div>
          </div>
          <div class="mb-2"><label class="form-label small fw-semibold">Phone</label><input name="phone" class="form-control"></div>
          <div class="mb-3"><label class="form-label small fw-semibold">Address</label><input name="address" class="form-control"></div>
          <button class="btn btn-primary" type="submit">Save employee</button>
        </form>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Recent Salary Payouts</h3></div></div>
      <div class="list-group list-group-flush">
        <?php if(empty($recentSalaries)): ?><div class="p-3 text-muted small">No payouts recorded.</div><?php else: foreach($recentSalaries as $s): ?>
          <div class="list-group-item d-flex justify-content-between">
            <div><div class="fw-semibold small"><?= esc($s['full_name']) ?></div><div class="small text-muted"><?= esc($s['pay_date']) ?> · <?= esc(ucfirst($s['method'])) ?></div></div>
            <div class="fw-semibold"><?= peso($s['amount']) ?></div>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-8">
    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Employees</h3><p class="panel-sub"><?= count($employees) ?> record(s)</p></div></div>
      <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Name</th><th>Role</th><th>Daily Rate</th><th>Status</th><th style="min-width:220px;">Salary / Actions</th></tr></thead><tbody>
        <?php if(empty($employees)): ?><tr><td colspan="5"><div class="empty-state"><div class="empty-icon"><i data-lucide="users" style="width:24px;height:24px;"></i></div><h6>No employees yet</h6><p class="mb-0 small">Add employee records and track payouts.</p></div></td></tr>
        <?php else: foreach($employees as $e): ?>
          <tr>
            <td><div class="fw-semibold"><?= esc($e['full_name']) ?></div><div class="small text-muted"><?= esc($e['phone'] ?? '') ?> <?= $e['username'] ? '· @'.esc($e['username']) : '' ?></div></td>
            <td><?= esc($e['role_title'] ?? '—') ?></td>
            <td><?= peso($e['daily_rate']) ?></td>
            <td><?= (int)$e['is_active']===1 ? '<span class="badge-soft badge-soft-success">Active</span>' : '<span class="badge-soft badge-soft-secondary">Inactive</span>' ?></td>
            <td>
              <details>
                <summary class="btn btn-sm btn-outline-secondary">Payout / Edit</summary>
                <div class="mt-2 p-3 border rounded-3 bg-light">
                  <form action="<?= site_url('employees/'.$e['id'].'/salary') ?>" method="post" class="mb-3">
                    <?= csrf_field() ?>
                    <div class="small fw-semibold mb-2">Record salary payout</div>
                    <div class="row g-2 mb-2">
                      <div class="col-6"><input type="date" name="pay_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div>
                      <div class="col-6"><input type="number" step="0.01" min="0.01" name="amount" class="form-control form-control-sm" placeholder="Amount" required></div>
                    </div>
                    <div class="row g-2 mb-2">
                      <div class="col-6"><input type="date" name="period_start" class="form-control form-control-sm" placeholder="Period start"></div>
                      <div class="col-6"><input type="date" name="period_end" class="form-control form-control-sm" placeholder="Period end"></div>
                    </div>
                    <div class="row g-2 mb-2">
                      <div class="col-6"><select name="method" class="form-select form-select-sm"><option value="cash">Cash</option><option value="gcash">GCash</option><option value="other">Other</option></select></div>
                      <div class="col-6"><input name="notes" class="form-control form-control-sm" placeholder="Notes"></div>
                    </div>
                    <button class="btn btn-sm btn-primary" type="submit">Record payout</button>
                  </form>
                  <hr class="my-2">
                  <form action="<?= site_url('employees/'.$e['id'].'/update') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="small fw-semibold mb-2">Edit employee</div>
                    <div class="mb-2"><input name="full_name" class="form-control form-control-sm" value="<?= esc($e['full_name']) ?>" required></div>
                    <div class="mb-2"><input name="role_title" class="form-control form-control-sm" value="<?= esc($e['role_title'] ?? '') ?>" placeholder="Role"></div>
                    <div class="row g-2 mb-2"><div class="col-6"><input type="number" step="0.01" name="daily_rate" class="form-control form-control-sm" value="<?= esc($e['daily_rate']) ?>"></div><div class="col-6"><input type="date" name="hire_date" class="form-control form-control-sm" value="<?= esc($e['hire_date'] ?? '') ?>"></div></div>
                    <div class="mb-2"><input name="phone" class="form-control form-control-sm" value="<?= esc($e['phone'] ?? '') ?>" placeholder="Phone"></div>
                    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="ea<?= $e['id'] ?>" <?= (int)$e['is_active']===1?'checked':'' ?>><label class="form-check-label small" for="ea<?= $e['id'] ?>">Active</label></div>
                    <button class="btn btn-sm btn-outline-primary" type="submit">Update</button>
                  </form>
                </div>
              </details>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody></table></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
