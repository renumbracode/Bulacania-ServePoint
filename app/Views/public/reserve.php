<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reserve Food - <?= esc(setting('store.name', 'Bulacania Carinderia')) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{font-family:'Source Sans 3',sans-serif;background:#FBF9F7;color:#2C2A29;}
    .hero{background:linear-gradient(160deg,#2A1E1B 0%,#7A3028 100%);color:#fff;padding:28px 20px;text-align:center;}
    .cardx{background:#fff;border:1px solid #E7E2DD;border-radius:16px;box-shadow:0 4px 14px rgba(44,42,41,.05);}
  </style>
</head>
<body>
  <div class="hero">
    <div style="font-size:13px;letter-spacing:.12em;text-transform:uppercase;color:#F0CFA8;font-weight:700;">Bulacania ServePoint</div>
    <h1 style="font-size:30px;font-weight:800;margin:8px 0 4px;">Food Reservation</h1>
    <div style="color:#E8DDD7;">Reserve your ulam in advance.</div>
  </div>
  <div class="container" style="max-width:760px; padding:28px 16px 40px;">
    <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
    <div class="cardx p-4 p-md-5">
      <form action="<?= site_url('reserve') ?>" method="post">
        <?= csrf_field() ?>
        <div style="display:none;"><label>Website</label><input type="text" name="website" autocomplete="off" tabindex="-1"></div>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label fw-semibold">Your name *</label><input name="customer_name" class="form-control" required value="<?= esc(old('customer_name')) ?>"></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Phone number</label><input name="phone" class="form-control" value="<?= esc(old('phone')) ?>"></div>
          <div class="col-md-4"><label class="form-label fw-semibold">Reservation date *</label><input type="date" name="reservation_date" class="form-control" required min="<?= date('Y-m-d') ?>" value="<?= esc(old('reservation_date', date('Y-m-d'))) ?>"></div>
          <div class="col-md-4"><label class="form-label fw-semibold">Time</label><input type="time" name="reservation_time" class="form-control" value="<?= esc(old('reservation_time')) ?>"></div>
          <div class="col-md-4"><label class="form-label fw-semibold">Party size</label><input type="number" min="1" name="party_size" class="form-control" value="<?= esc(old('party_size', '1')) ?>"></div>
          <div class="col-12"><label class="form-label fw-semibold">What would you like to reserve?</label><textarea name="items_note" class="form-control" rows="4" placeholder="e.g. 2 Chicken Adobo, 3 Rice, 1 Sinigang"><?= esc(old('items_note')) ?></textarea></div>
        </div>
        <div class="d-flex gap-2 mt-4 flex-wrap">
          <button class="btn btn-lg" style="background:#A63A2B;color:#fff;font-weight:700;" type="submit">Submit Reservation</button>
          <a class="btn btn-lg btn-outline-secondary" href="<?= esc(site_url('menu-board')) ?>">View Today's Menu</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
