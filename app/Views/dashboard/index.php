<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="dashboard-page">
    <div class="dashboard-hero mb-4">
        <div class="dashboard-hero-main">
            <p class="dashboard-kicker">Operations Overview</p>
            <h2 class="dashboard-title">Good day, <?= esc(session('name')) ?>.</h2>
            <p class="dashboard-subtitle">Here’s what’s happening in your carinderia today.</p>
            <div class="dashboard-summary-strip">
                <span class="summary-pill"><i data-lucide="shopping-bag" style="width:13px;height:13px;"></i><span>Orders today</span><strong><?= esc((string)($todayTxns ?? 0)) ?></strong></span>
                <span class="summary-pill"><i data-lucide="receipt" style="width:13px;height:13px;"></i><span>Avg ticket</span><strong><?= peso($avgTicket ?? 0) ?></strong></span>
                <span class="summary-pill summary-pill-success"><i data-lucide="banknote" style="width:13px;height:13px;"></i><span>Cash</span><strong><?= peso($paymentBreakdown['cash'] ?? 0) ?></strong></span>
                <span class="summary-pill summary-pill-warning"><i data-lucide="smartphone" style="width:13px;height:13px;"></i><span>GCash</span><strong><?= peso($paymentBreakdown['gcash'] ?? 0) ?></strong></span>
                <span class="summary-pill summary-pill-danger"><i data-lucide="notebook-pen" style="width:13px;height:13px;"></i><span>Credit</span><strong><?= peso($paymentBreakdown['utang'] ?? 0) ?></strong></span>
            </div>
        </div>
        <div class="dashboard-hero-actions">
            <div class="dashboard-date-chip">
                <i data-lucide="calendar-days" style="width:14px;height:14px;"></i>
                <span><?= esc(date('l, M j, Y')) ?></span>
            </div>
            <a href="<?= site_url('pos') ?>" class="btn btn-primary dashboard-cta">
                <i data-lucide="shopping-cart" style="width:16px;height:16px;"></i>
                <span>Open POS</span>
            </a>
        </div>
    </div>

    <div class="row g-3 g-xl-4 mb-4 metric-grid">
        <?php foreach ($metrics as $index => $metric): ?>
            <?php $tone = (string)($metric['tone'] ?? 'secondary'); ?>
            <div class="col-6 col-xl-3">
                <div class="metric-card tone-<?= esc($tone) ?>">
                    <div class="metric-top">
                        <div class="metric-meta">
                            <p class="metric-label"><?= esc($metric['label']) ?></p>
                            <div class="metric-value"><?= esc($metric['value']) ?></div>
                        </div>
                        <div class="metric-icon">
                            <i data-lucide="<?= esc($metric['icon']) ?>" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                    <div class="metric-bottom">
                        <p class="metric-note"><?= esc($metric['note']) ?></p>
                        <span class="metric-indicator"></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-7">
            <div class="panel-card panel-card-elevated h-100">
                <div class="panel-header">
                    <div>
                        <p class="panel-eyebrow">Transactions</p>
                        <h3 class="panel-title">Recent Sales</h3>
                        <p class="panel-sub">Latest completed transactions from the POS.</p>
                    </div>
                    <a href="<?= site_url('sales') ?>" class="btn btn-sm btn-outline-secondary">View all</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 dashboard-table">
                        <thead>
                            <tr>
                                <th>Sale #</th>
                                <th>Time</th>
                                <th>Cashier</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentSales)): ?>
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <div class="empty-icon"><i data-lucide="shopping-bag" style="width:24px;height:24px;"></i></div>
                                            <h6>No sales yet</h6>
                                            <p class="mb-0 small">Your recent POS transactions will appear here.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: foreach ($recentSales as $s): ?>
                                <tr>
                                    <td><div class="fw-semibold" style="color:var(--ink);"><?= esc($s['sale_number']) ?></div></td>
                                    <td class="text-muted small" style="white-space:nowrap;"><?= esc(date('M j, g:i A', strtotime($s['created_at']))) ?></td>
                                    <td><?= esc($s['cashier_name'] ?? '—') ?></td>
                                    <td>
                                        <?php $ps = $s['payment_status']; $cls = $ps === 'paid' ? 'badge-soft-success' : ($ps === 'partial' ? 'badge-soft-warning' : 'badge-soft-danger'); ?>
                                        <span class="badge-soft <?= $cls ?>"><?= esc(ucfirst($ps)) ?></span>
                                    </td>
                                    <td class="text-end fw-semibold" style="font-variant-numeric: tabular-nums; color:var(--ink);"><?= peso($s['total_amount']) ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="panel-card panel-card-elevated mb-4">
                <div class="panel-header">
                    <div>
                        <p class="panel-eyebrow">Menu Performance</p>
                        <h3 class="panel-title">Top Selling Items Today</h3>
                        <p class="panel-sub">Best performers from completed sales today.</p>
                    </div>
                    <span class="panel-count-pill"><?= count($topItemsToday ?? []) ?> items</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 dashboard-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="text-end">Qty Sold</th>
                                <th class="text-end">Sales</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($topItemsToday)): ?>
                                <tr><td colspan="3" class="text-muted small p-4">No completed sales yet today.</td></tr>
                            <?php else: foreach ($topItemsToday as $i => $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="rank-badge"><?= (int)$i + 1 ?></span>
                                            <span class="fw-semibold" style="color:var(--ink);"><?= esc($item['product_name']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-end" style="font-variant-numeric: tabular-nums;"><?= esc(rtrim(rtrim(number_format((float)$item['qty_sold'], 2, '.', ''), '0'), '.')) ?></td>
                                    <td class="text-end fw-semibold" style="font-variant-numeric: tabular-nums; color:var(--brand-primary);"><?= peso($item['sales_amount']) ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel-card panel-card-elevated panel-card-alert mb-4">
                <div class="panel-header">
                    <div>
                        <p class="panel-eyebrow panel-eyebrow-danger">Inventory Watch</p>
                        <h3 class="panel-title">Low Stock Alerts</h3>
                        <p class="panel-sub">Ingredients that need restocking.</p>
                    </div>
                    <a href="<?= site_url('ingredients') ?>" class="btn btn-sm btn-outline-secondary">Manage</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 dashboard-table">
                        <thead>
                            <tr>
                                <th>Ingredient</th>
                                <th class="text-end">On hand</th>
                                <th class="text-end">Reorder at</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($lowStockIngredients)): ?>
                                <tr><td colspan="3" class="p-4"><div class="empty-inline"><span class="empty-inline-icon"><i data-lucide="check-circle-2" style="width:16px;height:16px;"></i></span><span class="text-muted small">No low-stock ingredients. Everything looks good.</span></div></td></tr>
                            <?php else: foreach ($lowStockIngredients as $ing): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="stock-alert-dot"></span>
                                            <span class="fw-semibold" style="color:var(--ink); font-size:13px;"><?= esc($ing['name']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <span class="badge-soft badge-soft-danger"><?= esc(rtrim(rtrim(number_format((float)$ing['current_stock'], 2, '.', ''), '0'), '.')) ?> <?= esc($ing['unit_abbr'] ?? '') ?></span>
                                    </td>
                                    <td class="text-end text-muted small"><?= esc(rtrim(rtrim(number_format((float)$ing['reorder_level'], 2, '.', ''), '0'), '.')) ?> <?= esc($ing['unit_abbr'] ?? '') ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel-card panel-card-elevated panel-card-quicklinks mb-4">
                <div class="panel-header">
                    <div>
                        <p class="panel-eyebrow">Quick Access</p>
                        <h3 class="panel-title">Quick Links</h3>
                        <p class="panel-sub">Common actions for daily operations.</p>
                    </div>
                </div>
                <div class="panel-body d-flex flex-column gap-3">
                    <a class="quick-link" href="<?= site_url('pos') ?>">
                        <div class="ql-icon"><i data-lucide="shopping-cart" style="width:18px;height:18px;"></i></div>
                        <div class="ql-copy">
                            <p class="ql-title">Open POS</p>
                            <p class="ql-sub">Record a sale and print a receipt.</p>
                        </div>
                        <i data-lucide="arrow-up-right" class="ql-arrow" style="width:16px;height:16px;"></i>
                    </a>
                    <a class="quick-link" href="<?= site_url('products') ?>">
                        <div class="ql-icon"><i data-lucide="utensils" style="width:18px;height:18px;"></i></div>
                        <div class="ql-copy">
                            <p class="ql-title">Products & Dishes</p>
                            <p class="ql-sub">Add or update items sold in your carinderia.</p>
                        </div>
                        <i data-lucide="arrow-up-right" class="ql-arrow" style="width:16px;height:16px;"></i>
                    </a>
                    <a class="quick-link" href="<?= site_url('categories') ?>">
                        <div class="ql-icon"><i data-lucide="tags" style="width:18px;height:18px;"></i></div>
                        <div class="ql-copy">
                            <p class="ql-title">Categories</p>
                            <p class="ql-sub">Organize Ulam, Rice, Drinks, and more.</p>
                        </div>
                        <i data-lucide="arrow-up-right" class="ql-arrow" style="width:16px;height:16px;"></i>
                    </a>
                    <a class="quick-link" href="<?= site_url('settings') ?>">
                        <div class="ql-icon"><i data-lucide="settings" style="width:18px;height:18px;"></i></div>
                        <div class="ql-copy">
                            <p class="ql-title">Store Settings</p>
                            <p class="ql-sub">Update store details and receipt info.</p>
                        </div>
                        <i data-lucide="arrow-up-right" class="ql-arrow" style="width:16px;height:16px;"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>
