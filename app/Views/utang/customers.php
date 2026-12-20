<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-12 col-xl-4">
    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Add Customer</h3><p class="panel-sub">For credit tracking.</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('customers') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label fw-semibold">Name *</label><input name="name" class="form-control" required></div>
          <div class="mb-2"><label class="form-label fw-semibold">Phone</label><input name="phone" class="form-control"></div>
          <div class="mb-2"><label class="form-label fw-semibold">Address</label><input name="address" class="form-control"></div>
          <div class="mb-3"><label class="form-label fw-semibold">Credit Limit (₱)</label><input name="credit_limit" type="number" step="0.01" min="0" class="form-control" value="0"></div>
          <button class="btn btn-primary" type="submit">Save customer</button>
        </form>
      </div>
    </div>
    <div class="panel-card credit-summary-card">
      <div class="panel-body">
        <div class="credit-summary-top">
          <div>
            <p class="panel-eyebrow panel-eyebrow-danger">Customer Credit</p>
            <h3 class="panel-title">Total Outstanding Credit</h3>
          </div>
          <div class="credit-summary-icon"><i data-lucide="wallet" style="width:20px;height:20px;"></i></div>
        </div>
        <div class="credit-summary-value"><?= peso($totalOutstanding) ?></div>
        <p class="credit-summary-note">Across all customers.</p>
      </div>
    </div>
  </div>
  <div class="col-12 col-xl-8">
    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Customers</h3><p class="panel-sub"><?= count($customers) ?> customer(s)</p></div></div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead><tr><th>Name</th><th>Contact</th><th class="text-end">Credit Limit</th><th class="text-end">Balance</th><th></th></tr></thead>
          <tbody>
          <?php if (empty($customers)): ?>
            <tr><td colspan="5"><div class="empty-state"><div class="empty-icon"><i data-lucide="notebook-pen" style="width:24px;height:24px;"></i></div><h6>No customers yet</h6><p class="mb-0 small">Add customers to record credit and payments.</p></div></td></tr>
          <?php else: foreach($customers as $c): ?>
            <tr>
              <td><div class="fw-semibold"><?= esc($c['name']) ?></div><div class="small text-muted"><?= esc($c['address'] ?? '') ?></div></td>
              <td class="small"><?= esc($c['phone'] ?? '—') ?></td>
              <td class="text-end"><?= peso($c['credit_limit']) ?></td>
              <td class="text-end fw-semibold" style="color:<?= ((float)$c['outstanding_balance']>0)?'var(--danger)':'var(--success)' ?>; font-variant-numeric:tabular-nums;"><?= peso($c['outstanding_balance']) ?></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= site_url('customers/'.$c['id']) ?>">View</a></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
