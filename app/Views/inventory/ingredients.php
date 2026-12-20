<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-12 col-xl-4">
    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Add Ingredient</h3><p class="panel-sub">Track raw ingredients and stock.</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('ingredients') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label fw-semibold">Name *</label><input name="name" class="form-control" required placeholder="e.g. Chicken, Soy Sauce"></div>
          <div class="row g-2 mb-2">
            <div class="col-6"><label class="form-label fw-semibold">Unit</label>
              <select name="unit_id" class="form-select"><option value="">None</option><?php foreach($units as $u): ?><option value="<?= $u['id'] ?>"><?= esc($u['name']) ?> (<?= esc($u['abbreviation']) ?>)</option><?php endforeach; ?></select>
            </div>
            <div class="col-6"><label class="form-label fw-semibold">Cost/Unit (₱)</label><input name="cost_per_unit" type="number" step="0.01" min="0" class="form-control" value="0"></div>
          </div>
          <div class="row g-2 mb-2">
            <div class="col-6"><label class="form-label fw-semibold">Opening Stock</label><input name="current_stock" type="number" step="0.001" min="0" class="form-control" value="0"></div>
            <div class="col-6"><label class="form-label fw-semibold">Reorder Level</label><input name="reorder_level" type="number" step="0.001" min="0" class="form-control" value="0"></div>
          </div>
          <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="ingActive" checked><label class="form-check-label" for="ingActive">Active</label></div>
          <button class="btn btn-primary" type="submit">Save ingredient</button>
        </form>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Add Unit</h3><p class="panel-sub">e.g. Kilogram (kg)</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('units') ?>" method="post">
          <?= csrf_field() ?>
          <div class="row g-2">
            <div class="col-7"><input name="name" class="form-control" placeholder="Name (e.g. Kilogram)" required></div>
            <div class="col-5"><input name="abbreviation" class="form-control" placeholder="Abbr (kg)" required></div>
          </div>
          <button class="btn btn-outline-primary btn-sm mt-2" type="submit">Add unit</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-8">
    <div class="panel-card">
      <div class="panel-header">
        <div><h3 class="panel-title">Ingredients</h3><p class="panel-sub"><?= count($ingredients) ?> item(s) · <span class="text-danger fw-semibold"><?= $lowCount ?> low stock</span></p></div>
        <a href="<?= site_url('stock-movements') ?>" class="btn btn-sm btn-outline-secondary">Stock movements</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead><tr><th>Ingredient</th><th class="text-end">Stock</th><th class="text-end">Reorder</th><th class="text-end">Cost/Unit</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody>
          <?php if (empty($ingredients)): ?>
            <tr><td colspan="6"><div class="empty-state"><div class="empty-icon"><i data-lucide="package" style="width:24px;height:24px;"></i></div><h6>No ingredients yet</h6><p class="mb-0 small">Add ingredients to track stock and recipe deductions.</p></div></td></tr>
          <?php else: foreach($ingredients as $ing): $low = (float)$ing['current_stock'] <= (float)$ing['reorder_level']; ?>
            <tr>
              <td><div class="fw-semibold"><?= esc($ing['name']) ?></div><div class="small text-muted"><?= esc($ing['unit_name'] ?? 'No unit') ?></div></td>
              <td class="text-end fw-semibold" style="font-variant-numeric:tabular-nums; <?= $low ? 'color:var(--danger);' : '' ?>">
                <?= rtrim(rtrim(number_format((float)$ing['current_stock'],3), '0'),'.') ?> <?= esc($ing['unit_abbr'] ?? '') ?>
                <?php if ($low): ?><div class="small text-danger">Low</div><?php endif; ?>
              </td>
              <td class="text-end" style="font-variant-numeric:tabular-nums;"><?= rtrim(rtrim(number_format((float)$ing['reorder_level'],3),'0'),'.') ?></td>
              <td class="text-end" style="font-variant-numeric:tabular-nums;"><?= peso($ing['cost_per_unit']) ?></td>
              <td><?= ((int)$ing['is_active']===1) ? '<span class="badge-soft badge-soft-success">Active</span>' : '<span class="badge-soft badge-soft-secondary">Inactive</span>' ?></td>
              <td style="min-width:160px;">
                <details>
                  <summary class="btn btn-sm btn-outline-secondary">Edit / Adjust</summary>
                  <div class="mt-2 p-3 border rounded-3 bg-light">
                    <form action="<?= site_url('ingredients/'.$ing['id'].'/update') ?>" method="post" class="mb-3">
                      <?= csrf_field() ?>
                      <div class="mb-2"><label class="small fw-semibold">Name</label><input name="name" class="form-control form-control-sm" value="<?= esc($ing['name']) ?>" required></div>
                      <div class="row g-2 mb-2">
                        <div class="col-6"><label class="small fw-semibold">Unit</label><select name="unit_id" class="form-select form-select-sm"><option value="">None</option><?php foreach($units as $u): ?><option value="<?= $u['id'] ?>" <?= (int)($ing['unit_id']??0)===(int)$u['id']?'selected':'' ?>><?= esc($u['abbreviation']) ?></option><?php endforeach; ?></select></div>
                        <div class="col-6"><label class="small fw-semibold">Cost/Unit</label><input name="cost_per_unit" type="number" step="0.01" class="form-control form-control-sm" value="<?= esc($ing['cost_per_unit']) ?>"></div>
                      </div>
                      <div class="row g-2 mb-2">
                        <div class="col-6"><label class="small fw-semibold">Reorder level</label><input name="reorder_level" type="number" step="0.001" class="form-control form-control-sm" value="<?= esc($ing['reorder_level']) ?>"></div>
                        <div class="col-6 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="ia<?= $ing['id'] ?>" <?= (int)$ing['is_active']===1?'checked':'' ?>><label class="form-check-label small" for="ia<?= $ing['id'] ?>">Active</label></div></div>
                      </div>
                      <button class="btn btn-sm btn-primary" type="submit">Save</button>
                    </form>
                    <hr class="my-2">
                    <form action="<?= site_url('ingredients/'.$ing['id'].'/adjust') ?>" method="post">
                      <?= csrf_field() ?>
                      <div class="small fw-semibold mb-2">Stock adjustment / Waste</div>
                      <div class="row g-2 mb-2">
                        <div class="col-6">
                          <label class="small text-muted">Direction</label>
                          <select name="direction" class="form-select form-select-sm">
                            <option value="in">Stock In (+)</option>
                            <option value="out">Stock Out (-)</option>
                          </select>
                        </div>
                        <div class="col-6">
                          <label class="small text-muted">Qty</label>
                          <input name="quantity" type="number" step="0.001" min="0.001" class="form-control form-control-sm" placeholder="Qty" required>
                        </div>
                      </div>
                      <div class="mb-2">
                        <label class="small text-muted">Reason (for stock out)</label>
                        <select name="reason" class="form-select form-select-sm">
                          <option value="adjustment">Manual adjustment</option>
                          <option value="waste">Waste</option>
                          <option value="spoilage">Spoilage</option>
                          <option value="expired">Expired</option>
                          <option value="damaged">Damaged</option>
                          <option value="other">Other</option>
                        </select>
                      </div>
                      <input name="notes" class="form-control form-control-sm mb-2" placeholder="Notes (optional)">
                      <button class="btn btn-sm btn-outline-primary" type="submit">Apply</button>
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
