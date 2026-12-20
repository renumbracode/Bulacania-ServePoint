<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row g-4">
  <div class="col-12 col-xl-5">
    <?php if (!empty($openShift) && !empty($summary)): ?>
      <div class="panel-card mb-4">
        <div class="panel-header">
          <div>
            <h3 class="panel-title">Current Open Shift</h3>
            <p class="panel-sub">Opened <?= esc(date('M j, Y g:i A', strtotime($openShift['opened_at']))) ?></p>
          </div>
          <span class="badge-soft badge-soft-success">Open</span>
        </div>
        <div class="panel-body">
          <div class="d-flex justify-content-between py-2 border-bottom"><span>Opening cash</span><span class="fw-semibold"><?= peso($summary['opening_cash']) ?></span></div>
          <div class="d-flex justify-content-between py-2 border-bottom"><span>Cash sales (recorded)</span><span class="fw-semibold"><?= peso($summary['cash_sales']) ?></span></div>
          <div class="d-flex justify-content-between py-2 border-bottom"><span>Cash in</span><span class="fw-semibold"><?= peso($summary['cash_in']) ?></span></div>
          <div class="d-flex justify-content-between py-2 border-bottom"><span>Cash out</span><span class="fw-semibold text-danger">-<?= peso($summary['cash_out']) ?></span></div>
          <div class="d-flex justify-content-between py-2 border-bottom"><span>Adjustments</span><span class="fw-semibold"><?= peso($summary['cash_adjustments']) ?></span></div>
          <div class="d-flex justify-content-between py-2"><span class="fw-bold">Expected cash in drawer</span><span class="fw-bold" style="font-size:1.1rem;"><?= peso($summary['expected_cash']) ?></span></div>
          <div class="small text-muted mt-2">Expected = opening + cash sales + cash in − cash out + adjustments (based on recorded transactions in this shift window).</div>
        </div>
      </div>

      <div class="panel-card">
        <div class="panel-header">
          <div>
            <h3 class="panel-title">Close Shift</h3>
            <p class="panel-sub">Count the drawer and record the closing amount.</p>
          </div>
        </div>
        <div class="panel-body">
          <form action="<?= site_url('cash-shifts/' . $openShift['id'] . '/close') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
              <label class="form-label fw-semibold">Counted cash (₱) <span class="text-danger">*</span></label>
              <input type="number" step="0.01" min="0" name="counted_cash" class="form-control" required placeholder="Enter actual counted cash">
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Notes (optional)</label>
              <textarea name="notes" class="form-control" rows="2" placeholder="Any discrepancy note..."><?= esc($openShift['notes'] ?? '') ?></textarea>
            </div>
            <button class="btn btn-primary" type="submit" onclick="return confirm('Close this cash shift? This will save the expected vs counted summary.');">Close Shift</button>
          </form>
        </div>
      </div>
    <?php else: ?>
      <div class="panel-card">
        <div class="panel-header">
          <div>
            <h3 class="panel-title">Open Cash Shift</h3>
            <p class="panel-sub">Start a shift before taking cash payments.</p>
          </div>
        </div>
        <div class="panel-body">
          <form action="<?= site_url('cash-shifts/open') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
              <label class="form-label fw-semibold">Opening cash (₱)</label>
              <input type="number" step="0.01" min="0" name="opening_cash" class="form-control" value="0.00" required>
              <div class="small text-muted mt-1">Amount of cash in the drawer at shift start.</div>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Notes (optional)</label>
              <textarea name="notes" class="form-control" rows="2" placeholder="Optional note"></textarea>
            </div>
            <button class="btn btn-primary" type="submit">Open Shift</button>
          </form>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <div class="col-12 col-xl-7">
    <div class="panel-card">
      <div class="panel-header">
        <div>
          <h3 class="panel-title">Shift History</h3>
          <p class="panel-sub">Recent cash drawer shifts.</p>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>Opened</th>
              <th>Status</th>
              <th class="text-end">Opening</th>
              <th class="text-end">Expected</th>
              <th class="text-end">Counted</th>
              <th class="text-end">Variance</th>
              <th>By</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($recentShifts)): ?>
              <tr><td colspan="7"><div class="empty-state"><div class="empty-icon"><i data-lucide="calculator" style="width:24px;height:24px;"></i></div><h6>No shifts yet</h6><p class="mb-0 small">Open a cash shift to start tracking drawer totals.</p></div></td></tr>
            <?php else: foreach ($recentShifts as $s): ?>
              <?php
                $isOpen = ($s['status'] ?? '') === 'open';
                $variance = $s['variance'];
                $varianceClass = $variance === null ? '' : (((float)$variance) < 0 ? 'text-danger' : (((float)$variance) > 0 ? 'text-success' : ''));
              ?>
              <tr>
                <td style="white-space:nowrap;font-size:13px;">
                  <div class="fw-semibold"><?= esc(date('M j, Y', strtotime($s['opened_at']))) ?></div>
                  <div class="text-muted small"><?= esc(date('g:i A', strtotime($s['opened_at']))) ?><?= !empty($s['closed_at']) ? ' - ' . esc(date('g:i A', strtotime($s['closed_at']))) : '' ?></div>
                </td>
                <td><?= $isOpen ? '<span class="badge-soft badge-soft-success">Open</span>' : '<span class="badge-soft badge-soft-secondary">Closed</span>' ?></td>
                <td class="text-end" style="font-variant-numeric:tabular-nums;"><?= peso($s['opening_cash']) ?></td>
                <td class="text-end" style="font-variant-numeric:tabular-nums;"><?= $s['expected_cash'] !== null ? peso($s['expected_cash']) : '<span class="text-muted">—</span>' ?></td>
                <td class="text-end" style="font-variant-numeric:tabular-nums;"><?= $s['counted_cash'] !== null ? peso($s['counted_cash']) : '<span class="text-muted">—</span>' ?></td>
                <td class="text-end fw-semibold <?= $varianceClass ?>" style="font-variant-numeric:tabular-nums;">
                  <?= $variance !== null ? (($variance > 0 ? '+' : '') . peso($variance)) : '<span class="text-muted">—</span>' ?>
                </td>
                <td class="small text-muted"><?= esc($s['opened_by_name'] ?? '—') ?></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
