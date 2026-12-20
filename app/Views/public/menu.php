<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc(setting('store.name', 'Bulacania Carinderia')) ?> - Today's Menu</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{font-family:'Source Sans 3',sans-serif;background:#FBF9F7;color:#2C2A29;}
    .hero{background:linear-gradient(160deg,#2A1E1B 0%,#7A3028 100%);color:#fff;padding:32px 20px;text-align:center;}
    .hero img{max-width:220px;height:auto;filter:drop-shadow(0 6px 14px rgba(0,0,0,.2));}
    .menu-card{background:#fff;border:1px solid #E7E2DD;border-radius:16px;box-shadow:0 4px 14px rgba(44,42,41,.05);overflow:hidden;}
    .menu-item{display:flex;justify-content:space-between;gap:16px;padding:14px 18px;border-bottom:1px solid #EFEAE6;align-items:center;}
    .menu-item:last-child{border-bottom:none;}
    .name{font-weight:700;font-size:16px;}
    .cat{font-size:12px;color:#6F6B67;}
    .price{font-weight:800;color:#A63A2B;font-size:18px;white-space:nowrap;}
    .sold{color:#999;text-decoration:line-through;}
    .badge-sold{background:#FDEAE8;color:#C0392B;border-radius:999px;padding:4px 10px;font-size:12px;font-weight:700;}
  </style>
</head>
<body>
  <div class="hero">
    <img src="<?= esc(brand_logo_url()) ?>" alt="Bulacania ServePoint">
    <div style="margin-top:14px;font-size:13px;letter-spacing:.12em;text-transform:uppercase;color:#F0CFA8;font-weight:700;">Today's Menu</div>
    <h1 style="font-size:32px;font-weight:800;margin:8px 0 4px;"><?= esc(setting('store.name', 'Bulacania Carinderia')) ?></h1>
    <div style="color:#E8DDD7;"><?= esc(date('l, F j, Y')) ?></div>
  </div>
  <div class="container" style="max-width:760px; padding:28px 16px 40px;">
    <div class="menu-card">
      <?php if (!$menu): ?>
        <div class="p-4 text-center text-muted">
          <h5 class="mb-2">Menu not posted yet</h5>
          <p class="mb-0">Please check back later for today's dishes.</p>
        </div>
      <?php elseif (empty($items)): ?>
        <div class="p-4 text-center text-muted">
          <h5 class="mb-2">No dishes available</h5>
          <p class="mb-0">Please check back soon.</p>
        </div>
      <?php else: foreach ($items as $it): $soldOut = !empty($it['is_sold_out_effective']); ?>
        <div class="menu-item">
          <div>
            <div class="name <?= $soldOut ? 'sold' : '' ?>"><?= esc($it['product_name']) ?></div>
            <div class="cat"><?= esc($it['category_name'] ?? 'Ulam') ?><?php if ($soldOut): ?> · <span class="badge-sold">Sold out</span><?php endif; ?></div>
          </div>
          <div class="price <?= $soldOut ? 'sold' : '' ?>"><?= peso($it['price']) ?></div>
        </div>
      <?php endforeach; endif; ?>
    </div>

    <div class="text-center mt-4">
      <a class="btn btn-lg" style="background:#A63A2B;color:#fff;font-weight:700;border-radius:10px;padding:12px 28px;" href="<?= esc(site_url('reserve')) ?>">Reserve Food</a>
      <div class="small text-muted mt-3"><?= esc(setting('store.address', '')) ?> <?= setting('store.contact') ? ' · ' . esc(setting('store.contact')) : '' ?></div>
      <div class="small text-muted mt-1">Powered by Bulacania ServePoint</div>
    </div>
  </div>
</body>
</html>
