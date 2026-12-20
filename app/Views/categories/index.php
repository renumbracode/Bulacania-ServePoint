<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-12 col-xl-4">
        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Add Category</h3>
                    <p class="panel-sub">Group dishes for the POS.</p>
                </div>
            </div>
            <div class="panel-body">
                <form action="<?= site_url('categories') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required maxlength="100" placeholder="e.g. Ulam, Rice, Drinks">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <input type="text" name="description" class="form-control" maxlength="255" placeholder="Optional">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Sort order</label>
                        <input type="number" name="sort_order" class="form-control" value="0" min="0">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="catActive" checked>
                        <label class="form-check-label" for="catActive">Active</label>
                    </div>
                    <button class="btn btn-primary" type="submit">Save category</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-8">
        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Categories</h3>
                    <p class="panel-sub"><?= count($categories) ?> total</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Name</th><th>Sort</th><th>Status</th><th style="width:160px;">Actions</th></tr></thead>
                    <tbody>
                    <?php if (empty($categories)): ?>
                        <tr><td colspan="4"><div class="empty-state"><div class="empty-icon"><i data-lucide="tags" style="width:24px;height:24px;"></i></div><h6>No categories yet</h6><p class="mb-0 small">Add your first category to organize products.</p></div></td></tr>
                    <?php else: foreach ($categories as $cat): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= esc($cat['name']) ?></div>
                                <?php if (! empty($cat['description'])): ?><div class="small text-muted"><?= esc($cat['description']) ?></div><?php endif; ?>
                            </td>
                            <td><?= esc((string) $cat['sort_order']) ?></td>
                            <td>
                                <?php if ((int) $cat['is_active'] === 1): ?>
                                    <span class="badge-soft badge-soft-success">Active</span>
                                <?php else: ?>
                                    <span class="badge-soft badge-soft-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <details>
                                    <summary class="btn btn-sm btn-outline-secondary">Edit</summary>
                                    <div class="mt-2 p-3 border rounded-3 bg-light">
                                        <form action="<?= site_url('categories/' . $cat['id'] . '/update') ?>" method="post">
                                            <?= csrf_field() ?>
                                            <div class="mb-2"><input type="text" name="name" class="form-control form-control-sm" value="<?= esc($cat['name']) ?>" required></div>
                                            <div class="mb-2"><input type="text" name="description" class="form-control form-control-sm" value="<?= esc($cat['description'] ?? '') ?>" placeholder="Description"></div>
                                            <div class="mb-2"><input type="number" name="sort_order" class="form-control form-control-sm" value="<?= esc((string) $cat['sort_order']) ?>"></div>
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="cat<?= $cat['id'] ?>active" <?= (int)$cat['is_active']===1?'checked':'' ?>>
                                                <label class="form-check-label small" for="cat<?= $cat['id'] ?>active">Active</label>
                                            </div>
                                            <button class="btn btn-sm btn-primary" type="submit">Update</button>
                                        </form>
                                        <form action="<?= site_url('categories/' . $cat['id'] . '/delete') ?>" method="post" class="mt-2" onsubmit="return confirm('Delete this category? Products will remain but become uncategorized.');">
                                            <?= csrf_field() ?>
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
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
