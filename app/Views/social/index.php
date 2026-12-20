<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-12 col-xl-4">
    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Facebook Page Connection</h3><p class="panel-sub">Store Page credentials for Graph API publishing (optional).</p></div></div>
      <div class="panel-body">
        <form action="<?= site_url('social/account') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-2"><label class="form-label fw-semibold">Page name</label><input type="text" name="page_name" class="form-control" value="<?= esc($account['page_name'] ?? '') ?>" placeholder="Bulacania Carinderia"></div>
          <div class="mb-2"><label class="form-label fw-semibold">Page ID</label><input type="text" name="page_id" class="form-control" value="<?= esc($account['page_id'] ?? '') ?>"></div>
          <div class="mb-2"><label class="form-label fw-semibold">Page access token</label><input type="password" name="access_token" class="form-control" value="<?= esc($account['access_token'] ?? '') ?>" placeholder="EAA..."></div>
          <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="fbActive" <?= !empty($account['is_active']) ? 'checked' : '' ?>><label class="form-check-label" for="fbActive">Active for publishing</label></div>
          <button class="btn btn-primary" type="submit">Save connection</button>
        </form>
        <div class="small text-muted mt-3">If not configured, you can still generate posters/captions and use the manual fallback (download + copy).</div>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Generate Menu Post</h3><p class="panel-sub">Create a poster + caption from a daily menu.</p></div></div>
      <div class="panel-body">
        <?php if (empty($menus)): ?>
          <div class="text-muted small">Create a daily menu first.</div>
        <?php else: ?>
          <?php foreach (array_slice($menus, 0, 5) as $m): ?>
            <div class="d-flex justify-content-between align-items-center gap-2 py-2 border-bottom">
              <div>
                <div class="fw-semibold small"><?= esc(date('M j, Y', strtotime($m['menu_date']))) ?></div>
                <div class="small text-muted"><?= esc($m['title'] ?: 'Daily menu') ?></div>
              </div>
              <form action="<?= site_url('social/generate/'.$m['id']) ?>" method="post" class="m-0"><?= csrf_field() ?><button class="btn btn-sm btn-outline-primary" type="submit">Generate</button></form>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-8">
    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Generated / Published Posts</h3><p class="panel-sub">Poster and caption history.</p></div></div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead><tr><th>Date</th><th>Menu</th><th>Status</th><th>Page</th><th>Message</th><th></th></tr></thead>
          <tbody>
          <?php if (empty($posts)): ?>
            <tr><td colspan="6"><div class="empty-state"><div class="empty-icon"><i data-lucide="megaphone" style="width:24px;height:24px;"></i></div><h6>No posts yet</h6><p class="mb-0 small">Generate a poster/caption from a daily menu.</p></div></td></tr>
          <?php else: foreach ($posts as $p): ?>
            <tr>
              <td class="small text-muted" style="white-space:nowrap;"><?= esc(date('M j, Y g:i A', strtotime($p['created_at']))) ?></td>
              <td><?= $p['menu_date'] ? esc(date('M j, Y', strtotime($p['menu_date']))) : '—' ?></td>
              <td>
                <?php
                  $cls = ['generated'=>'badge-soft-warning','published'=>'badge-soft-success','failed'=>'badge-soft-danger','draft'=>'badge-soft-secondary'];
                ?>
                <span class="badge-soft <?= $cls[$p['status']] ?? 'badge-soft-secondary' ?>"><?= esc(ucfirst($p['status'])) ?></span>
              </td>
              <td class="small"><?= esc($p['page_name'] ?? '—') ?></td>
              <td class="small text-muted" style="max-width:260px;"><?= esc(mb_strimwidth((string)($p['error_message'] ?: $p['caption']), 0, 70, '...')) ?></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= site_url('social/posts/'.$p['id']) ?>">Open</a></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
