<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="panel-card">
  <div class="panel-header">
    <div><h3 class="panel-title">Product Recipes</h3><p class="panel-sub">Recipes control automatic ingredient deduction when a dish is sold.</p></div>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Recipe</th><th></th></tr></thead>
      <tbody>
      <?php if (empty($products)): ?>
        <tr><td colspan="5"><div class="empty-state"><div class="empty-icon"><i data-lucide="chef-hat" style="width:24px;height:24px;"></i></div><h6>No products yet</h6><p class="mb-0 small">Add products first, then define their recipes.</p></div></td></tr>
      <?php else: foreach($products as $p): ?>
        <tr>
          <td class="fw-semibold"><?= esc($p['name']) ?></td>
          <td><?= esc($p['category_name'] ?? 'Uncategorized') ?></td>
          <td><?= peso($p['price']) ?></td>
          <td>
            <?php if (!empty($p['recipe_id'])): ?><span class="badge-soft badge-soft-success">Configured</span>
            <?php else: ?><span class="badge-soft badge-soft-warning">No recipe</span><?php endif; ?>
          </td>
          <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= site_url('recipes/'.$p['id'].'/edit') ?>">Manage recipe</a></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
