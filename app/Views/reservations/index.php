<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="panel-card mb-4">
  <div class="panel-body py-3 d-flex justify-content-between align-items-center gap-3 flex-wrap">
    <form method="get" action="<?= site_url('reservations') ?>" class="d-flex gap-2 align-items-end">
      <div>
        <label class="form-label small fw-semibold mb-1">Status</label>
        <select name="status" class="form-select">
          <option value="">All</option>
          <?php foreach(['pending','confirmed','completed','cancelled'] as $s): ?><option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div><button class="btn btn-primary" type="submit">Filter</button></div>
    </form>
    <div class="small text-muted">Public reservation link: <a href="<?= esc(site_url('reserve')) ?>" target="_blank"><?= esc(site_url('reserve')) ?></a></div>
  </div>
</div>

<div class="panel-card">
  <div class="panel-header"><div><h3 class="panel-title">Reservations</h3><p class="panel-sub"><?= count($reservations) ?> shown</p></div></div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Date/Time</th><th>Customer</th><th>Phone</th><th>Party</th><th>Order Note</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php if(empty($reservations)): ?>
        <tr><td colspan="7"><div class="empty-state"><div class="empty-icon"><i data-lucide="calendar-check" style="width:24px;height:24px;"></i></div><h6>No reservations</h6><p class="mb-0 small">Reservations submitted from the public form will appear here.</p></div></td></tr>
      <?php else: foreach($reservations as $r): ?>
        <tr>
          <td style="white-space:nowrap;"><div class="fw-semibold"><?= esc($r['reservation_date']) ?></div><div class="small text-muted"><?= esc($r['reservation_time'] ?: '—') ?></div></td>
          <td class="fw-semibold"><?= esc($r['customer_name']) ?></td>
          <td class="small"><?= esc($r['phone'] ?? '—') ?></td>
          <td><?= (int)$r['party_size'] ?></td>
          <td class="small" style="max-width:260px;"><?= esc($r['items_note'] ?? '—') ?></td>
          <td>
            <?php $map=['pending'=>'badge-soft-warning','confirmed'=>'badge-soft-success','completed'=>'badge-soft-secondary','cancelled'=>'badge-soft-danger']; ?>
            <span class="badge-soft <?= $map[$r['status']] ?? 'badge-soft-secondary' ?>"><?= esc(ucfirst($r['status'])) ?></span>
          </td>
          <td>
            <form action="<?= site_url('reservations/'.$r['id'].'/status') ?>" method="post" class="d-flex gap-1">
              <?= csrf_field() ?>
              <select name="status" class="form-select form-select-sm" style="width:auto;">
                <?php foreach(['pending','confirmed','completed','cancelled'] as $s): ?><option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
              </select>
              <button class="btn btn-sm btn-outline-primary" type="submit">Save</button>
            </form>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
