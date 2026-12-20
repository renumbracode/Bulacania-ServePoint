<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-3 mb-4 flex-wrap">
  <a href="<?= site_url('purchases') ?>" class="text-decoration-none small" style="color:var(--ink-muted);">&larr; Back to Purchases</a>
  <span class="badge-soft badge-soft-success">Stocked in</span>
</div>
<div class="panel-card">
  <div class="panel-header">
    <div>
      <h3 class="panel-title">Purchase #<?= esc($purchase['id']) ?> <?= $purchase['reference_no'] ? '(' . esc($purchase['reference_no']) . ')' : '' ?></h3>
      <p class="panel-sub"><?= esc(date('F j, Y', strtotime($purchase['purchase_date']))) ?> · Supplier: <?= esc($purchase['supplier_name'] ?? '—') ?> · Recorded by <?= esc($purchase['created_by_name'] ?? '—') ?></p>
    </div>
    <div class="fw-bold fs-5">Total: <?= peso($purchase['total_cost']) ?></div>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Ingredient</th><th class="text-end">Qty</th><th class="text-end">Unit Cost</th><th class="text-end">Line Total</th><th>Batch</th><th>Expiry</th></tr></thead>
      <tbody>
        <?php foreach($items as $it): ?>
        <tr>
          <td class="fw-semibold"><?= esc($it['ingredient_name']) ?></td>
          <td class="text-end" style="font-variant-numeric:tabular-nums;"><?= rtrim(rtrim(number_format((float)$it['quantity'],3),'0'),'.') ?> <?= esc($it['unit_abbr'] ?? '') ?></td>
          <td class="text-end"><?= peso($it['unit_cost']) ?></td>
          <td class="text-end fw-semibold"><?= peso($it['line_total']) ?></td>
          <td><?= esc($it['batch_no'] ?? '—') ?></td>
          <td><?= $it['expiry_date'] ? esc(date('M j, Y', strtotime($it['expiry_date']))) : '—' ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if (!empty($purchase['notes'])): ?><div class="panel-body border-top"><span class="text-muted small">Notes:</span> <?= esc($purchase['notes']) ?></div><?php endif; ?>
</div>
<?= $this->endSection() ?>
