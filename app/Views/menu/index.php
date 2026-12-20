<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-12 col-xl-4">
    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Create Daily Menu</h3><p class="panel-sub">Plan dishes for a specific date.</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('menu') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label fw-semibold">Menu date *</label><input type="date" name="menu_date" class="form-control" value="<?= esc($today) ?>" required></div>
          <div class="mb-2"><label class="form-label fw-semibold">Title (optional)</label><input type="text" name="title" class="form-control" placeholder="e.g. Monday Specials"></div>
          <div class="mb-3"><label class="form-label fw-semibold">Notes</label><input type="text" name="notes" class="form-control" placeholder="Optional"></div>
          <button class="btn btn-primary" type="submit">Create / Open Menu</button>
        </form>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Menu History</h3><p class="panel-sub">Recent daily menus.</p></div></div>
      <div class="list-group list-group-flush">
        <?php if (empty($menus)): ?>
          <div class="p-4 text-muted small">No menus yet.</div>
        <?php else: foreach ($menus as $m): ?>
          <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="<?= site_url('menu/'.$m['id'].'/edit') ?>">
            <div>
              <div class="fw-semibold"><?= esc(date('M j, Y', strtotime($m['menu_date']))) ?></div>
              <div class="small text-muted"><?= esc($m['title'] ?: 'Daily menu') ?></div>
            </div>
            <span class="badge-soft <?= $m['status']==='published' ? 'badge-soft-success' : 'badge-soft-secondary' ?>"><?= esc(ucfirst($m['status'])) ?></span>
          </a>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-8">
    <div class="panel-card">
      <div class="panel-header">
        <div>
          <h3 class="panel-title">Today's Food Preparation Tracker</h3>
          <p class="panel-sub"><?= esc(date('l, F j, Y', strtotime($today))) ?> · Tracks prepared, sold (from POS), and remaining.</p>
        </div>
        <?php if ($todayMenu): ?>
          <div class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-primary" href="<?= site_url('menu/'.$todayMenu['id'].'/edit') ?>">Edit today's menu</a>
            <form action="<?= site_url('social/generate/'.$todayMenu['id']) ?>" method="post" class="m-0"><?= csrf_field() ?><button class="btn btn-sm btn-primary" type="submit">Generate FB Post</button></form>
          </div>
        <?php endif; ?>
      </div>
      <div class="panel-body">
        <!-- Circular product grid for today's items -->
        <div class="today-items-grid row g-4">
          <?php if (!$todayMenu): ?>
            <div class="col-12 text-center py-5 text-muted small">
              <i data-lucide="utensils-crossed" style="width:48px;height:48px;"></i>
              <h6 class="mt-3">No menu for today</h6>
              <p>Create today's menu to track preparation and sold-out status.</p>
            </div>
          <?php elseif (empty($todayItems)): ?>
            <div class="col-12 text-center py-5 text-muted small">
              <i data-lucide="utensils" style="width:48px;height:48px;"></i>
              <h6 class="mt-3">No dishes in today's menu</h6>
              <p><a href="<?= site_url('menu/'.$todayMenu['id'].'/edit') ?>">Add dishes</a> to start tracking.</p>
            </div>
          <?php else: foreach ($todayItems as $it): ?>
            <div class="col-6 col-sm-4 col-md-3 col-lg-2 text-center">
              <div class="menu-item-card rounded-2" style="min-height:260px;">
                <!-- Image circle -->
                <div class="menu-item-image-circle mb-3">
                  <?php if (! empty($it['image_path'])): ?>
                    <div class="product-img-wrapper">
                      <img src="<?= base_url($it['image_path']) ?>" alt="<?= esc($it['product_name']) ?>" style="border-radius:50%; object-fit:cover; width:100%; height:150px;">
                    </div>
                  <?php else: ?>
                    <div class="product-placeholder-circle" style="background:var(--bg2);">
                      <span class="product-initial" style="font-size:40px;"><?= mb_strtoupper(mb_substr(trim($it['product_name']), 0, 1)) ?></span>
                    </div>
                  <?php endif; ?>
                  <!-- Price badge -->
                  <div class="product-price-badge absolute-top-right">
                    <?= 'P' . number_format((float)($it['price'] ?? 0), 0) ?>
                  </div>
                  <!-- Sold out overlay -->
                  <?php if (!empty($it['is_sold_out_effective'])): ?>
                    <div class="product-sold-out">
                      <span>SOLD OUT</span>
                    </div>
                  <?php endif; ?>
                </div>
                <div class="menu-item-name mt-2 fw-semibold" style="font-size:0.8rem; min-height:30px;">
                  <?= esc($it['product_name']) ?>
                </div>
                <div class="menu-item-category small text-muted" style="font-size:0.7rem;">
                  <?= esc($it['category_name'] ?? 'Uncategorized') ?>
                </div>
                <div class="menu-item-stats mt-2 flex-column gap-1">
                  <div class="d-flex justify-content-between small">
                    <span>Prepared</span><span><?= (int)$it['prepared_qty'] ?></span>
                  </div>
                  <div class="d-flex justify-content-between small">
                    <span>Sold</span><span class="fw-semibold"><?= (int)$it['sold_qty'] ?></span>
                  </div>
                  <div class="d-flex justify-content-between small" style="color:<?= ($it['remaining_qty'] !== null && $it['remaining_qty'] <= 0) ? 'var(--danger)' : 'var(--success)' ?>;">
                    <span>Remaining</span><span><?= $it['remaining_qty'] === null ? '—' : (int)$it['remaining_qty'] ?></span>
                  </div>
                </div>
                <div class="menu-item-status pt-2">
                  <?php if (!empty($it['is_sold_out_effective'])): ?>
                    <span class="badge-soft badge-soft-danger">Sold out</span>
                  <?php elseif ((int)$it['is_available'] === 1): ?>
                    <span class="badge-soft badge-soft-success">Available</span>
                  <?php else: ?>
                    <span class="badge-soft badge-soft-secondary">Hidden</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; endif; ?>
        </div>
        <!-- End circular grid -->
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
