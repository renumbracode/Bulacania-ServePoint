<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-3 mb-4 flex-wrap">
    <div>
        <a href="<?= site_url('sales') ?>" class="text-decoration-none small" style="color:var(--ink-muted);">&larr; Back to Sales History</a>
    </div>
    <div class="page-actions">
        <a href="<?= site_url('sales/' . $sale['id'] . '/receipt?print=1') ?>" target="_blank" class="btn btn-outline-secondary">
            <span class="d-inline-flex align-items-center gap-2"><i data-lucide="printer" style="width:16px;height:16px;"></i> Print receipt</span>
        </a>
        <a href="<?= site_url('pos') ?>" class="btn btn-primary">
            <span class="d-inline-flex align-items-center gap-2"><i data-lucide="plus" style="width:16px;height:16px;"></i> New sale</span>
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-7 col-xl-6">
        <div class="panel-card">
            <div class="panel-body p-4 p-md-5">
                <div class="text-center mb-4 pb-3" style="border-bottom:1px dashed var(--line);">
                    <img src="<?= esc(brand_mark_url()) ?>" alt="Bulacania" style="height:52px;width:auto;margin-bottom:10px;">
                    <div class="fw-bold" style="font-size:18px;"><?= esc(store_name()) ?></div>
                    <div class="small text-muted"><?= esc(setting('store_address', '')) ?></div>
                    <div class="small text-muted"><?= esc(setting('store_contact', '')) ?></div>
                </div>

                <div class="row g-2 small mb-3">
                    <div class="col-6"><span class="text-muted">Sale #:</span> <span class="fw-semibold"><?= esc($sale['sale_number']) ?></span></div>
                    <div class="col-6 text-end"><span class="text-muted">Date:</span> <?= esc(date('M j, Y g:i A', strtotime($sale['created_at']))) ?></div>
                    <div class="col-6"><span class="text-muted">Cashier:</span> <?= esc($sale['cashier_name'] ?? '—') ?></div>
                    <div class="col-6 text-end"><span class="text-muted">Type:</span> <?= esc($sale['order_type'] === 'dine_in' ? 'Dine-in' : 'Takeout') ?></div>
                    <?php if (!empty($sale['customer_name'])): ?>
                        <div class="col-12"><span class="text-muted">Customer:</span> <?= esc($sale['customer_name']) ?></div>
                    <?php endif; ?>
                </div>

                <table class="table table-sm mb-3">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= esc($item['product_name']) ?></td>
                            <td class="text-center" style="font-variant-numeric: tabular-nums;"><?= rtrim(rtrim(number_format((float)$item['quantity'], 2), '0'), '.') ?></td>
                            <td class="text-end" style="font-variant-numeric: tabular-nums;"><?= peso($item['unit_price']) ?></td>
                            <td class="text-end fw-semibold" style="font-variant-numeric: tabular-nums;"><?= peso($item['line_total']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div style="border-top:1px dashed var(--line); padding-top:12px;">
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Subtotal</span><span><?= peso($sale['subtotal']) ?></span></div>
                    <?php if ((float)$sale['discount_amount'] > 0): ?>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Discount</span><span>-<?= peso($sale['discount_amount']) ?></span></div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between mb-2 fw-bold" style="font-size:18px;"><span>Total</span><span><?= peso($sale['total_amount']) ?></span></div>

                    <?php foreach ($payments as $p): ?>
                        <?php
                            $displayAmount = (float) $p['amount'];
                            $label = $p['method'] === 'utang' ? 'CREDIT' : strtoupper($p['method']);
                            // For cash payments, show tendered (applied + change) when change exists.
                            if ($p['method'] === 'cash' && (float) $sale['change_amount'] > 0) {
                                $displayAmount = $displayAmount + (float) $sale['change_amount'];
                                $label = 'CASH TENDERED';
                            }
                        ?>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted"><?= esc($label) ?><?= $p['reference_no'] ? ' (Ref: ' . esc($p['reference_no']) . ')' : '' ?></span>
                            <span><?= peso($displayAmount) ?></span>
                        </div>
                    <?php endforeach; ?>

                    <?php if ((float)$sale['change_amount'] > 0): ?>
                    <div class="d-flex justify-content-between small mb-1"><span class="text-muted">Change</span><span class="fw-semibold"><?= peso($sale['change_amount']) ?></span></div>
                    <?php endif; ?>
                </div>

                <div class="text-center mt-4 pt-3" style="border-top:1px dashed var(--line);">
                    <div class="small text-muted"><?= esc(setting('receipt_footer', 'Thank you! Please come again.')) ?></div>
                    <div class="mt-2">
                        <?php if ($sale['status'] === 'completed'): ?>
                            <span class="badge-soft badge-soft-success">Completed</span>
                        <?php else: ?>
                            <span class="badge-soft badge-soft-danger">Voided</span>
                        <?php endif; ?>
                        <span class="badge-soft badge-soft-secondary ms-1"><?= esc(ucfirst($sale['payment_status'])) ?></span>
                    </div>
                    <?php if (!empty($sale['void_reason'])): ?>
                        <div class="small text-danger mt-2">Void reason: <?= esc($sale['void_reason']) ?></div>
                    <?php endif; ?>
                </div>

                <?php if (($sale['status'] ?? '') === 'completed' && in_array(session('role_slug'), ['owner','manager'], true)): ?>
                    <div class="mt-4 pt-3" style="border-top:1px solid var(--line);">
                        <details>
                            <summary class="btn btn-sm btn-outline-danger">Void this sale</summary>
                            <div class="mt-3">
                                <div class="small text-muted mb-2">Voiding will mark the sale as voided, reverse credit balance (if any), and restore recipe-based ingredient deductions. This cannot be undone.</div>
                                <form action="<?= site_url('sales/' . $sale['id'] . '/void') ?>" method="post" onsubmit="return confirm('Void this sale? This cannot be undone.');">
                                    <?= csrf_field() ?>
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Reason <span class="text-danger">*</span></label>
                                        <input type="text" name="reason" class="form-control form-control-sm" maxlength="255" required placeholder="e.g. Wrong order / duplicate transaction">
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-danger">Confirm Void</button>
                                </form>
                            </div>
                        </details>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
