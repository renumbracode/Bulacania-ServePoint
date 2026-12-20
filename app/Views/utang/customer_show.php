<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-3 mb-4 flex-wrap">
  <a href="<?= site_url('customers') ?>" class="text-decoration-none small" style="color:var(--ink-muted);">&larr; Back to Customers</a>
</div>
<div class="row g-4">
  <div class="col-12 col-xl-4">
    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Customer Details</h3><p class="panel-sub">Profile and credit info.</p></div></div>
      <div class="panel-body">
        <div class="mb-2"><span class="text-muted small">Name</span><div class="fw-semibold"><?= esc($customer['name']) ?></div></div>
        <div class="mb-2"><span class="text-muted small">Phone</span><div><?= esc($customer['phone'] ?? '—') ?></div></div>
        <div class="mb-2"><span class="text-muted small">Address</span><div><?= esc($customer['address'] ?? '—') ?></div></div>
        <div class="mb-2"><span class="text-muted small">Credit Limit</span><div><?= peso($customer['credit_limit']) ?></div></div>
        <div class="mb-0"><span class="text-muted small">Outstanding Balance</span><div class="fs-4 fw-bold" style="color:<?= ((float)$customer['outstanding_balance']>0)?'var(--danger)':'var(--success)' ?>;"><?= peso($customer['outstanding_balance']) ?></div></div>
      </div>
    </div>

    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Record Payment</h3><p class="panel-sub">Collect credit payment.</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('customers/'.$customer['id'].'/payments') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label fw-semibold">Amount (₱) *</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required></div>
          <div class="mb-3"><label class="form-label fw-semibold">Notes</label><input type="text" name="notes" class="form-control" placeholder="e.g. Partial payment"></div>
          <button class="btn btn-primary" type="submit">Record payment</button>
        </form>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Edit Customer</h3></div></div>
      <div class="panel-body">
        <form action="<?= site_url('customers/'.$customer['id'].'/update') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label fw-semibold">Name</label><input name="name" class="form-control" value="<?= esc($customer['name']) ?>" required></div>
          <div class="mb-2"><label class="form-label fw-semibold">Phone</label><input name="phone" class="form-control" value="<?= esc($customer['phone'] ?? '') ?>"></div>
          <div class="mb-2"><label class="form-label fw-semibold">Address</label><input name="address" class="form-control" value="<?= esc($customer['address'] ?? '') ?>"></div>
          <div class="mb-2"><label class="form-label fw-semibold">Credit Limit (₱)</label><input name="credit_limit" type="number" step="0.01" min="0" class="form-control" value="<?= esc($customer['credit_limit']) ?>"></div>
          <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="cactive" <?= (int)$customer['is_active']===1?'checked':'' ?>><label class="form-check-label" for="cactive">Active</label></div>
          <button class="btn btn-outline-primary" type="submit">Update</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-8">
    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Credit Ledger</h3><p class="panel-sub">Charges and payments (source of truth).</p></div></div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead><tr><th>Date</th><th>Type</th><th>Reference</th><th class="text-end">Amount</th><th class="text-end">Balance After</th><th>By</th><th>Notes</th></tr></thead>
          <tbody>
          <?php if (empty($ledger)): ?>
            <tr><td colspan="7"><div class="empty-state"><div class="empty-icon"><i data-lucide="notebook-pen" style="width:24px;height:24px;"></i></div><h6>No ledger entries</h6><p class="mb-0 small">Credit charges and payments will appear here.</p></div></td></tr>
          <?php else: foreach($ledger as $e): $isCharge = $e['entry_type'] === 'charge'; ?>
            <tr>
              <td style="white-space:nowrap;font-size:13px;color:var(--ink-muted);"><?= esc(date('M j, Y g:i A', strtotime($e['created_at']))) ?></td>
              <td><span class="badge-soft <?= $isCharge ? 'badge-soft-danger' : 'badge-soft-success' ?>"><?= esc(ucfirst($e['entry_type'])) ?></span></td>
              <td class="small"><?= $e['sale_number'] ? esc($e['sale_number']) : '—' ?></td>
              <td class="text-end fw-semibold" style="color:<?= $isCharge ? 'var(--danger)' : 'var(--success)' ?>;"><?= $isCharge ? '+' : '-' ?><?= peso($e['amount']) ?></td>
              <td class="text-end fw-semibold"><?= peso($e['balance_after']) ?></td>
              <td class="small"><?= esc($e['created_by_name'] ?? '—') ?></td>
              <td class="small text-muted"><?= esc($e['notes'] ?? '') ?></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
