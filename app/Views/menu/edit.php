<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-3 mb-4 flex-wrap">
  <a href="<?= site_url('menu') ?>" class="text-decoration-none small" style="color:var(--ink-muted);">&larr; Back to Menu Management</a>
  <div class="d-flex gap-2 flex-wrap">
    <form action="<?= site_url('social/generate/'.$menu['id']) ?>" method="post" class="m-0"><?= csrf_field() ?><button class="btn btn-sm btn-primary" type="submit">Generate FB Poster/Caption</button></form>
  </div>
</div>

<div class="row g-4">
  <div class="col-12 col-xl-4">
    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Menu Details</h3><p class="panel-sub">Date, status, and notes.</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('menu/'.$menu['id'].'/update') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label fw-semibold">Menu date</label><input type="date" name="menu_date" class="form-control" value="<?= esc($menu['menu_date']) ?>" required></div>
          <div class="mb-2"><label class="form-label fw-semibold">Title</label><input type="text" name="title" class="form-control" value="<?= esc($menu['title'] ?? '') ?>"></div>
          <div class="mb-2"><label class="form-label fw-semibold">Status</label>
            <select name="status" class="form-select">
              <option value="draft" <?= $menu['status']==='draft'?'selected':'' ?>>Draft</option>
              <option value="published" <?= $menu['status']==='published'?'selected':'' ?>>Published</option>
            </select>
          </div>
          <div class="mb-3"><label class="form-label fw-semibold">Notes</label><input type="text" name="notes" class="form-control" value="<?= esc($menu['notes'] ?? '') ?>"></div>
          <button class="btn btn-outline-primary" type="submit">Save details</button>
        </form>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Duplicate Menu</h3><p class="panel-sub">Copy this menu to another date.</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('menu/'.$menu['id'].'/duplicate') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label fw-semibold">Target date</label><input type="date" name="target_date" class="form-control" value="<?= esc(date('Y-m-d', strtotime($menu['menu_date'].' +1 day'))) ?>" required></div>
          <button class="btn btn-outline-secondary" type="submit">Duplicate</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-8">
    <div class="panel-card mb-4">
      <div class="panel-header">
        <div><h3 class="panel-title">Menu Items / Food Prep</h3><p class="panel-sub">Set prepared quantity per dish. Sold/remaining are computed from completed POS sales on this date.</p></div>
      </div>
      <div class="panel-body">
        <form action="<?= site_url('menu/'.$menu['id'].'/items') ?>" method="post" id="menuItemsForm">
          <?= csrf_field() ?>
          <div class="table-responsive mb-3">
            <table class="table align-middle">
              <thead><tr><th style="min-width:220px;">Dish (product)</th><th style="width:130px;">Price (₱)</th><th style="width:130px;">Prepared Qty</th><th style="width:100px;">Available</th><th style="width:60px;"></th></tr></thead>
              <tbody id="menuRows"></tbody>
            </table>
          </div>
          <div class="d-flex gap-2 mb-3">
            <button type="button" class="btn btn-outline-primary btn-sm" id="addMenuRow">+ Add dish</button>
          </div>
          <input type="hidden" name="items_json" id="menuItemsJson">
          <button type="submit" class="btn btn-primary">Save menu items</button>
        </form>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Prep Tracker (Saved Items)</h3><p class="panel-sub">Live sold/remaining based on POS sales for <?= esc($menu['menu_date']) ?>.</p></div></div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead><tr><th>Dish</th><th class="text-end">Price</th><th class="text-end">Prepared</th><th class="text-end">Sold</th><th class="text-end">Remaining</th><th>Status</th><th></th></tr></thead>
          <tbody>
          <?php if (empty($items)): ?>
            <tr><td colspan="7" class="text-muted p-4">No items saved yet.</td></tr>
          <?php else: foreach ($items as $it): ?>
            <tr>
              <td class="fw-semibold"><?= esc($it['product_name']) ?></td>
              <td class="text-end"><?= peso($it['price']) ?></td>
              <td class="text-end"><?= (int)$it['prepared_qty'] ?></td>
              <td class="text-end"><?= (int)$it['sold_qty'] ?></td>
              <td class="text-end fw-semibold" style="color:<?= ($it['remaining_qty'] !== null && $it['remaining_qty'] <= 0) ? 'var(--danger)' : 'var(--success)' ?>;"><?= $it['remaining_qty'] === null ? '—' : (int)$it['remaining_qty'] ?></td>
              <td>
                <?php if (!empty($it['is_sold_out_effective'])): ?><span class="badge-soft badge-soft-danger">Sold out</span>
                <?php elseif ((int)$it['is_available']===1): ?><span class="badge-soft badge-soft-success">Available</span>
                <?php else: ?><span class="badge-soft badge-soft-secondary">Hidden</span><?php endif; ?>
              </td>
              <td class="text-end">
                <form action="<?= site_url('menu/'.$menu['id'].'/items/'.$it['id'].'/toggle-soldout') ?>" method="post" class="m-0">
                  <?= csrf_field() ?>
                  <button class="btn btn-sm btn-outline-secondary" type="submit"><?= (int)$it['is_sold_out']===1 ? 'Mark available' : 'Mark sold out' ?></button>
                </form>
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
<?= $this->section('scripts') ?>
<script>
(function(){
  const products = <?= json_encode(array_map(fn($p)=>['id'=>(int)$p['id'],'name'=>$p['name'],'price'=>(float)$p['price'],'category'=>$p['category_name'] ?? ''], $products), JSON_UNESCAPED_UNICODE) ?>;
  const existing = <?= json_encode(array_map(fn($i)=>['product_id'=>(int)$i['product_id'],'price'=>(float)$i['price'],'prepared_qty'=>(int)$i['prepared_qty'],'is_available'=>(int)$i['is_available']], $items), JSON_UNESCAPED_UNICODE) ?>;
  const tbody = document.getElementById('menuRows');
  function addRow(data={}){
    const tr = document.createElement('tr');
    const opts = ['<option value="">Select dish</option>'].concat(products.map(p=>`<option value="${p.id}" data-price="${p.price}" ${String(data.product_id)===String(p.id)?'selected':''}>${p.name}${p.category? ' ('+p.category+')':''}</option>`)).join('');
    tr.innerHTML = `
      <td><select class="form-select form-select-sm product">${opts}</select></td>
      <td><input type="number" step="0.01" min="0" class="form-control form-control-sm price" value="${data.price ?? ''}"></td>
      <td><input type="number" step="1" min="0" class="form-control form-control-sm prep" value="${data.prepared_qty ?? 0}"></td>
      <td class="text-center"><input type="checkbox" class="form-check-input avail" ${(!('is_available' in data) || data.is_available)?'checked':''}></td>
      <td><button type="button" class="btn btn-sm btn-outline-danger rm">&times;</button></td>`;
    tr.querySelector('.product').addEventListener('change', function(){
      const opt = this.options[this.selectedIndex];
      const p = opt.getAttribute('data-price');
      const priceInput = tr.querySelector('.price');
      if (priceInput && !priceInput.value && p) priceInput.value = p;
    });
    tr.querySelector('.rm').addEventListener('click', ()=>tr.remove());
    tbody.appendChild(tr);
    // if existing data had no price preset (shouldn't happen), set from product
    if (!data.price && data.product_id) {
      const opt = tr.querySelector('.product').selectedOptions[0];
      if (opt) { const p = opt.getAttribute('data-price'); if (p) tr.querySelector('.price').value = p; }
    }
  }
  document.getElementById('addMenuRow').addEventListener('click', ()=>addRow());
  if (existing.length) existing.forEach(addRow); else addRow();
  document.getElementById('menuItemsForm').addEventListener('submit', function(e){
    const items = [];
    tbody.querySelectorAll('tr').forEach(tr=>{
      const product_id = parseInt(tr.querySelector('.product').value||0,10);
      const price = parseFloat(tr.querySelector('.price').value||0);
      const prepared_qty = parseInt(tr.querySelector('.prep').value||0,10);
      const is_available = tr.querySelector('.avail').checked ? 1 : 0;
      if (product_id) items.push({product_id, price, prepared_qty, is_available});
    });
    document.getElementById('menuItemsJson').value = JSON.stringify(items);
  });
})();
</script>
<?= $this->endSection() ?>
