<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<style>
.pos-wrap { display:grid; grid-template-columns: 1.6fr 1fr; gap: 20px; align-items:start; }
.pos-products { min-width:0; }
.pos-cart { position:sticky; top: 92px; }
.pos-cat-bar { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:16px; }
.pos-cat-btn { border:1px solid var(--line); background:var(--surface); color:var(--ink); padding:8px 14px; border-radius:999px; font-size:13px; font-weight:700; cursor:pointer; transition:all .15s ease; }
.pos-cat-btn:hover { border-color:#D8C8C5; background:var(--surface-alt); }
.pos-cat-btn.active { background:var(--brand-primary); color:#fff; border-color:var(--brand-primary); }
.pos-grid { display:grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap:14px; }
.pos-item { border:1px solid var(--line); background:var(--surface); border-radius:14px; padding:12px; cursor:pointer; transition:all .15s ease; text-align:left; width:100%; color:var(--ink); }
.pos-item:hover { border-color:#E2C9C5; transform:translateY(-1px); box-shadow:var(--shadow); }
.pos-item .pos-item-img { width:100%; aspect-ratio: 1.2 / 1; object-fit:cover; border-radius:10px; background:var(--surface-alt); margin-bottom:10px; display:block; }
.pos-item .pos-item-ph { width:100%; aspect-ratio:1.2/1; border-radius:10px; background:var(--surface-alt); color:var(--ink-muted); display:flex; align-items:center; justify-content:center; margin-bottom:10px; }
.pos-item .name { font-weight:700; font-size:14px; color:var(--ink); line-height:1.3; margin-bottom:4px; min-height:36px; }
.pos-item .price { font-weight:800; color:var(--brand-primary); font-size:15px; font-variant-numeric: tabular-nums; }
.pos-item .cat { font-size:11px; color:var(--ink-muted); margin-top:4px; }
.cart-card { background:var(--surface); border:1px solid var(--line); border-radius:16px; box-shadow:var(--shadow); overflow:hidden; color:var(--ink); }
.cart-header { padding:16px 18px; border-bottom:1px solid var(--line); display:flex; align-items:center; justify-content:space-between; gap:10px; background:transparent; }
.cart-header h3 { margin:0; font-size:16px; font-weight:800; color:var(--ink); }
.cart-items { max-height: 320px; overflow:auto; padding: 8px 14px; background:transparent; }
.cart-empty { padding:28px 16px; text-align:center; color:var(--ink-muted); font-size:14px; }
.cart-line { display:grid; grid-template-columns: 1fr auto; gap:10px; padding:12px 0; border-bottom:1px dashed var(--line); align-items:center; }
.cart-line:last-child { border-bottom:none; }
.cart-line .l-name { font-weight:700; font-size:14px; line-height:1.2; color:var(--ink); }
.cart-line .l-price { font-size:12px; color:var(--ink-muted); }
.qty-ctrl { display:inline-flex; align-items:center; gap:6px; background:var(--surface-alt); border:1px solid var(--line); border-radius:10px; padding:3px; }
.qty-ctrl button { width:28px; height:28px; border:none; background:var(--surface); border-radius:8px; font-weight:700; color:var(--ink); line-height:1; }
.qty-ctrl .qty { min-width:22px; text-align:center; font-weight:700; font-size:13px; color:var(--ink); }
.cart-summary { padding:16px 18px; border-top:1px solid var(--line); background:var(--surface-alt); }
.sum-row { display:flex; justify-content:space-between; gap:12px; margin-bottom:8px; font-size:14px; color:var(--ink); }
.sum-row.total { font-size:20px; font-weight:800; color:var(--ink); margin-top:10px; padding-top:10px; border-top:1px solid var(--line); margin-bottom:0; }
.pay-section { padding:16px 18px; border-top:1px solid var(--line); background:transparent; }
.pay-methods { display:grid; grid-template-columns: repeat(3,1fr); gap:8px; margin-bottom:12px; }
.pay-method-btn { border:1px solid var(--line); background:var(--surface); border-radius:10px; padding:10px 8px; font-weight:700; font-size:13px; color:var(--ink); }
.pay-method-btn.active { background:var(--brand-primary-soft); border-color:#E3B9B3; color:var(--brand-primary); }
.order-type { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:12px; }
.order-type .btn { font-weight:700; }
.pos-item.is-soldout { opacity: .62; filter: grayscale(.2); }
.pos-item.is-soldout:hover { transform: none; box-shadow: var(--shadow); }
@media (max-width: 1399.98px) { .pos-grid { grid-template-columns: repeat(3, minmax(0,1fr)); } }
@media (max-width: 1199.98px) { .pos-wrap { grid-template-columns: 1fr; } .pos-cart { position:static; } }
@media (max-width: 767.98px) { .pos-grid { grid-template-columns: repeat(2, minmax(0,1fr)); } }
@media (max-width: 420px) { .pos-grid { grid-template-columns: 1fr; } }
</style>

<?php if (empty($openShift)): ?>
    <div class="alert alert-warning d-flex align-items-center justify-content-between gap-3 mb-3" role="alert">
        <div>
            <strong>No open cash shift.</strong>
            <span class="small">You can still record sales, but opening a shift is recommended for end-of-day cash reconciliation.</span>
        </div>
        <a class="btn btn-sm btn-outline-dark" href="<?= site_url('cash-shifts') ?>">Open Shift</a>
    </div>
<?php endif; ?>

<div class="pos-wrap">
    <div class="pos-products">
        <div class="panel-card mb-3">
            <div class="panel-body py-3">
                <div class="d-flex gap-2 flex-wrap align-items-center justify-content-between">
                    <div class="pos-cat-bar mb-0" id="posCatBar">
                        <button type="button" class="pos-cat-btn active" data-category="all">All</button>
                        <?php foreach ($categories as $cat): ?>
                            <button type="button" class="pos-cat-btn" data-category="<?= esc($cat['id']) ?>"><?= esc($cat['name']) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <div style="min-width:240px; flex:1; max-width:340px;">
                        <input type="text" id="posSearch" class="form-control" placeholder="Search dishes...">
                    </div>
                </div>
            </div>
        </div>

        <div class="pos-grid" id="posGrid">
            <?php foreach ($products as $p): 
                $pid = (int) $p['id'];
                $ms = $menuStatus[$pid] ?? null;
                $soldOut = $ms && !empty($ms['is_sold_out']);
                $hidden = $ms && empty($ms['is_available']);
            ?>
                <button type="button" class="pos-item <?= ($soldOut || $hidden) ? 'is-soldout' : '' ?>"
                    data-id="<?= esc($p['id']) ?>"
                    data-name="<?= esc($p['name'], 'attr') ?>"
                    data-price="<?= esc($p['price']) ?>"
                    data-category-id="<?= esc((string) ($p['category_id'] ?? '')) ?>"
                    data-category-name="<?= esc($p['category_name'] ?? 'Uncategorized', 'attr') ?>"
                    data-soldout="<?= $soldOut ? '1' : '0' ?>"
                    data-unavailable="<?= $hidden ? '1' : '0' ?>"
                    <?= ($soldOut || $hidden) ? 'aria-disabled="true"' : '' ?>>
                    <?php if (! empty($p['image_path'])): ?>
                        <img class="pos-item-img" src="<?= base_url($p['image_path']) ?>" alt="<?= esc($p['name'], 'attr') ?>">
                    <?php else: ?>
                        <div class="pos-item-ph"><i data-lucide="utensils" style="width:28px;height:28px;"></i></div>
                    <?php endif; ?>
                    <div class="name"><?= esc($p['name']) ?></div>
                    <div class="price"><?= peso($p['price']) ?></div>
                    <div class="cat"><?= esc($p['category_name'] ?? 'Uncategorized') ?></div>
                    <?php if ($soldOut): ?><div class="badge-soft badge-soft-danger mt-2">Sold out</div>
                    <?php elseif ($hidden): ?><div class="badge-soft badge-soft-secondary mt-2">Unavailable</div><?php endif; ?>
                </button>
            <?php endforeach; ?>
        </div>
        <?php if (empty($products)): ?>
            <div class="panel-card mt-3">
                <div class="empty-state">
                    <div class="empty-icon"><i data-lucide="utensils" style="width:24px;height:24px;"></i></div>
                    <h6>No active products</h6>
                    <p class="mb-2 small">Add products first so you can sell them here.</p>
                    <a href="<?= site_url('products') ?>" class="btn btn-sm btn-primary">Go to Products</a>
                </div>
            </div>
        <?php endif; ?>
        <div id="posNoMatch" class="panel-card mt-3" style="display:none;">
            <div class="empty-state py-4"><h6 class="mb-1">No matching products</h6><p class="mb-0 small">Try a different search or category.</p></div>
        </div>
    </div>

    <div class="pos-cart">
        <div class="cart-card">
            <div class="cart-header">
                <div>
                    <h3>Current Order</h3>
                    <div class="small text-muted" id="cartCountLabel">0 items</div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <button type="button" class="btn btn-sm btn-outline-warning" id="syncQueueBtn" style="display:none;">Sync (<span id="queueCount">0</span>)</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="clearCartBtn">Clear</button>
                </div>
            </div>
            <div id="queueNotice" class="alert alert-warning py-2 px-3 small mb-0 mx-3 mt-2" style="display:none;"></div>

            <div class="cart-items" id="cartItems">
                <div class="cart-empty" id="cartEmpty">No items yet. Tap a product to add it.</div>
            </div>

            <div class="cart-summary">
                <div class="sum-row"><span class="text-muted">Subtotal</span><span id="sumSubtotal">₱0.00</span></div>
                <div class="sum-row total"><span>Total</span><span id="sumTotal">₱0.00</span></div>
            </div>

            <div class="pay-section">
                <label class="form-label fw-semibold small mb-2">Order type</label>
                <div class="order-type">
                    <input type="radio" class="btn-check" name="order_type" id="orderDineIn" value="dine_in" checked>
                    <label class="btn btn-outline-secondary" for="orderDineIn">Dine-in</label>
                    <input type="radio" class="btn-check" name="order_type" id="orderTakeout" value="takeout">
                    <label class="btn btn-outline-secondary" for="orderTakeout">Takeout</label>
                </div>

                <label class="form-label fw-semibold small mb-2">Payment method</label>
                <div class="pay-methods" id="payMethods">
                    <button type="button" class="pay-method-btn active" data-method="cash">Cash</button>
                    <button type="button" class="pay-method-btn" data-method="gcash">GCash</button>
                    <button type="button" class="pay-method-btn" data-method="utang">Credit</button>
                </div>

                <div id="cashFields">
                    <label class="form-label fw-semibold small mb-1">Cash received</label>
                    <input type="number" step="0.01" min="0" class="form-control mb-2" id="cashAmount" placeholder="0.00">
                    <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Change</span><span class="fw-bold" id="changeDisplay">₱0.00</span></div>
                </div>
                <div id="gcashFields" style="display:none;">
                    <label class="form-label fw-semibold small mb-1">GCash amount</label>
                    <input type="number" step="0.01" min="0" class="form-control mb-2" id="gcashAmount" placeholder="0.00">
                    <label class="form-label fw-semibold small mb-1">GCash reference no. (optional)</label>
                    <input type="text" class="form-control mb-2" id="gcashRef" placeholder="Reference number">
                </div>
                <div id="utangFields" style="display:none;">
                    <label class="form-label fw-semibold small mb-1">Customer (required for credit)</label>
                    <select class="form-select mb-2" id="customerId">
                        <option value="">Select customer...</option>
                        <?php foreach ($customers as $c): ?>
                            <option value="<?= esc($c['id']) ?>"><?= esc($c['name']) ?><?= $c['phone'] ? ' (' . esc($c['phone']) . ')' : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="small text-muted mb-2">Full amount will be charged as credit. Partial credit can be added in a later phase.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small mb-1">Remarks (optional)</label>
                    <input type="text" class="form-control" id="remarks" placeholder="Note for this sale">
                </div>

                <div id="posError" class="alert alert-danger py-2 px-3 small" style="display:none;"></div>

                <button type="button" class="btn btn-primary w-100 py-3 fw-bold" id="completeSaleBtn">
                    Complete Sale
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function() {
  const products = <?= json_encode(array_map(function($p) {
    return [
      'id' => (int)$p['id'],
      'name' => $p['name'],
      'price' => (float)$p['price'],
      'category_id' => $p['category_id'] ? (int)$p['category_id'] : null,
      'category_name' => $p['category_name'] ?? 'Uncategorized',
      'image_path' => $p['image_path'] ?? null,
    ];
  }, $products), JSON_UNESCAPED_UNICODE) ?>;

  let cart = []; // {product_id, name, price, qty}
  let activeCategory = 'all';
  let paymentMethod = 'cash';

  const grid = document.getElementById('posGrid');
  const search = document.getElementById('posSearch');
  const cartItems = document.getElementById('cartItems');
  const cartEmpty = document.getElementById('cartEmpty');
  const sumSubtotal = document.getElementById('sumSubtotal');
  const sumTotal = document.getElementById('sumTotal');
  const changeDisplay = document.getElementById('changeDisplay');
  const cashAmount = document.getElementById('cashAmount');
  const gcashAmount = document.getElementById('gcashAmount');
  const posError = document.getElementById('posError');
  const cartCountLabel = document.getElementById('cartCountLabel');

  function peso(n) { return '₱' + Number(n).toFixed(2); }
  function subtotal() { return cart.reduce((s, i) => s + (i.price * i.qty), 0); }

  function renderCart() {
    cartItems.querySelectorAll('.cart-line').forEach(el => el.remove());
    cartEmpty.style.display = cart.length ? 'none' : 'block';
    cart.forEach(item => {
      const row = document.createElement('div');
      row.className = 'cart-line';
      row.innerHTML = `
        <div>
          <div class="l-name"></div>
          <div class="l-price"></div>
        </div>
        <div class="qty-ctrl">
          <button type="button" data-act="dec" aria-label="Decrease">-</button>
          <span class="qty"></span>
          <button type="button" data-act="inc" aria-label="Increase">+</button>
        </div>`;
      row.querySelector('.l-name').textContent = item.name;
      row.querySelector('.l-price').textContent = peso(item.price) + ' each';
      row.querySelector('.qty').textContent = item.qty;
      row.querySelector('[data-act="dec"]').addEventListener('click', () => updateQty(item.product_id, -1));
      row.querySelector('[data-act="inc"]').addEventListener('click', () => updateQty(item.product_id, 1));
      cartItems.appendChild(row);
    });
    const sub = subtotal();
    sumSubtotal.textContent = peso(sub);
    sumTotal.textContent = peso(sub);
    const count = cart.reduce((s,i)=>s+i.qty,0);
    cartCountLabel.textContent = count + (count === 1 ? ' item' : ' items');
    syncPaymentFields();
  }

  function syncPaymentFields() {
    const total = subtotal();
    document.getElementById('cashFields').style.display = paymentMethod === 'cash' ? 'block' : 'none';
    document.getElementById('gcashFields').style.display = paymentMethod === 'gcash' ? 'block' : 'none';
    document.getElementById('utangFields').style.display = paymentMethod === 'utang' ? 'block' : 'none';
    if (paymentMethod === 'cash') {
      const cash = parseFloat(cashAmount.value || '0');
      const change = Math.max(0, cash - total);
      changeDisplay.textContent = peso(change);
    }
    if (paymentMethod === 'gcash' && !gcashAmount.value) {
      gcashAmount.value = total > 0 ? total.toFixed(2) : '';
    }
  }

  function addToCart(productId) {
    const p = products.find(x => x.id === productId);
    if (!p) return;
    const btn = grid.querySelector('.pos-item[data-id="' + productId + '"]');
    if (btn && (btn.dataset.soldout === '1' || btn.dataset.unavailable === '1')) {
      showError(btn.dataset.soldout === '1' ? (p.name + ' is sold out for today.') : (p.name + ' is not available on today\'s menu.'));
      return;
    }
    const existing = cart.find(x => x.product_id === productId);
    if (existing) existing.qty += 1;
    else cart.push({product_id: p.id, name: p.name, price: p.price, qty: 1});
    renderCart();
  }

  function updateQty(productId, delta) {
    const item = cart.find(x => x.product_id === productId);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) cart = cart.filter(x => x.product_id !== productId);
    renderCart();
  }

  function filterProducts() {
    const q = (search.value || '').toLowerCase().trim();
    let visible = 0;
    grid.querySelectorAll('.pos-item').forEach(btn => {
      const name = (btn.dataset.name || '').toLowerCase();
      const cat = btn.dataset.categoryId || '';
      const matchCat = activeCategory === 'all' || cat === String(activeCategory);
      const matchQ = !q || name.includes(q);
      const show = matchCat && matchQ;
      btn.style.display = show ? '' : 'none';
      if (show) visible++;
    });
    document.getElementById('posNoMatch').style.display = (visible === 0 && grid.children.length > 0) ? 'block' : 'none';
  }

  // Product clicks
  grid.querySelectorAll('.pos-item').forEach(btn => {
    btn.addEventListener('click', () => addToCart(parseInt(btn.dataset.id, 10)));
  });

  // Category filter
  document.querySelectorAll('.pos-cat-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.pos-cat-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      activeCategory = btn.dataset.category;
      filterProducts();
    });
  });

  search.addEventListener('input', filterProducts);
  cashAmount.addEventListener('input', syncPaymentFields);

  // Payment method
  document.querySelectorAll('.pay-method-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.pay-method-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      paymentMethod = btn.dataset.method;
      syncPaymentFields();
    });
  });

  document.getElementById('clearCartBtn').addEventListener('click', () => { cart = []; renderCart(); posError.style.display='none'; });

  function showError(msg) { posError.textContent = msg; posError.style.display = 'block'; }
  function clearError() { posError.style.display = 'none'; }

  // --- Offline queue / sync (local queue architecture) ---
  const QUEUE_KEY = 'sp_pos_queue_v1';
  function loadQueue(){ try { return JSON.parse(localStorage.getItem(QUEUE_KEY) || '[]'); } catch(e){ return []; } }
  function saveQueue(q){ localStorage.setItem(QUEUE_KEY, JSON.stringify(q)); updateQueueUI(); }
  function updateQueueUI(){
    const q = loadQueue();
    const btn = document.getElementById('syncQueueBtn');
    const count = document.getElementById('queueCount');
    const notice = document.getElementById('queueNotice');
    count.textContent = q.length;
    btn.style.display = q.length ? 'inline-flex' : 'none';
    if (q.length) {
      notice.style.display = 'block';
      notice.textContent = q.length + ' sale(s) queued offline. They will sync when connection is available.';
    } else {
      notice.style.display = 'none';
      notice.textContent = '';
    }
  }
  function uuidLike(){
    return 'c_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2,10);
  }
  async function postSale(payload){
    const res = await fetch('<?= site_url('pos/checkout') ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '<?= csrf_hash() ?>',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify(payload)
    });
    let data = {};
    try { data = await res.json(); } catch(e) { data = {success:false, message:'Invalid server response.'}; }
    return { ok: res.ok, status: res.status, data };
  }
  async function syncQueue(){
    const q = loadQueue();
    if (!q.length) return { synced:0, remaining:0 };
    if (!navigator.onLine) { showError('You are offline. Connect to the internet to sync.'); return { synced:0, remaining:q.length }; }
    const btn = document.getElementById('syncQueueBtn');
    btn.disabled = true; btn.textContent = 'Syncing...';
    let synced = 0;
    const remaining = [];
    for (const item of q) {
      try {
        const r = await postSale(item.payload);
        if (r.ok && r.data.success) { synced++; }
        else if (r.status === 422) { /* invalid sale - drop it but report */ synced++; console.warn('Dropped invalid queued sale', r.data); }
        else { remaining.push(item); }
      } catch(e) { remaining.push(item); }
    }
    saveQueue(remaining);
    btn.disabled = false; btn.innerHTML = 'Sync (<span id="queueCount">'+remaining.length+'</span>)';
    updateQueueUI();
    if (synced > 0 && remaining.length === 0) {
      clearError();
      alert('Queued sales synced successfully ('+synced+').');
      window.location.href = '<?= site_url('sales') ?>';
    } else if (synced > 0) {
      showError('Synced '+synced+' sale(s), but '+remaining.length+' still pending.');
    } else if (remaining.length > 0) {
      showError('Could not sync queued sales yet. Will retry when online.');
    }
    return { synced, remaining: remaining.length };
  }

  document.getElementById('syncQueueBtn').addEventListener('click', syncQueue);
  window.addEventListener('online', () => { if (loadQueue().length) syncQueue(); });

  document.getElementById('completeSaleBtn').addEventListener('click', async () => {
    clearError();
    if (cart.length === 0) { showError('Cart is empty.'); return; }
    const total = subtotal();
    const orderType = document.querySelector('input[name="order_type"]:checked').value;
    const payments = [];

    if (paymentMethod === 'cash') {
      const cash = parseFloat(cashAmount.value || '0');
      if (cash < total) { showError('Cash received is less than total.'); return; }
      payments.push({method:'cash', amount: cash});
    } else if (paymentMethod === 'gcash') {
      const amt = parseFloat(gcashAmount.value || '0');
      if (amt < total) { showError('GCash amount is less than total.'); return; }
      payments.push({method:'gcash', amount: amt, reference_no: document.getElementById('gcashRef').value || null});
    } else if (paymentMethod === 'utang') {
      const customerId = document.getElementById('customerId').value;
      if (!customerId) { showError('Select a customer for credit.'); return; }
      payments.push({method:'utang', amount: total});
    }

    const payload = {
      client_sale_id: uuidLike(),
      order_type: orderType,
      customer_id: document.getElementById('customerId').value || null,
      remarks: document.getElementById('remarks').value || null,
      items: cart.map(i => ({product_id: i.product_id, quantity: i.qty})),
      payments: payments
    };

    const btn = document.getElementById('completeSaleBtn');
    btn.disabled = true;
    btn.textContent = 'Processing...';

    if (!navigator.onLine) {
      const q = loadQueue(); q.push({ queued_at: new Date().toISOString(), payload }); saveQueue(q);
      cart = []; renderCart();
      btn.disabled = false; btn.textContent = 'Complete Sale';
      alert('No connection. Sale saved to offline queue and will sync when online.');
      return;
    }

    try {
      const r = await postSale(payload);
      if (!r.ok || !r.data.success) {
        // If it's a validation/business error, don't queue.
        if (r.status === 422 || r.status === 400) {
          showError(r.data.message || 'Failed to complete sale.');
          btn.disabled = false; btn.textContent = 'Complete Sale';
          return;
        }
        // Server/CSRF/network-ish failure: queue for retry.
        if (r.status === 403) { showError('Session/CSRF expired. Please refresh the page before syncing.'); btn.disabled=false; btn.textContent='Complete Sale'; return; }
        throw new Error('Server error');
      }
      window.location.href = r.data.redirect;
    } catch (e) {
      // Network/server error -> queue locally
      const q = loadQueue(); q.push({ queued_at: new Date().toISOString(), payload }); saveQueue(q);
      cart = []; renderCart();
      btn.disabled = false; btn.textContent = 'Complete Sale';
      alert('Network/server error. Sale saved to offline queue and will sync when connection is available.');
    }
  });

  updateQueueUI();
  if (navigator.onLine && loadQueue().length) { syncQueue(); }
  renderCart();
})();
</script>
<?= $this->endSection() ?>