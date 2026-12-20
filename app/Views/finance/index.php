<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="panel-card mb-4">
  <div class="panel-body py-3">
    <form method="get" action="<?= site_url('finance') ?>" class="row g-2 align-items-end">
      <div class="col-auto"><label class="form-label small fw-semibold mb-1">From</label><input type="date" name="from" class="form-control" value="<?= esc($from) ?>"></div>
      <div class="col-auto"><label class="form-label small fw-semibold mb-1">To</label><input type="date" name="to" class="form-control" value="<?= esc($to) ?>"></div>
      <div class="col-auto"><button class="btn btn-primary" type="submit">Filter</button></div>
    </form>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-12 col-md-6 col-xl-3"><div class="metric-card"><p class="metric-label">Cash Sales (period)</p><div class="metric-value"><?= peso($cashSales) ?></div><p class="metric-note">From completed POS sales.</p></div></div>
  <div class="col-12 col-md-6 col-xl-3"><div class="metric-card"><p class="metric-label">Cash On Hand (period net)</p><div class="metric-value"><?= peso($cashOnHand) ?></div><p class="metric-note">Sales + cash in - cash out.</p></div></div>
  <div class="col-12 col-md-6 col-xl-3"><div class="metric-card"><p class="metric-label">GCash Sales (period)</p><div class="metric-value"><?= peso($gcashSales) ?></div><p class="metric-note">Food payments via GCash.</p></div></div>
  <div class="col-12 col-md-6 col-xl-3"><div class="metric-card"><p class="metric-label">GCash Balance (period net)</p><div class="metric-value"><?= peso($gcashBalance) ?></div><p class="metric-note">Sales + cash-in - cash-out - fees.</p></div></div>
</div>

<div class="row g-4">
  <div class="col-12 col-xl-5">
    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Record Cash Movement</h3><p class="panel-sub">Cash-in / cash-out / adjustment.</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('finance/cash') ?>" method="post">
          <?= csrf_field() ?>
          <div class="row g-2">
            <div class="col-6"><label class="form-label small fw-semibold">Date</label><input type="date" name="txn_date" class="form-control" value="<?= date('Y-m-d') ?>"></div>
            <div class="col-6"><label class="form-label small fw-semibold">Type</label><select name="type" class="form-select"><option value="cash_in">Cash In</option><option value="cash_out">Cash Out</option><option value="adjustment">Adjustment</option></select></div>
            <div class="col-6"><label class="form-label small fw-semibold">Amount (₱)</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" required></div>
            <div class="col-6"><label class="form-label small fw-semibold">Category</label><input type="text" name="category" class="form-control" placeholder="e.g. Change fund"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Notes</label><input type="text" name="notes" class="form-control"></div>
          </div>
          <button class="btn btn-primary mt-3" type="submit">Save cash transaction</button>
        </form>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Record GCash Transaction</h3><p class="panel-sub">Cash-in/out service (separate from food sales).</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('finance/gcash') ?>" method="post">
          <?= csrf_field() ?>
          <div class="row g-2">
            <div class="col-6"><label class="form-label small fw-semibold">Date</label><input type="date" name="txn_date" class="form-control" value="<?= date('Y-m-d') ?>"></div>
            <div class="col-6"><label class="form-label small fw-semibold">Type</label><select name="type" class="form-select"><option value="cash_in">Cash In (service)</option><option value="cash_out">Cash Out (service)</option><option value="service_fee">Service Fee</option><option value="adjustment">Adjustment</option></select></div>
            <div class="col-6"><label class="form-label small fw-semibold">Amount (₱)</label><input type="number" step="0.01" min="0" name="amount" class="form-control"></div>
            <div class="col-6"><label class="form-label small fw-semibold">Fee (₱)</label><input type="number" step="0.01" min="0" name="fee_amount" class="form-control" value="0"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Reference / Notes</label><input type="text" name="notes" class="form-control" placeholder="Reference or notes"></div>
          </div>
          <button class="btn btn-primary mt-3" type="submit">Save GCash transaction</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-7">
    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Cash Transactions</h3><p class="panel-sub">Manual cash movements (period).</p></div></div>
      <div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Date</th><th>Type</th><th>Category</th><th class="text-end">Amount</th><th>Notes</th></tr></thead><tbody>
        <?php if(empty($cashTxns)): ?><tr><td colspan="5" class="text-muted p-3">No cash transactions.</td></tr><?php else: foreach($cashTxns as $t): ?>
          <tr><td><?= esc($t['txn_date']) ?></td><td><?= esc(ucwords(str_replace('_',' ',$t['type']))) ?></td><td><?= esc($t['category'] ?? '—') ?></td><td class="text-end fw-semibold"><?= peso($t['amount']) ?></td><td class="small text-muted"><?= esc($t['notes'] ?? '') ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody></table></div>
    </div>

    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">GCash Transactions</h3><p class="panel-sub">Service cash-in/out (separate from food sale GCash payments).</p></div></div>
      <div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Date</th><th>Type</th><th class="text-end">Amount</th><th class="text-end">Fee</th><th>Notes</th></tr></thead><tbody>
        <?php if(empty($gcashTxns)): ?><tr><td colspan="5" class="text-muted p-3">No GCash transactions.</td></tr><?php else: foreach($gcashTxns as $t): ?>
          <tr><td><?= esc($t['txn_date']) ?></td><td><?= esc(ucwords(str_replace('_',' ',$t['type']))) ?></td><td class="text-end fw-semibold"><?= peso($t['amount']) ?></td><td class="text-end"><?= peso($t['fee_amount']) ?></td><td class="small text-muted"><?= esc($t['notes'] ?? '') ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody></table></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
