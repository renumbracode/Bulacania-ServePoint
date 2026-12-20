<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', static function () {
    return redirect()->to(site_url(session()->get('is_logged_in') ? 'dashboard' : 'login'));
});

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');
$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->post('forgot-password', 'AuthController::sendResetLink');
$routes->get('reset-password/(:segment)', 'AuthController::resetPassword/$1');
$routes->post('reset-password', 'AuthController::handleResetPassword');

// Public (no auth) - QR menu / reservations
$routes->get('menu-board', 'PublicController::menu');
$routes->get('reserve', 'PublicController::reserve');
$routes->post('reserve', 'PublicController::submitReservation');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Categories & Products (owner/manager)
    $routes->get('categories', 'CategoryController::index', ['filter' => 'role:owner,manager']);
    $routes->post('categories', 'CategoryController::store', ['filter' => 'role:owner,manager']);
    $routes->post('categories/(:num)/update', 'CategoryController::update/$1', ['filter' => 'role:owner,manager']);
    $routes->post('categories/(:num)/delete', 'CategoryController::delete/$1', ['filter' => 'role:owner,manager']);

    $routes->get('products', 'ProductController::index', ['filter' => 'role:owner,manager']);
    $routes->post('products', 'ProductController::store', ['filter' => 'role:owner,manager']);
    $routes->post('products/(:num)/update', 'ProductController::update/$1', ['filter' => 'role:owner,manager']);
    $routes->post('products/(:num)/delete', 'ProductController::delete/$1', ['filter' => 'role:owner,manager']);

    // POS
    $routes->get('pos', 'PosController::index');
    $routes->post('pos/checkout', 'PosController::checkout');

    // Sales history
    $routes->get('sales', 'SalesController::index');
    $routes->get('sales/(:num)', 'SalesController::show/$1');
    $routes->get('sales/(:num)/receipt', 'SalesController::receipt/$1');
    $routes->post('sales/(:num)/void', 'SalesController::void/$1', ['filter' => 'role:owner,manager']);

    // Inventory / Ingredients
    $routes->get('ingredients', 'IngredientController::index', ['filter' => 'role:owner,manager']);
    $routes->post('ingredients', 'IngredientController::store', ['filter' => 'role:owner,manager']);
    $routes->post('ingredients/(:num)/update', 'IngredientController::update/$1', ['filter' => 'role:owner,manager']);
    $routes->post('ingredients/(:num)/adjust', 'IngredientController::adjust/$1', ['filter' => 'role:owner,manager']);
    $routes->post('units', 'IngredientController::storeUnit', ['filter' => 'role:owner,manager']);
    $routes->get('stock-movements', 'IngredientController::movements', ['filter' => 'role:owner,manager']);

    // Suppliers & Purchases
    $routes->get('suppliers', 'SupplierController::index', ['filter' => 'role:owner,manager']);
    $routes->post('suppliers', 'SupplierController::store', ['filter' => 'role:owner,manager']);
    $routes->post('suppliers/(:num)/update', 'SupplierController::update/$1', ['filter' => 'role:owner,manager']);

    $routes->get('purchases', 'PurchaseController::index', ['filter' => 'role:owner,manager']);
    $routes->get('purchases/create', 'PurchaseController::create', ['filter' => 'role:owner,manager']);
    $routes->post('purchases', 'PurchaseController::store', ['filter' => 'role:owner,manager']);
    $routes->get('purchases/(:num)', 'PurchaseController::show/$1', ['filter' => 'role:owner,manager']);

    // Recipes
    $routes->get('recipes', 'RecipeController::index', ['filter' => 'role:owner,manager']);
    $routes->get('recipes/(:num)/edit', 'RecipeController::edit/$1', ['filter' => 'role:owner,manager']);
    $routes->post('recipes/(:num)/save', 'RecipeController::save/$1', ['filter' => 'role:owner,manager']);

    // Customers / Utang
    $routes->get('customers', 'CustomerController::index');
    $routes->post('customers', 'CustomerController::store', ['filter' => 'role:owner,manager']);
    $routes->post('customers/(:num)/update', 'CustomerController::update/$1', ['filter' => 'role:owner,manager']);
    $routes->get('customers/(:num)', 'CustomerController::show/$1');
    $routes->post('customers/(:num)/payments', 'CustomerController::recordPayment/$1');

    // Daily Menu (Phase 3)
    $routes->get('menu', 'MenuController::index', ['filter' => 'role:owner,manager']);
    $routes->post('menu', 'MenuController::store', ['filter' => 'role:owner,manager']);
    $routes->get('menu/(:num)/edit', 'MenuController::edit/$1', ['filter' => 'role:owner,manager']);
    $routes->post('menu/(:num)/update', 'MenuController::update/$1', ['filter' => 'role:owner,manager']);
    $routes->post('menu/(:num)/items', 'MenuController::saveItems/$1', ['filter' => 'role:owner,manager']);
    $routes->post('menu/(:num)/duplicate', 'MenuController::duplicate/$1', ['filter' => 'role:owner,manager']);
    $routes->post('menu/(:num)/items/(:num)/toggle-soldout', 'MenuController::toggleSoldOut/$1/$2', ['filter' => 'role:owner,manager']);

    // Social Media / Facebook (Phase 3)
    $routes->get('social', 'SocialController::index', ['filter' => 'role:owner,manager']);
    $routes->post('social/account', 'SocialController::saveAccount', ['filter' => 'role:owner,manager']);
    $routes->post('social/generate/(:num)', 'SocialController::generate/$1', ['filter' => 'role:owner,manager']);
    $routes->get('social/posts/(:num)', 'SocialController::showPost/$1', ['filter' => 'role:owner,manager']);
    $routes->post('social/posts/(:num)/publish', 'SocialController::publish/$1', ['filter' => 'role:owner,manager']);
    $routes->get('social/posts/(:num)/download', 'SocialController::downloadPoster/$1', ['filter' => 'role:owner,manager']);

    // Finance (Phase 4)
    $routes->get('finance', 'FinanceController::index', ['filter' => 'role:owner,manager']);
    $routes->post('finance/cash', 'FinanceController::storeCash', ['filter' => 'role:owner,manager']);
    $routes->post('finance/gcash', 'FinanceController::storeGcash', ['filter' => 'role:owner,manager']);

    // Cash shifts (drawer open/close)
    $routes->get('cash-shifts', 'CashShiftController::index', ['filter' => 'role:owner,manager']);
    $routes->post('cash-shifts/open', 'CashShiftController::open', ['filter' => 'role:owner,manager']);
    $routes->post('cash-shifts/(:num)/close', 'CashShiftController::close/$1', ['filter' => 'role:owner,manager']);

    // Expenses (Phase 4)
    $routes->get('expenses', 'ExpenseController::index', ['filter' => 'role:owner,manager']);
    $routes->post('expenses', 'ExpenseController::store', ['filter' => 'role:owner,manager']);

    // Employees (Phase 4)
    $routes->get('employees', 'EmployeeController::index', ['filter' => 'role:owner,manager']);
    $routes->post('employees', 'EmployeeController::store', ['filter' => 'role:owner,manager']);
    $routes->post('employees/(:num)/update', 'EmployeeController::update/$1', ['filter' => 'role:owner,manager']);
    $routes->post('employees/(:num)/salary', 'EmployeeController::storeSalary/$1', ['filter' => 'role:owner,manager']);

    // Reports (Phase 4)
    $routes->get('reports', 'ReportController::index', ['filter' => 'role:owner,manager']);
    $routes->get('reports/export-sales', 'ReportController::exportSales', ['filter' => 'role:owner,manager']);
    $routes->get('reports/export-expenses', 'ReportController::exportExpenses', ['filter' => 'role:owner,manager']);

    // Activity logs
    $routes->get('activity-logs', 'ActivityLogController::index', ['filter' => 'role:owner']);

    // User management (admin/owner)
    $routes->get('users', 'UserController::index', ['filter' => 'role:owner']);
    $routes->post('users', 'UserController::store', ['filter' => 'role:owner']);
    $routes->post('users/(:num)/toggle', 'UserController::toggleStatus/$1', ['filter' => 'role:owner']);
    $routes->post('users/(:num)/reset-password', 'UserController::resetPassword/$1', ['filter' => 'role:owner']);

    // Reservations (Phase 5)
    $routes->get('reservations', 'ReservationController::index', ['filter' => 'role:owner,manager']);
    $routes->post('reservations/(:num)/status', 'ReservationController::updateStatus/$1', ['filter' => 'role:owner,manager']);

    // Backup (Phase 5)
    $routes->get('settings/backup', 'SettingsController::backup', ['filter' => 'role:owner']);

    // Settings
    $routes->get('settings', 'SettingsController::index', ['filter' => 'role:owner,manager']);
    $routes->post('settings/store', 'SettingsController::saveStore', ['filter' => 'role:owner,manager']);

    // Account
    $routes->get('change-password', 'AuthController::changePassword');
    $routes->post('change-password', 'AuthController::updatePassword');
});
