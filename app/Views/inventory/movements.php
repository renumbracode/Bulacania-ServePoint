<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="panel-card">
  <div class="panel-header">
    <div>
      <h3 class="panel-title">Stock Movement History</h3>
      <p class="panel-sub">Latest 200 movements<?= !empty($filterType) ? ' (filtered)' : '' ?>.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <a href="<?= site_url('ingredients') ?>" class="btn btn-sm btn-outline-secondary">Back to Ingredients</a>
    </div>
  </div>
  <div class="panel-body py-3 border-bottom">
    <form method="get" action="<?= site_url('stock-movements') ?>" class="d-flex gap-2 flex-wrap align-items-end">
      <div>
        <label class="form-label small fw-semibold mb-1">Type</label>
        <select name="type" class="form-select form-select-sm">
          <option value="">All movements</option>
          <option value="waste" <?= ($filterType ?? '') === 'waste' ? 'selected' : '' ?>>Waste / Spoilage / Expired / Damaged</option>
          <option value="sale" <?= ($filterType ?? '') === 'sale' ? 'selected' : '' ?>>Sale deductions</option>
          <option value="purchase" <?= ($filterType ?? '') === 'purchase' ? 'selected' : '' ?>>Purchases (stock in)</option>
          <option value="adjustment" <?= ($filterType ?? '') === 'adjustment' ? 'selected' : '' ?>>Manual adjustments</option>
          <option value="void" <?= ($filterType ?? '') === 'void' ? 'selected' : '' ?>>Void returns</option>
        </select>
      </div>
      <button class="btn btn-sm btn-outline-primary" type="submit">Filter</button>
      <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('stock-movements') ?>">Reset</a>
      <?php if (!empty($wasteSummary)): ?>
        <div class="ms-auto small text-muted">
          Waste/Spoilage records: <span class="fw-semibold text-danger"><?= (int)($wasteSummary['cnt'] ?? 0) ?></span>
          · Est. cost: <span class="fw-semibold text-danger"><?= peso($wasteSummary['cost'] ?? 0) ?></span>
        </div>
      <?php endif; ?>
    </form>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Date</th><th>Ingredient</th><th>Type</th><th class="text-end">Qty</th><th>Reference</th><th>By</th><th>Notes</th></tr></thead>
      <tbody>
      <?php if (empty($movements)): ?>
        <tr><td colspan="7"><div class="empty-state"><div class="empty-icon"><i data-lucide="arrow-left-right" style="width:24px;height:24px;"></i></div><h6>No movements yet</h6><p class="mb-0 small">Stock-ins, deductions, and adjustments will appear here.</p></div></td></tr>
      <?php else: foreach($movements as $m): 
        $type = (string) ($m['type'] ?? '');
        $isIn = str_ends_with($type, '_in') || $type === 'void_return';
        $isWaste = str_starts_with($type, 'waste_') || str_starts_with($type, 'spoilage_') || str_starts_with($type, 'expired_') || str_starts_with($type, 'damaged_');
        $label = ucwords(str_replace('_',' ', $type));
        $badgeClass = $isIn ? 'badge-soft-success' : ($isWaste ? 'badge-soft-danger' : 'badge-soft-warning');
      ?>
        <tr>
          <td style="white-space:nowrap;font-size:13px;color:var(--ink-muted);"><?= esc(date('M j, Y g:i A', strtotime($m['created_at']))) ?></td>
          <td class="fw-semibold"><?= esc($m['ingredient_name'] ?? '—') ?></td>
          <td><span class="badge-soft <?= $badgeClass ?>"><?= esc($label) ?></span></td>
          <td class="text-end fw-semibold" style="font-variant-numeric:tabular-nums; color:<?= $isIn ? 'var(--success)' : 'var(--danger)' ?>;">
            <?= $isIn ? '+' : '-' ?><?= rtrim(rtrim(number_format((float)$m['quantity'],3),'0'),'.') ?> <?= esc($m['unit_abbr'] ?? '') ?>
          </td>
          <td class="small text-muted"><?= esc($m['reference_type'] ? ucfirst($m['reference_type']).' #'.$m['reference_id'] : '—') ?></td>
          <td class="small"><?= esc($m['user_name'] ?? '—') ?></td>
          <td class="small text-muted"><?= esc($m['notes'] ?? '') ?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
