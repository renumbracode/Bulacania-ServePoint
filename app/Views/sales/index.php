<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="panel-card">
    <div class="panel-header">
        <div>
            <h3 class="panel-title">Transactions</h3>
            <p class="panel-sub"><?= count($sales) ?> record(s) shown (latest 100)</p>
        </div>
        <form class="d-flex gap-2 flex-wrap" method="get" action="<?= site_url('sales') ?>">
            <input type="text" name="q" class="form-control form-control-sm" style="min-width:200px;" placeholder="Search sale # / customer / cashier" value="<?= esc($q) ?>">
            <input type="date" name="date" class="form-control form-control-sm" value="<?= esc($date) ?>">
            <select name="status" class="form-select form-select-sm">
                <option value="">All statuses</option>
                <option value="completed" <?= $status==='completed'?'selected':'' ?>>Completed</option>
                <option value="voided" <?= $status==='voided'?'selected':'' ?>>Voided</option>
            </select>
            <button class="btn btn-sm btn-outline-primary" type="submit">Filter</button>
            <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('sales') ?>">Reset</a>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Sale #</th>
                    <th>Date & Time</th>
                    <th>Cashier</th>
                    <th>Type</th>
                    <th>Payment</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($sales)): ?>
                <tr><td colspan="8"><div class="empty-state"><div class="empty-icon"><i data-lucide="receipt-text" style="width:24px;height:24px;"></i></div><h6>No sales yet</h6><p class="mb-0 small">Completed POS transactions will appear here.</p></div></td></tr>
            <?php else: foreach ($sales as $s): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($s['sale_number']) ?></td>
                    <td style="white-space:nowrap; font-size:13px; color:var(--ink-muted);"><?= esc(date('M j, Y g:i A', strtotime($s['created_at']))) ?></td>
                    <td><?= esc($s['cashier_name'] ?? '—') ?></td>
                    <td><span class="badge-soft badge-soft-secondary"><?= esc($s['order_type'] === 'dine_in' ? 'Dine-in' : 'Takeout') ?></span></td>
                    <td>
                        <?php
                        $ps = $s['payment_status'];
                        $cls = $ps === 'paid' ? 'badge-soft-success' : ($ps === 'partial' ? 'badge-soft-warning' : ($ps === 'unpaid' ? 'badge-soft-danger' : 'badge-soft-secondary'));
                        ?>
                        <span class="badge-soft <?= $cls ?>"><?= esc(ucfirst($ps)) ?></span>
                    </td>
                    <td class="text-end fw-semibold" style="font-variant-numeric: tabular-nums;"><?= peso($s['total_amount']) ?></td>
                    <td>
                        <?php if ($s['status'] === 'completed'): ?>
                            <span class="badge-soft badge-soft-success">Completed</span>
                        <?php else: ?>
                            <span class="badge-soft badge-soft-danger">Voided</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end" style="white-space:nowrap;">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('sales/' . $s['id']) ?>">View</a>
                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('sales/' . $s['id'] . '/receipt?print=1') ?>" target="_blank">Print</a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
