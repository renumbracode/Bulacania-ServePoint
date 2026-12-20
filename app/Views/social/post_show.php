<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-3 mb-4 flex-wrap">
  <a href="<?= site_url('social') ?>" class="text-decoration-none small" style="color:var(--ink-muted);">&larr; Back to Social Media</a>
  <div class="d-flex gap-2 flex-wrap">
    <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('social/posts/'.$post['id'].'/download') ?>">Download poster</a>
    <form action="<?= site_url('social/posts/'.$post['id'].'/publish') ?>" method="post" class="m-0">
      <?= csrf_field() ?>
      <button class="btn btn-sm btn-primary" type="submit">Publish to Facebook</button>
    </form>
  </div>
</div>

<?php if ($post['status'] === 'failed' && !empty($post['error_message'])): ?>
  <div class="alert alert-danger">Publish failed: <?= esc($post['error_message']) ?></div>
<?php elseif ($post['status'] === 'published'): ?>
  <div class="alert alert-success">Published <?= $post['published_at'] ? 'on ' . esc(date('M j, Y g:i A', strtotime($post['published_at']))) : '' ?>. <?= $post['platform_post_id'] ? 'Post ID: ' . esc($post['platform_post_id']) : '' ?></div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-12 col-xl-5">
    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Poster Preview</h3><p class="panel-sub">Generated image (manual fallback: download and upload to Facebook).</p></div></div>
      <div class="panel-body text-center">
        <?php if (!empty($post['image_path'])): 
          $webPath = 'writable/' . ltrim($post['image_path'], '/\\'); // not web-accessible by default
          $full = WRITEPATH . ltrim($post['image_path'], '/\\');
        ?>
          <?php if (is_file($full)): ?>
            <img src="<?= site_url('social/posts/'.$post['id'].'/download') ?>?preview=1" alt="Menu poster" style="max-width:100%; border:1px solid var(--line); border-radius:12px;">
            <div class="small text-muted mt-2">Use "Download poster" to save the PNG.</div>
          <?php else: ?>
            <div class="text-muted">Poster file not found on disk.</div>
          <?php endif; ?>
        <?php else: ?>
          <div class="text-muted">No poster image was generated (GD may be unavailable). You can still copy the caption.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-12 col-xl-7">
    <div class="panel-card">
      <div class="panel-header">
        <div><h3 class="panel-title">Caption</h3><p class="panel-sub">Copy and paste into Facebook if manual posting.</p></div>
        <button class="btn btn-sm btn-outline-primary" type="button" id="copyCaptionBtn">Copy caption</button>
      </div>
      <div class="panel-body">
        <textarea id="captionText" class="form-control" rows="18" style="font-size:14px; line-height:1.6;"><?= esc($post['caption'] ?? '') ?></textarea>
        <div class="small text-muted mt-2">Menu: <?= $post['menu_date'] ? esc(date('F j, Y', strtotime($post['menu_date']))) : '—' ?> <?= !empty($post['menu_title']) ? '(' . esc($post['menu_title']) . ')' : '' ?></div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
(function(){
  const btn = document.getElementById('copyCaptionBtn');
  const ta = document.getElementById('captionText');
  if (btn && ta) {
    btn.addEventListener('click', async function(){
      try {
        await navigator.clipboard.writeText(ta.value);
        btn.textContent = 'Copied!';
        setTimeout(()=>btn.textContent='Copy caption', 1500);
      } catch(e) {
        ta.select(); document.execCommand('copy');
        btn.textContent = 'Copied!';
        setTimeout(()=>btn.textContent='Copy caption', 1500);
      }
    });
  }
})();
</script>
<?= $this->endSection() ?>
