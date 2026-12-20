<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt <?= esc($sale['sale_number']) ?></title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color:#222; margin:0; padding:16px; font-size:13px; }
        .receipt { max-width: 320px; margin: 0 auto; }
        .center { text-align:center; }
        .muted { color:#666; }
        .line { border-top:1px dashed #999; margin:10px 0; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:4px 0; vertical-align:top; }
        th { font-size:11px; color:#666; text-align:left; border-bottom:1px solid #ddd; }
        .right { text-align:right; }
        .qty { text-align:center; width:40px; }
        .total-row { font-size:16px; font-weight:700; }
        .brand { height:48px; width:auto; margin-bottom:6px; }
        .small { font-size:11px; }
        .actions { max-width:320px; margin:0 auto 12px; text-align:center; }
        .actions button { padding:8px 14px; font-size:13px; }
        @media print { .actions { display:none; } body { padding:0; } }
    </style>
</head>
<body>
    <div class="actions">
        <button onclick="window.print()">Print</button>
    </div>
    <div class="receipt">
        <div class="center">
            <img src="<?= esc(brand_mark_url()) ?>" alt="Logo" class="brand">
            <div style="font-weight:700; font-size:16px;"><?= esc(store_name()) ?></div>
            <div class="muted small"><?= esc(setting('store_address', '')) ?></div>
            <div class="muted small"><?= esc(setting('store_contact', '')) ?></div>
        </div>
        <div class="line"></div>
        <div class="small">
            <div><strong>Sale #:</strong> <?= esc($sale['sale_number']) ?></div>
            <div><strong>Date:</strong> <?= esc(date('M j, Y g:i A', strtotime($sale['created_at']))) ?></div>
            <div><strong>Cashier:</strong> <?= esc($sale['cashier_name'] ?? '—') ?></div>
            <div><strong>Type:</strong> <?= esc($sale['order_type'] === 'dine_in' ? 'Dine-in' : 'Takeout') ?></div>
            <?php if (!empty($sale['customer_name'])): ?><div><strong>Customer:</strong> <?= esc($sale['customer_name']) ?></div><?php endif; ?>
        </div>
        <div class="line"></div>
        <table>
            <thead><tr><th>Item</th><th class="qty">Qty</th><th class="right">Amt</th></tr></thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= esc($item['product_name']) ?><div class="muted small"><?= peso($item['unit_price']) ?></div></td>
                    <td class="qty"><?= rtrim(rtrim(number_format((float)$item['quantity'], 2), '0'), '.') ?></td>
                    <td class="right"><?= peso($item['line_total']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="line"></div>
        <table>
            <tr><td class="muted">Subtotal</td><td class="right"><?= peso($sale['subtotal']) ?></td></tr>
            <?php if ((float)$sale['discount_amount'] > 0): ?>
            <tr><td class="muted">Discount</td><td class="right">-<?= peso($sale['discount_amount']) ?></td></tr>
            <?php endif; ?>
            <tr class="total-row"><td>Total</td><td class="right"><?= peso($sale['total_amount']) ?></td></tr>
            <?php foreach ($payments as $p): ?>
            <?php
                $displayAmount = (float) $p['amount'];
                $label = $p['method'] === 'utang' ? 'CREDIT' : strtoupper($p['method']);
                if ($p['method'] === 'cash' && (float) $sale['change_amount'] > 0) {
                    $displayAmount = $displayAmount + (float) $sale['change_amount'];
                    $label = 'CASH TENDERED';
                }
            ?>
            <tr><td class="muted"><?= esc($label) ?><?= $p['reference_no'] ? ' ('.esc($p['reference_no']).')' : '' ?></td><td class="right"><?= peso($displayAmount) ?></td></tr>
            <?php endforeach; ?>
            <?php if ((float)$sale['change_amount'] > 0): ?>
            <tr><td class="muted">Change</td><td class="right"><?= peso($sale['change_amount']) ?></td></tr>
            <?php endif; ?>
        </table>
        <div class="line"></div>
        <?php if (($sale['status'] ?? '') === 'voided'): ?>
            <div class="center" style="font-weight:700;color:#b00020;margin-bottom:6px;">*** VOIDED SALE ***</div>
            <?php if (!empty($sale['void_reason'])): ?>
                <div class="center small muted" style="margin-bottom:6px;">Reason: <?= esc($sale['void_reason']) ?></div>
            <?php endif; ?>
        <?php endif; ?>
        <div class="center small muted"><?= esc(setting('receipt_footer', 'Thank you! Please come again.')) ?></div>
    </div>
</body>
</html>
