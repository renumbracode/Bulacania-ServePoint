<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-3 mb-4 flex-wrap">
  <a href="<?= site_url('recipes') ?>" class="text-decoration-none small" style="color:var(--ink-muted);">&larr; Back to Recipes</a>
</div>
<div class="panel-card">
  <div class="panel-header">
    <div>
      <h3 class="panel-title">Recipe for: <?= esc($product['name']) ?></h3>
      <p class="panel-sub">Ingredients listed here will be deducted automatically when this product is sold.</p>
    </div>
  </div>
  <div class="panel-body">
    <?php if (empty($ingredients)): ?>
      <div class="alert alert-warning">
        No active ingredients found. <a href="<?= site_url('ingredients') ?>">Add ingredients</a> first, then build this recipe.
      </div>
    <?php endif; ?>
    <form action="<?= site_url('recipes/'.$product['id'].'/save') ?>" method="post" id="recipeForm">
      <?= csrf_field() ?>
      <div class="mb-3" style="max-width:520px;">
        <label class="form-label fw-semibold">Notes (optional)</label>
        <input type="text" name="notes" class="form-control" value="<?= esc($recipe['notes'] ?? '') ?>" placeholder="e.g. per serving">
      </div>
      <div class="small text-muted mb-2">Tip: quantity is the amount deducted from stock per 1 item sold (use the ingredient's unit).</div>

      <div class="table-responsive mb-3">
        <table class="table align-middle">
          <thead><tr><th style="min-width:260px;">Ingredient</th><th style="width:180px;">Qty used per sale</th><th style="width:80px;"></th></tr></thead>
          <tbody id="recipeRows"></tbody>
        </table>
      </div>
      <button type="button" class="btn btn-outline-primary btn-sm mb-3" id="addRecipeRow">+ Add ingredient</button>
      <input type="hidden" name="items_json" id="recipeItemsJson">
      <div><button type="submit" class="btn btn-primary">Save recipe</button></div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
(function(){
  const ingredients = <?= json_encode(array_map(fn($i)=>['id'=>(int)$i['id'],'name'=>$i['name'],'unit'=>$i['unit_abbr'] ?? ''], $ingredients), JSON_UNESCAPED_UNICODE) ?>;
  const existing = <?= json_encode(array_map(fn($it)=>['ingredient_id'=>(int)$it['ingredient_id'],'qty'=>(float)$it['qty']], $items), JSON_UNESCAPED_UNICODE) ?>;
  const tbody = document.getElementById('recipeRows');
  function addRow(data={}){
    const tr = document.createElement('tr');
    const opts = ['<option value="">Select ingredient</option>'].concat(ingredients.map(i=>`<option value="${i.id}" ${String(data.ingredient_id)===String(i.id)?'selected':''}>${i.name}${i.unit? ' ('+i.unit+')':''}</option>`)).join('');
    tr.innerHTML = `<td><select class="form-select form-select-sm ing">${opts}</select></td>
      <td><input type="number" step="0.001" min="0.001" class="form-control form-control-sm qty" value="${data.qty||''}" placeholder="0.000"></td>
      <td><button type="button" class="btn btn-sm btn-outline-danger rm">&times;</button></td>`;
    tr.querySelector('.rm').addEventListener('click', ()=>tr.remove());
    tbody.appendChild(tr);
  }
  document.getElementById('addRecipeRow').addEventListener('click', ()=>addRow());
  if (existing.length) existing.forEach(addRow); else addRow();
  document.getElementById('recipeForm').addEventListener('submit', function(e){
    const items = [];
    tbody.querySelectorAll('tr').forEach(tr=>{
      const ingredient_id = parseInt(tr.querySelector('.ing').value||0,10);
      const qty = parseFloat(tr.querySelector('.qty').value||0);
      if (ingredient_id && qty > 0) items.push({ingredient_id, qty});
    });
    document.getElementById('recipeItemsJson').value = JSON.stringify(items);
  });
})();
</script>
<?= $this->endSection() ?>
