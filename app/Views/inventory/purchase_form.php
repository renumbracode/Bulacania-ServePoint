<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="panel-card">
  <div class="panel-header">
    <div><h3 class="panel-title">Record Ingredient Purchase</h3><p class="panel-sub">This will add stock and log movements.</p></div>
    <a href="<?= site_url('purchases') ?>" class="btn btn-sm btn-outline-secondary">Back</a>
  </div>
  <div class="panel-body">
    <form action="<?= site_url('purchases') ?>" method="post" id="purchaseForm">
      <?= csrf_field() ?>
      <div class="row g-3 mb-3">
        <div class="col-md-3"><label class="form-label fw-semibold">Supplier</label>
          <select name="supplier_id" class="form-select"><option value="">Select supplier</option><?php foreach($suppliers as $s): ?><option value="<?= $s['id'] ?>"><?= esc($s['name']) ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-md-3"><label class="form-label fw-semibold">Purchase Date *</label><input type="date" name="purchase_date" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
        <div class="col-md-3"><label class="form-label fw-semibold">Reference No.</label><input type="text" name="reference_no" class="form-control" placeholder="Optional"></div>
        <div class="col-md-3"><label class="form-label fw-semibold">Notes</label><input type="text" name="notes" class="form-control" placeholder="Optional"></div>
      </div>

      <div class="table-responsive mb-3">
        <table class="table align-middle" id="itemsTable">
          <thead><tr><th style="min-width:220px;">Ingredient</th><th style="width:120px;">Qty</th><th style="width:140px;">Unit Cost (₱)</th><th style="width:150px;">Batch No.</th><th style="width:150px;">Expiry</th><th style="width:120px;" class="text-end">Line Total</th><th style="width:60px;"></th></tr></thead>
          <tbody id="itemRows"></tbody>
        </table>
      </div>
      <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
        <button type="button" class="btn btn-outline-primary btn-sm" id="addRowBtn">+ Add item</button>
        <div class="fw-bold fs-5">Total: <span id="grandTotal">₱0.00</span></div>
      </div>
      <input type="hidden" name="items_json" id="itemsJson">
      <div class="mt-4">
        <button type="submit" class="btn btn-primary">Save purchase</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
(function(){
  const ingredients = <?= json_encode(array_map(fn($i)=>['id'=>(int)$i['id'],'name'=>$i['name'],'unit'=>$i['unit_abbr'] ?? ''], $ingredients), JSON_UNESCAPED_UNICODE) ?>;
  const tbody = document.getElementById('itemRows');
  const grandTotal = document.getElementById('grandTotal');
  function peso(n){ return '₱' + Number(n||0).toFixed(2); }
  function recalc(){
    let total = 0;
    tbody.querySelectorAll('tr').forEach(tr=>{
      const qty = parseFloat(tr.querySelector('.qty').value||0);
      const cost = parseFloat(tr.querySelector('.cost').value||0);
      const lt = qty*cost; total += lt;
      tr.querySelector('.line-total').textContent = peso(lt);
    });
    grandTotal.textContent = peso(total);
  }
  function addRow(data={}){
    const tr = document.createElement('tr');
    const opts = ['<option value="">Select ingredient</option>'].concat(ingredients.map(i=>`<option value="${i.id}" ${String(data.ingredient_id)===String(i.id)?'selected':''}>${i.name}${i.unit? ' ('+i.unit+')':''}</option>`)).join('');
    tr.innerHTML = `
      <td><select class="form-select form-select-sm ingredient">${opts}</select></td>
      <td><input type="number" step="0.001" min="0.001" class="form-control form-control-sm qty" value="${data.quantity||''}"></td>
      <td><input type="number" step="0.01" min="0" class="form-control form-control-sm cost" value="${data.unit_cost||''}"></td>
      <td><input type="text" class="form-control form-control-sm batch" value="${data.batch_no||''}" placeholder="Optional"></td>
      <td><input type="date" class="form-control form-control-sm expiry" value="${data.expiry_date||''}"></td>
      <td class="text-end line-total fw-semibold">${peso(0)}</td>
      <td><button type="button" class="btn btn-sm btn-outline-danger remove-row">&times;</button></td>`;
    tr.querySelectorAll('input,select').forEach(el=>el.addEventListener('input', recalc));
    tr.querySelector('.remove-row').addEventListener('click', ()=>{ tr.remove(); recalc(); });
    tbody.appendChild(tr);
    recalc();
  }
  document.getElementById('addRowBtn').addEventListener('click', ()=>addRow());
  addRow();
  document.getElementById('purchaseForm').addEventListener('submit', function(e){
    const items = [];
    tbody.querySelectorAll('tr').forEach(tr=>{
      const ingredient_id = parseInt(tr.querySelector('.ingredient').value||0,10);
      const quantity = parseFloat(tr.querySelector('.qty').value||0);
      const unit_cost = parseFloat(tr.querySelector('.cost').value||0);
      const batch_no = tr.querySelector('.batch').value || null;
      const expiry_date = tr.querySelector('.expiry').value || null;
      if (ingredient_id && quantity > 0) items.push({ingredient_id, quantity, unit_cost, batch_no, expiry_date});
    });
    if (items.length === 0) { e.preventDefault(); alert('Add at least one valid item.'); return; }
    document.getElementById('itemsJson').value = JSON.stringify(items);
  });
})();
</script>
<?= $this->endSection() ?>
