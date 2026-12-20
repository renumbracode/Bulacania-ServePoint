<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="panel-card mb-4">
  <div class="panel-body py-3">
    <form method="get" action="<?= site_url('reports') ?>" class="row g-2 align-items-end">
      <div class="col-auto"><label class="form-label small fw-semibold mb-1">From</label><input type="date" name="from" class="form-control" value="<?= esc($from) ?>"></div>
      <div class="col-auto"><label class="form-label small fw-semibold mb-1">To</label><input type="date" name="to" class="form-control" value="<?= esc($to) ?>"></div>
      <div class="col-auto"><button class="btn btn-primary" type="submit">Apply</button></div>
      <div class="col-auto"><a class="btn btn-outline-secondary" href="<?= site_url('reports/export-sales?from='.$from.'&to='.$to) ?>">Export Sales CSV</a></div>
      <div class="col-auto"><a class="btn btn-outline-secondary" href="<?= site_url('reports/export-expenses?from='.$from.'&to='.$to) ?>">Export Expenses CSV</a></div>
      <div class="col-auto"><button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button></div>
    </form>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-12 col-md-6 col-xl-3"><div class="metric-card"><p class="metric-label">Gross Sales</p><div class="metric-value"><?= peso($gross) ?></div><p class="metric-note"><?= (int)$salesCount ?> completed sale(s) · Avg <?= peso($avgTicket ?? 0) ?></p></div></div>
  <div class="col-12 col-md-6 col-xl-3"><div class="metric-card"><p class="metric-label">Net Sales</p><div class="metric-value"><?= peso($netSales ?? ($gross - $discounts)) ?></div><p class="metric-note">Gross <?= peso($gross) ?> − Discounts <?= peso($discounts) ?></p></div></div>
  <div class="col-12 col-md-6 col-xl-3"><div class="metric-card"><p class="metric-label">Expenses</p><div class="metric-value" style="color:var(--danger);"><?= peso($expenseTotal) ?></div><p class="metric-note">Purchases <?= peso($purchaseTotal) ?> · Operating <?= peso($expenseTotal) ?></p></div></div>
  <div class="col-12 col-md-6 col-xl-3"><div class="metric-card"><p class="metric-label">Estimated Profit</p><div class="metric-value" style="color:<?= $estimatedProfit>=0?'var(--success)':'var(--danger)' ?>;"><?= peso($estimatedProfit) ?></div><p class="metric-note">Gross − purchases − expenses.</p></div></div>
</div>

<div class="row g-4 mb-4">
  <div class="col-12 col-xl-8">
    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Sales Trend</h3><p class="panel-sub">Daily gross sales (completed) for the selected period.</p></div></div>
      <div class="panel-body">
        <?php if (empty($daily)): ?>
          <div class="text-muted small">No completed sales in this period.</div>
        <?php else: ?>
          <canvas id="salesTrendChart" height="110"></canvas>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-12 col-xl-4">
    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Payment Mix</h3><p class="panel-sub">By collected amount.</p></div></div>
      <div class="panel-body"><canvas id="paymentMixChart" height="220"></canvas></div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-12 col-xl-6">
    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Payment Breakdown</h3></div></div>
      <div class="panel-body">
        <div class="d-flex justify-content-between py-2 border-bottom"><span>Cash</span><span class="fw-semibold"><?= peso($methodTotals['cash']) ?></span></div>
        <div class="d-flex justify-content-between py-2 border-bottom"><span>GCash</span><span class="fw-semibold"><?= peso($methodTotals['gcash']) ?></span></div>
        <div class="d-flex justify-content-between py-2"><span>Credit</span><span class="fw-semibold"><?= peso($methodTotals['utang']) ?></span></div>
      </div>
    </div>

    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Best Selling Dishes</h3></div></div>
      <div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Dish</th><th class="text-end">Qty</th><th class="text-end">Sales</th></tr></thead><tbody>
        <?php if(empty($best)): ?><tr><td colspan="3" class="text-muted p-3">No sales in period.</td></tr><?php else: foreach($best as $b): ?>
          <tr><td><?= esc($b['product_name']) ?></td><td class="text-end"><?= rtrim(rtrim(number_format((float)$b['qty'],2),'0'),'.') ?></td><td class="text-end fw-semibold"><?= peso($b['total']) ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody></table></div>
    </div>

    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Voided / Refunded</h3></div></div>
      <div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Sale</th><th>Date</th><th class="text-end">Total</th><th>Reason</th></tr></thead><tbody>
        <?php if(empty($voids)): ?><tr><td colspan="4" class="text-muted p-3">No voided transactions in period.</td></tr><?php else: foreach($voids as $v): ?>
          <tr><td><?= esc($v['sale_number']) ?></td><td class="small"><?= esc($v['created_at']) ?></td><td class="text-end"><?= peso($v['total_amount']) ?></td><td class="small"><?= esc($v['void_reason'] ?? '') ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody></table></div>
    </div>
  </div>

  <div class="col-12 col-xl-6">
    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">Expenses by Category</h3></div></div>
      <div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Category</th><th class="text-end">Amount</th></tr></thead><tbody>
        <?php if(empty($expensesByCat)): ?><tr><td colspan="2" class="text-muted p-3">No expenses in period.</td></tr><?php else: foreach($expensesByCat as $e): ?>
          <tr><td><?= esc($e['category']) ?></td><td class="text-end fw-semibold"><?= peso($e['total']) ?></td></tr>
        <?php endforeach; endif; ?>
      </tbody></table></div>
    </div>

    <div class="panel-card mb-4">
      <div class="panel-header"><div><h3 class="panel-title">GCash Summary</h3></div></div>
      <div class="panel-body">
        <div class="d-flex justify-content-between py-2 border-bottom"><span>GCash food sales (from POS)</span><span class="fw-semibold"><?= peso($gcashSales) ?></span></div>
        <div class="d-flex justify-content-between py-2 border-bottom"><span>GCash cash-in service</span><span class="fw-semibold"><?= peso($gcashSvc['cash_in'] ?? 0) ?></span></div>
        <div class="d-flex justify-content-between py-2 border-bottom"><span>GCash cash-out service</span><span class="fw-semibold"><?= peso($gcashSvc['cash_out'] ?? 0) ?></span></div>
        <div class="d-flex justify-content-between py-2"><span>Service fees</span><span class="fw-semibold"><?= peso($gcashSvc['fees'] ?? 0) ?></span></div>
      </div>
    </div>

    <div class="panel-card">
      <div class="panel-header"><div><h3 class="panel-title">Credit Summary</h3></div></div>
      <div class="panel-body">
        <div class="d-flex justify-content-between py-2 border-bottom"><span>Outstanding credit (all active customers)</span><span class="fw-semibold" style="color:var(--danger);"><?= peso($utangOutstanding) ?></span></div>
        <div class="d-flex justify-content-between py-2"><span>Collections received (period)</span><span class="fw-semibold" style="color:var(--success);"><?= peso($collections) ?></span></div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function(){
  const daily = <?= json_encode($daily ?? [], JSON_UNESCAPED_UNICODE) ?>;
  const labels = daily.map(d => d.d);
  const totals = daily.map(d => Number(d.total));
  const ctx = document.getElementById('salesTrendChart');
  if (ctx && window.Chart) {
    new Chart(ctx, {
      type: 'line',
      data: { labels, datasets: [{ label: 'Gross Sales (PHP)', data: totals, borderColor: '#A63A2B', backgroundColor: 'rgba(166,58,43,0.10)', fill: true, tension: 0.3 }] },
      options: { responsive: true, plugins: { legend: {display:false} }, scales: { y: { beginAtZero: true } } }
    });
  }
  const pm = document.getElementById('paymentMixChart');
  if (pm && window.Chart) {
    new Chart(pm, {
      type: 'doughnut',
      data: {
        labels: ['Cash','GCash','Credit'],
        datasets: [{ data: [<?= (float)$methodTotals['cash'] ?>, <?= (float)$methodTotals['gcash'] ?>, <?= (float)$methodTotals['utang'] ?>], backgroundColor:['#A63A2B','#2E8B57','#F0A43A'] }]
      },
      options: { responsive:true, plugins:{ legend:{ position:'bottom' } } }
    });
  }
})();
</script>
<?= $this->endSection() ?>
