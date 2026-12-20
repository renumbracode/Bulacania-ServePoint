<?php
$uri = service('uri');
$path = trim((string) $uri->getPath(), '/');
$path = preg_replace('#^Bulacania-ServePoint/public/?#i', '', $path);
$path = trim($path, '/');
$segment1 = explode('/', $path)[0] ?? '';

function nav_active(string $key, string $segment1, string $path): string {
    if ($key === 'dashboard' && ($segment1 === 'dashboard' || $path === '' )) return 'active';
    return $segment1 === $key ? 'active' : '';
}

$storeName = store_name();
$userName  = (string) session('name');
$roleName  = (string) session('role_name');
$initial   = strtoupper(mb_substr($userName !== '' ? $userName : 'U', 0, 1));
$pageTitle = $pageTitle ?? ($title ?? 'Bulacania ServePoint');
$pageSubtitle = $pageSubtitle ?? null;

$navItems = [
    ['section' => 'Main'],
    ['key' => 'dashboard',  'label' => 'Overview',        'icon' => 'layout-dashboard', 'url' => site_url('dashboard'), 'roles' => ['owner','manager','cashier']],
    ['key' => 'pos',        'label' => 'POS',             'icon' => 'shopping-cart',    'url' => site_url('pos'),       'roles' => ['owner','manager','cashier']],
    ['key' => 'sales',      'label' => 'Sales History',   'icon' => 'receipt-text',     'url' => site_url('sales'),     'roles' => ['owner','manager','cashier']],
    ['section' => 'Inventory'],
    ['key' => 'products',   'label' => 'Products',        'icon' => 'utensils',         'url' => site_url('products'),  'roles' => ['owner','manager']],
    ['key' => 'categories', 'label' => 'Categories',      'icon' => 'tags',             'url' => site_url('categories'),'roles' => ['owner','manager']],
    ['key' => 'ingredients','label' => 'Ingredients',     'icon' => 'package',          'url' => site_url('ingredients'),'roles' => ['owner','manager']],
    ['key' => 'purchases',  'label' => 'Purchases',       'icon' => 'truck',            'url' => site_url('purchases'), 'roles' => ['owner','manager']],
    ['key' => 'recipes',    'label' => 'Recipes',         'icon' => 'chef-hat',         'url' => site_url('recipes'),   'roles' => ['owner','manager']],
    ['key' => 'suppliers',  'label' => 'Suppliers',       'icon' => 'store',            'url' => site_url('suppliers'), 'roles' => ['owner','manager']],
    ['key' => 'stock-movements','label'=>'Stock Movements','icon'=>'arrow-left-right', 'url' => site_url('stock-movements'),'roles' => ['owner','manager']],
    ['section' => 'Customers & Finance'],
    ['key' => 'customers',  'label' => 'Credit / Customers','icon' => 'notebook-pen',    'url' => site_url('customers'), 'roles' => ['owner','manager','cashier']],
    ['key' => 'finance',    'label' => 'GCash & Cash',    'icon' => 'wallet',           'url' => site_url('finance'),  'roles' => ['owner','manager']],
    ['key' => 'cash-shifts','label' => 'Cash Shifts',     'icon' => 'calculator',       'url' => site_url('cash-shifts'),'roles' => ['owner','manager']],
    ['section' => 'Operations'],
    ['key' => 'menu',       'label' => 'Menu Management', 'icon' => 'utensils-crossed', 'url' => site_url('menu'),   'roles' => ['owner','manager']],
    ['key' => 'reservations','label' => 'Reservations',    'icon' => 'calendar-check',   'url' => site_url('reservations'),'roles' => ['owner','manager']],
    ['key' => 'social',     'label' => 'Social Media',    'icon' => 'megaphone',        'url' => site_url('social'), 'roles' => ['owner','manager']],
    ['key' => 'expenses',   'label' => 'Expenses & Bills','icon' => 'receipt',          'url' => site_url('expenses'),'roles' => ['owner','manager']],
    ['key' => 'employees',  'label' => 'Employees',       'icon' => 'users',            'url' => site_url('employees'),'roles' => ['owner','manager']],
    ['section' => 'System'],
    ['key' => 'reports',    'label' => 'Reports',         'icon' => 'chart-column',     'url' => site_url('reports'),  'roles' => ['owner','manager']],
    ['key' => 'users',      'label' => 'Users',           'icon' => 'users',            'url' => site_url('users'),    'roles' => ['owner']],
    ['key' => 'activity',   'label' => 'Activity Logs',   'icon' => 'scroll-text',      'url' => site_url('activity-logs'), 'roles' => ['owner']],
    ['key' => 'settings',   'label' => 'Settings',        'icon' => 'settings',         'url' => site_url('settings'), 'roles' => ['owner','manager']],
];
$currentRole = (string) session('role_slug');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Bulacania ServePoint') ?> | Bulacania ServePoint</title>
    <script>
      (function () {
        try {
          var saved = localStorage.getItem('bsp_theme');
          var theme = (saved === 'dark' || saved === 'light')
            ? saved
            : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
          document.documentElement.setAttribute('data-theme', theme);
          document.documentElement.setAttribute('data-bs-theme', theme);
        } catch (e) {
          document.documentElement.setAttribute('data-theme', 'light');
          document.documentElement.setAttribute('data-bs-theme', 'light');
        }
      })();
    </script>
    <link rel="icon" type="image/png" href="<?= esc(brand_mark_url()) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css?v=6') ?>" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="appSidebar">
        <a class="sidebar-brand" href="<?= site_url('dashboard') ?>">
            <img src="<?= esc(brand_mark_url()) ?>" alt="Bulacania logo" class="brand-mark">
            <div>
                <p class="brand-name">Bulacania</p>
                <span class="brand-sub">ServePoint</span>
            </div>
        </a>

        <nav class="sidebar-nav">
            <?php foreach ($navItems as $item): ?>
                <?php if (isset($item['section'])): ?>
                    <div class="nav-section-label"><?= esc($item['section']) ?></div>
                    <?php continue; ?>
                <?php endif; ?>
                <?php if (! in_array($currentRole, $item['roles'], true)) continue; ?>
                <?php $isSoon = ! empty($item['soon']); ?>
                <a class="nav-link <?= nav_active($item['key'], $segment1, $path) ?> <?= $isSoon ? 'is-soon' : '' ?>"
                   href="<?= esc($item['url']) ?>"
                   <?= $isSoon ? 'aria-disabled="true" tabindex="-1" title="Coming in a later phase"' : '' ?>>
                    <i data-lucide="<?= esc($item['icon']) ?>" class="nav-icon"></i>
                    <span><?= esc($item['label']) ?></span>
                    <?php if ($isSoon): ?><span class="nav-badge">Soon</span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="avatar"><?= esc($initial) ?></div>
                <div style="min-width:0;">
                    <div class="user-name text-truncate"><?= esc($userName) ?></div>
                    <div class="user-role"><?= esc($roleName) ?></div>
                </div>
            </div>
            <a class="sidebar-logout" href="<?= site_url('change-password') ?>" style="margin-bottom:6px;">
                <i data-lucide="key-round" class="nav-icon"></i>
                <span>Change password</span>
            </a>
            <a class="sidebar-logout" href="<?= site_url('logout') ?>">
                <i data-lucide="log-out" class="nav-icon"></i>
                <span>Log out</span>
            </a>
        </div>
    </aside>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="main-wrap">
        <header class="topbar">
            <div class="topbar-left">
                <button class="mobile-toggle" id="sidebarToggle" type="button" aria-label="Open menu">
                    <i data-lucide="menu" style="width:20px;height:20px;"></i>
                </button>
                <div>
                    <h1 class="topbar-title"><?= esc($pageTitle) ?></h1>
                    <?php if ($pageSubtitle): ?><p class="topbar-subtitle"><?= esc($pageSubtitle) ?></p><?php endif; ?>
                </div>
            </div>
            <div class="topbar-right">
                <button class="theme-toggle" id="themeToggle" type="button" aria-label="Switch to dark mode" title="Switch to dark mode">
                    <i data-lucide="moon" class="theme-toggle-icon" id="themeToggleIcon" style="width:16px;height:16px;"></i>
                    <span class="theme-toggle-label" id="themeToggleLabel">Dark mode</span>
                </button>
                <div class="topbar-date">
                    <i data-lucide="calendar-days" style="width:16px;height:16px;"></i>
                    <span><?= esc(date('l, F j, Y')) ?></span>
                </div>
            </div>
        </header>

        <main class="page-content">
            <?php if ($msg = session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert" data-auto-dismiss="true">
                    <?= esc($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($msg = session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= esc($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($errors = session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please check the form.</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        <?php foreach ((array) $errors as $err): ?><li><?= esc($err) ?></li><?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>

        <footer class="app-footer">
            <span>&copy; <?= date('Y') ?> <?= esc($storeName) ?>. Bulacania ServePoint.</span>
            <span>Phase 0 Foundation &middot; v0.1</span>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script src="<?= base_url('assets/js/app.js?v=2') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
