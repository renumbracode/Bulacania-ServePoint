<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-3 mb-4 flex-wrap">
    <div>
        <div class="text-muted small">Manage dishes and sellable items. These appear in the POS.</div>
    </div>
    <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#addProductForm">
        <span class="d-inline-flex align-items-center gap-2"><i data-lucide="plus" style="width:16px;height:16px;"></i> Add product</span>
    </button>
</div>

<div class="collapse mb-4" id="addProductForm">
    <div class="panel-card">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">New Product / Dish</h3>
                <p class="panel-sub">Fill in the details below.</p>
            </div>
        </div>
        <div class="panel-body">
            <form action="<?= site_url('products') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required maxlength="150" placeholder="e.g. Chicken Adobo">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">Uncategorized</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= esc($cat['id']) ?>"><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Type</label>
                        <select name="type" class="form-select">
                            <option value="dish">Dish</option>
                            <option value="product">Product</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Price (₱) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="price" class="form-control" required placeholder="0.00">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Cost (₱)</label>
                        <input type="number" step="0.01" min="0" name="cost" class="form-control" placeholder="0.00">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">SKU (optional)</label>
                        <input type="text" name="sku" class="form-control" maxlength="50" placeholder="Optional">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
                    </div>
                    <div class="col-md-3 d-flex align-items-end gap-4">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="prodActive" checked>
                            <label class="form-check-label" for="prodActive">Active</label>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary" type="submit">Save product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="panel-card">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Product List</h3>
            <p class="panel-sub"><?= count($products) ?> item(s)</p>
        </div>
        <form class="d-flex gap-2 flex-wrap" method="get" action="<?= site_url('products') ?>">
            <input type="text" name="q" class="form-control form-control-sm" style="min-width:220px;" placeholder="Search products..." value="<?= esc($search) ?>">
            <select name="category_id" class="form-select form-select-sm" style="min-width:160px;">
                <option value="">All categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= esc($cat['id']) ?>" <?= (int)$categoryId === (int)$cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-outline-primary" type="submit">Filter</button>
            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('products') ?>">Reset</a>
        </form>
    </div>
    <div class="row g-4 product-grid" id="productGrid">
        <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5 text-muted small">
                <i data-lucide="utensils" style="width:48px;height:48px;"></i>
                <h6 class="mt-3">No products yet</h6>
                <p>Add your dishes and products so they appear in the POS.</p>
            </div>
        <?php else: foreach ($products as $p): ?>
            <div class="col-6 col-sm-4 col-md-3 col-lg-2 text-center">
                <div class="product-card rounded-2" style="min-height:280px;">
                    <!-- Image circle -->
                    <div class="product-image-circle mb-3">
                        <?php if (! empty($p['image_path'])): ?>
                            <div class="product-img-wrapper">
                                <img src="<?= base_url($p['image_path']) ?>" alt="<?= esc($p['name']) ?>" style="border-radius:50%; object-fit:cover; width:100%; height:180px;">
                            </div>
                        <?php else: ?>
                            <div class="product-placeholder-circle" style="background:var(--bg2);">
                                <span class="product-initial" style="font-size:48px;"><?= mb_strtoupper(mb_substr(trim($p['name']), 0, 1)) ?></span>
                            </div>
                        <?php endif; ?>
                        <!-- Price badge -->
                        <div class="product-price-badge absolute-top-right">
                            <?= 'P' . number_format((float)($p['price'] ?? 0), 0) ?>
                        </div>
                        <!-- Sold out overlay -->
                        <?php if ((int)$p['is_active'] === 0): ?>
                            <div class="product-sold-out">
                                <span>INACTIVE</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="product-name mt-2 fw-semibold" style="font-size:0.85rem; min-height:36px;">
                        <?= esc($p['name']) ?>
                    </div>
                    <div class="product-category small text-muted" style="font-size:0.75rem;">
                        <?= esc($p['category_name'] ?? 'Uncategorized') ?>
                    </div>
                    <div class="product-price mt-1">
                        <span class="fw-bold" style="color:#A63A2B;"><?= peso($p['price']) ?></span>
                    </div>
                    <div class="product-actions mt-2 flex-column gap-1">
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-primary w-100 js-edit-product"
                            style="font-size:0.75rem;"
                            data-bs-toggle="modal"
                            data-bs-target="#editProductModal"
                            data-id="<?= esc($p['id']) ?>"
                            data-name="<?= esc($p['name'], 'attr') ?>"
                            data-category_id="<?= esc((string)($p['category_id'] ?? ''), 'attr') ?>"
                            data-type="<?= esc($p['type'] ?? 'dish', 'attr') ?>"
                            data-price="<?= esc((string)($p['price'] ?? ''), 'attr') ?>"
                            data-cost="<?= esc((string)($p['cost'] ?? ''), 'attr') ?>"
                            data-sku="<?= esc((string)($p['sku'] ?? ''), 'attr') ?>"
                            data-is_active="<?= esc((string)($p['is_active'] ?? '0'), 'attr') ?>"
                        >Edit</button>
                        <form action="<?= site_url('products/' . $p['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this product?');">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger w-100" style="font-size:0.75rem;">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
          <div class="text-muted small">Update product details.</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editProductForm" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
              <input type="text" name="name" id="edit_name" class="form-control" required maxlength="150">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Category</label>
              <select name="category_id" id="edit_category_id" class="form-select">
                <option value="">Uncategorized</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= esc($cat['id']) ?>"><?= esc($cat['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Type</label>
              <select name="type" id="edit_type" class="form-select">
                <option value="dish">Dish</option>
                <option value="product">Product</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Price (₱) <span class="text-danger">*</span></label>
              <input type="number" step="0.01" min="0" name="price" id="edit_price" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-semibold">Cost (₱)</label>
              <input type="number" step="0.01" min="0" name="cost" id="edit_cost" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">SKU (optional)</label>
              <input type="text" name="sku" id="edit_sku" class="form-control" maxlength="50">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Replace Image (optional)</label>
              <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
            </div>
            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="edit_is_active">
                <label class="form-check-label" for="edit_is_active">Active</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var modalEl = document.getElementById('editProductModal');
  if (!modalEl) return;

  modalEl.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    if (!button) return;

    var id = button.getAttribute('data-id') || '';
    var name = button.getAttribute('data-name') || '';
    var categoryId = button.getAttribute('data-category_id') || '';
    var type = button.getAttribute('data-type') || 'dish';
    var price = button.getAttribute('data-price') || '';
    var cost = button.getAttribute('data-cost') || '';
    var sku = button.getAttribute('data-sku') || '';
    var isActive = button.getAttribute('data-is_active') === '1';

    var form = document.getElementById('editProductForm');
    form.action = '<?= site_url('products') ?>/' + id + '/update';

    document.getElementById('edit_name').value = name;
    document.getElementById('edit_category_id').value = categoryId;
    document.getElementById('edit_type').value = type;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_cost').value = cost;
    document.getElementById('edit_sku').value = sku;
    document.getElementById('edit_is_active').checked = isActive;
  });
});
</script>

<?= $this->endSection() ?>
