<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="panel-card">
  <div class="panel-header"><div><h3 class="panel-title">Activity Logs</h3><p class="panel-sub">Latest 200 recorded actions.</p></div></div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Date</th><th>User</th><th>Action</th><th>Entity</th><th>Description</th></tr></thead>
      <tbody>
      <?php if(empty($logs)): ?>
        <tr><td colspan="5" class="text-muted p-4">No logs yet.</td></tr>
      <?php else: foreach($logs as $l): ?>
        <tr>
          <td class="small text-muted" style="white-space:nowrap;"><?= esc(date('M j, Y g:i A', strtotime($l['created_at']))) ?></td>
          <td class="small"><?= esc($l['user_name'] ?? 'System') ?></td>
          <td><span class="badge-soft badge-soft-secondary"><?= esc($l['action']) ?></span></td>
          <td class="small text-muted"><?= esc($l['entity_type'] ?? '') ?><?= $l['entity_id'] ? ' #'.esc($l['entity_id']) : '' ?></td>
          <td class="small"><?= esc($l['description'] ?? '') ?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
