<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="panel-card mb-4">
  <div class="panel-body py-3">
    <form method="get" action="<?= site_url('expenses') ?>" class="row g-2 align-items-end">
      <div class="col-auto"><label class="form-label small fw-semibold mb-1">From</label><input type="date" name="from" class="form-control" value="<?= esc($from) ?>"></div>
      <div class="col-auto"><label class="form-label small fw-semibold mb-1">To</label><input type="date" name="to" class="form-control" value="<?= esc($to) ?>"></div>
      <div class="col-auto"><button class="btn btn-primary" type="submit">Filter</button></div>
      <div class="col-auto ms-auto"><div class="small text-muted">Period total</div><div class="fw-bold fs-5" style="color:var(--danger);"><?= peso($total) ?></div></div>
    </form>
  </div>
</div>

<div class="row g-4">
  <div class="col-12 col-xl-4">
    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Record Expense</h3><p class="panel-sub">Daily operating expense or bill.</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('expenses') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label small fw-semibold">Date</label><input type="date" name="expense_date" class="form-control" value="<?= date('Y-m-d') ?>"></div>
          <div class="mb-2"><label class="form-label small fw-semibold">Category</label>
            <select name="category" class="form-select">
              <?php foreach($categories as $c): ?><option value="<?= esc($c) ?>"><?= esc($c) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="mb-2"><label class="form-label small fw-semibold">Description</label><input type="text" name="description" class="form-control" placeholder="e.g. Meralco bill"></div>
          <div class="row g-2 mb-2">
            <div class="col-6"><label class="form-label small fw-semibold">Amount (₱)</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required></div>
            <div class="col-6"><label class="form-label small fw-semibold">Paid via</label><select name="payment_method" class="form-select"><option value="cash">Cash</option><option value="gcash">GCash</option><option value="other">Other</option></select></div>
          </div>
          <div class="mb-2"><label class="form-label small fw-semibold">Reference no.</label><input type="text" name="reference_no" class="form-control"></div>
          <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_recurring" value="1" id="rec"><label class="form-check-label" for="rec">Recurring bill</label></div>
          <button class="btn btn-primary" type="submit">Save expense</button>
        </form>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">By Category</h3></div></div>
      <div class="panel-body">
        <?php if(empty($byCategory)): ?><div class="text-muted small">No data.</div><?php else: foreach($byCategory as $cat=>$amt): ?>
          <div class="d-flex justify-content-between py-1 border-bottom"><span class="small"><?= esc($cat) ?></span><span class="small fw-semibold"><?= peso($amt) ?></span></div>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-8">
    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Expense History</h3><p class="panel-sub">Period: <?= esc($from) ?> to <?= esc($to) ?></p></div></div>
      <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>Date</th><th>Category</th><th>Description</th><th>Method</th><th class="text-end">Amount</th></tr></thead><tbody>
        <?php if(empty($expenses)): ?><tr><td colspan="5"><div class="empty-state"><div class="empty-icon"><i data-lucide="receipt" style="width:24px;height:24px;"></i></div><h6>No expenses recorded</h6><p class="mb-0 small">Record expenses to track spending.</p></div></td></tr>
        <?php else: foreach($expenses as $e): ?>
          <tr>
            <td style="white-space:nowrap;"><?= esc($e['expense_date']) ?></td>
            <td><span class="badge-soft badge-soft-secondary"><?= esc($e['category']) ?></span> <?php if((int)$e['is_recurring']===1): ?><span class="badge-soft badge-soft-warning">Recurring</span><?php endif; ?></td>
            <td class="small"><?= esc($e['description'] ?? '—') ?></td>
            <td class="small"><?= esc(ucfirst($e['payment_method'])) ?></td>
            <td class="text-end fw-semibold" style="color:var(--danger);"><?= peso($e['amount']) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody></table></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
