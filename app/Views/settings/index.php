<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-12 col-xl-7">
        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Store Profile</h3>
                    <p class="panel-sub">This information appears on receipts and reports.</p>
                </div>
            </div>
            <div class="panel-body">
                <form action="<?= site_url('settings/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Store name <span class="text-danger">*</span></label>
                        <input type="text" name="store_name" class="form-control" required maxlength="150"
                               value="<?= esc(old('store_name', (string) ($settings['store_name'] ?? 'Bulacania Carinderia'))) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Address</label>
                        <input type="text" name="store_address" class="form-control" maxlength="255"
                               value="<?= esc(old('store_address', (string) ($settings['store_address'] ?? ''))) ?>" placeholder="e.g. Poblacion, Bulacan">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact number</label>
                            <input type="text" name="store_contact" class="form-control" maxlength="100"
                                   value="<?= esc(old('store_contact', (string) ($settings['store_contact'] ?? ''))) ?>" placeholder="e.g. 09XX XXX XXXX">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Currency <span class="text-danger">*</span></label>
                            <input type="text" name="currency" class="form-control" maxlength="10"
                                   value="<?= esc(old('currency', (string) ($settings['currency'] ?? 'PHP'))) ?>" readonly>
                            <div class="form-text">Fixed to Philippine Peso (PHP) for v1.</div>
                        </div>
                    </div>
                    <div class="mt-3 mb-4">
                        <label class="form-label fw-semibold">Receipt footer message</label>
                        <input type="text" name="receipt_footer" class="form-control" maxlength="255"
                               value="<?= esc(old('receipt_footer', (string) ($settings['receipt_footer'] ?? 'Thank you! Please come again.'))) ?>" placeholder="Thank you! Please come again.">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <span class="d-inline-flex align-items-center gap-2">
                                <i data-lucide="save" style="width:16px;height:16px;"></i> Save settings
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5">
        <div class="panel-card mb-4">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Brand Assets</h3>
                    <p class="panel-sub">Logos used across the system.</p>
                </div>
            </div>
            <div class="panel-body">
                <div class="mb-3">
                    <div class="small fw-semibold mb-2" style="color:var(--ink-muted);">Product logo (ServePoint wordmark)</div>
                    <div class="p-3 border rounded-3 bg-white d-flex align-items-center justify-content-center" style="min-height:120px;">
                        <img src="<?= esc(brand_logo_url()) ?>" alt="ServePoint logo" style="max-width:100%; max-height:110px; height:auto;">
                    </div>
                </div>
                <div>
                    <div class="small fw-semibold mb-2" style="color:var(--ink-muted);">Brand mark (compact icon)</div>
                    <div class="p-3 border rounded-3 bg-white d-flex align-items-center justify-content-center" style="min-height:100px; max-width:180px;">
                        <img src="<?= esc(brand_mark_url()) ?>" alt="Bulacania mark" style="max-width:100%; max-height:90px; height:auto;">
                    </div>
                </div>
                <p class="small text-muted mt-3 mb-0">
                    Files are served from <code>public/assets/brand/</code>. Replace these files to update branding system-wide.
                </p>
            </div>
        </div>

        <div class="panel-card mb-4">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Public Menu & QR</h3>
                    <p class="panel-sub">Customer-facing menu board and reservation link.</p>
                </div>
            </div>
            <div class="panel-body">
                <div class="mb-2 small text-muted">Public menu URL</div>
                <div class="d-flex gap-2 mb-3">
                    <input type="text" class="form-control form-control-sm" id="publicMenuUrl" readonly value="<?= esc(site_url('menu-board')) ?>">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="copyMenuUrlBtn">Copy</button>
                </div>
                <div class="mb-2 small text-muted">Reservation URL</div>
                <div class="d-flex gap-2 mb-3">
                    <input type="text" class="form-control form-control-sm" readonly value="<?= esc(site_url('reserve')) ?>">
                    <a class="btn btn-sm btn-outline-secondary" href="<?= esc(site_url('reserve')) ?>" target="_blank">Open</a>
                </div>
                <div class="text-center p-3 border rounded-3 bg-white">
                    <div id="qrcode" class="d-inline-block"></div>
                    <div class="small text-muted mt-2">Scan to open today's menu</div>
                </div>
            </div>
        </div>

        <div class="panel-card mb-4">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">Backup</h3>
                    <p class="panel-sub">Download a database backup (SQL).</p>
                </div>
            </div>
            <div class="panel-body">
                <p class="small text-muted">Downloads a MySQL dump of the current database. Store it safely.</p>
                <a class="btn btn-outline-primary" href="<?= site_url('settings/backup') ?>"><span class="d-inline-flex align-items-center gap-2"><i data-lucide="download" style="width:16px;height:16px;"></i> Download backup</span></a>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title">System</h3>
                    <p class="panel-sub">Environment details.</p>
                </div>
            </div>
            <div class="panel-body">
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr><td class="text-muted">Application</td><td class="fw-semibold">Bulacania ServePoint</td></tr>
                        <tr><td class="text-muted">Version</td><td class="fw-semibold">v0.5 (Phase 5)</td></tr>
                        <tr><td class="text-muted">Timezone</td><td class="fw-semibold"><?= esc(app_timezone()) ?></td></tr>
                        <tr><td class="text-muted">Currency</td><td class="fw-semibold">PHP (₱)</td></tr>
                        <tr><td class="text-muted">Environment</td><td class="fw-semibold"><?= esc(ENVIRONMENT) ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function(){
  var el = document.getElementById('qrcode');
  if (el && window.QRCode) {
    new QRCode(el, { text: <?= json_encode(site_url('menu-board')) ?>, width: 180, height: 180 });
  }
  var btn = document.getElementById('copyMenuUrlBtn');
  var inp = document.getElementById('publicMenuUrl');
  if (btn && inp) btn.addEventListener('click', async function(){
    try { await navigator.clipboard.writeText(inp.value); btn.textContent='Copied!'; setTimeout(()=>btn.textContent='Copy',1200); }
    catch(e){ inp.select(); document.execCommand('copy'); btn.textContent='Copied!'; setTimeout(()=>btn.textContent='Copy',1200); }
  });
})();
</script>
<?= $this->endSection() ?>
