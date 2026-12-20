<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-12 col-xl-4">
    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Add Supplier</h3><p class="panel-sub">Supplier records for purchases.</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('suppliers') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label fw-semibold">Name *</label><input name="name" class="form-control" required></div>
          <div class="mb-2"><label class="form-label fw-semibold">Contact person</label><input name="contact_person" class="form-control"></div>
          <div class="mb-2"><label class="form-label fw-semibold">Phone</label><input name="phone" class="form-control"></div>
          <div class="mb-3"><label class="form-label fw-semibold">Address</label><input name="address" class="form-control"></div>
          <button class="btn btn-primary" type="submit">Save supplier</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-12 col-xl-8">
    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Suppliers</h3><p class="panel-sub"><?= count($suppliers) ?> total</p></div></div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead><tr><th>Name</th><th>Contact</th><th>Phone</th><th>Status</th><th>Action</th></tr></thead>
          <tbody>
          <?php if (empty($suppliers)): ?>
            <tr><td colspan="5"><div class="empty-state"><div class="empty-icon"><i data-lucide="store" style="width:24px;height:24px;"></i></div><h6>No suppliers yet</h6><p class="mb-0 small">Add suppliers to record purchases.</p></div></td></tr>
          <?php else: foreach($suppliers as $s): ?>
            <tr>
              <td><div class="fw-semibold"><?= esc($s['name']) ?></div><div class="small text-muted"><?= esc($s['address'] ?? '') ?></div></td>
              <td><?= esc($s['contact_person'] ?? '—') ?></td>
              <td><?= esc($s['phone'] ?? '—') ?></td>
              <td><?= (int)$s['is_active']===1 ? '<span class="badge-soft badge-soft-success">Active</span>' : '<span class="badge-soft badge-soft-secondary">Inactive</span>' ?></td>
              <td>
                <details><summary class="btn btn-sm btn-outline-secondary">Edit</summary>
                  <div class="mt-2 p-3 border rounded-3 bg-light">
                    <form action="<?= site_url('suppliers/'.$s['id'].'/update') ?>" method="post">
                      <?= csrf_field() ?>
                      <div class="mb-2"><input name="name" class="form-control form-control-sm" value="<?= esc($s['name']) ?>" required></div>
                      <div class="mb-2"><input name="contact_person" class="form-control form-control-sm" value="<?= esc($s['contact_person'] ?? '') ?>" placeholder="Contact person"></div>
                      <div class="mb-2"><input name="phone" class="form-control form-control-sm" value="<?= esc($s['phone'] ?? '') ?>" placeholder="Phone"></div>
                      <div class="mb-2"><input name="address" class="form-control form-control-sm" value="<?= esc($s['address'] ?? '') ?>" placeholder="Address"></div>
                      <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="sup<?= $s['id'] ?>" <?= (int)$s['is_active']===1?'checked':'' ?>><label class="form-check-label small" for="sup<?= $s['id'] ?>">Active</label></div>
                      <button class="btn btn-sm btn-primary" type="submit">Update</button>
                    </form>
                  </div>
                </details>
              </td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
