<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="panel-card">
  <div class="panel-header">
    <div><h3 class="panel-title">Purchase Records</h3><p class="panel-sub">Stock-in purchases from suppliers.</p></div>
    <a href="<?= site_url('purchases/create') ?>" class="btn btn-primary"><span class="d-inline-flex align-items-center gap-2"><i data-lucide="plus" style="width:16px;height:16px;"></i> Record purchase</span></a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Date</th><th>Ref #</th><th>Supplier</th><th>Recorded by</th><th class="text-end">Total Cost</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($purchases)): ?>
        <tr><td colspan="6"><div class="empty-state"><div class="empty-icon"><i data-lucide="truck" style="width:24px;height:24px;"></i></div><h6>No purchases yet</h6><p class="mb-0 small">Record ingredient purchases to add stock.</p></div></td></tr>
      <?php else: foreach($purchases as $p): ?>
        <tr>
          <td style="white-space:nowrap;"><?= esc(date('M j, Y', strtotime($p['purchase_date']))) ?></td>
          <td class="fw-semibold"><?= esc($p['reference_no'] ?: 'PUR-'.$p['id']) ?></td>
          <td><?= esc($p['supplier_name'] ?? '—') ?></td>
          <td><?= esc($p['created_by_name'] ?? '—') ?></td>
          <td class="text-end fw-semibold" style="font-variant-numeric:tabular-nums;"><?= peso($p['total_cost']) ?></td>
          <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('purchases/'.$p['id']) ?>">View</a></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
