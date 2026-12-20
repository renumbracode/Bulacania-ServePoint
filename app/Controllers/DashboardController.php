<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\PaymentModel;
use App\Models\SaleModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $userModel     = new UserModel();
        $auditLogModel = new AuditLogModel();
        $saleModel     = new SaleModel();
        $paymentModel  = new PaymentModel();
        $db            = \Config\Database::connect();

        $today = date('Y-m-d');

        $todaySalesRow = $db->table('sales')
            ->selectSum('total_amount', 'total')
            ->selectCount('id', 'txns')
            ->where('status', 'completed')
            ->where('DATE(created_at)', $today)
            ->get()->getRowArray();

        $todaySales = (float) ($todaySalesRow['total'] ?? 0);
        $todayTxns  = (int) ($todaySalesRow['txns'] ?? 0);

        // Cash/GCash/Utang for today's completed sales (based on payments)
        $paymentRows = $db->table('payments')
            ->select('payments.method, SUM(payments.amount) as total')
            ->join('sales', 'sales.id = payments.sale_id')
            ->where('sales.status', 'completed')
            ->where('DATE(sales.created_at)', $today)
            ->groupBy('payments.method')
            ->get()->getResultArray();

        $byMethod = ['cash' => 0.0, 'gcash' => 0.0, 'utang' => 0.0];
        foreach ($paymentRows as $row) {
            $m = $row['method'];
            if (isset($byMethod[$m])) $byMethod[$m] = (float) $row['total'];
        }

        $outstanding = $db->table('customers')->selectSum('outstanding_balance', 'total')->get()->getRowArray();
        $outstandingTotal = (float) ($outstanding['total'] ?? 0);

        $recentSales = $saleModel->select('sales.sale_number, sales.total_amount, sales.payment_status, sales.status, sales.created_at, users.name as cashier_name')
            ->join('users', 'users.id = sales.user_id', 'left')
            ->orderBy('sales.created_at', 'DESC')
            ->limit(6)
            ->findAll();

        $topItemsToday = $db->table('sale_items')
            ->select('sale_items.product_name, SUM(sale_items.quantity) as qty_sold, SUM(sale_items.line_total) as sales_amount')
            ->join('sales', 'sales.id = sale_items.sale_id')
            ->where('sales.status', 'completed')
            ->where('DATE(sales.created_at)', $today)
            ->groupBy('sale_items.product_id')
            ->groupBy('sale_items.product_name')
            ->orderBy('qty_sold', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        $lowStockIngredients = $db->table('ingredients')
            ->select('ingredients.name, ingredients.current_stock, ingredients.reorder_level, units.abbreviation as unit_abbr')
            ->join('units', 'units.id = ingredients.unit_id', 'left')
            ->where('ingredients.is_active', 1)
            ->where('ingredients.reorder_level >', 0)
            ->where('ingredients.current_stock <= ingredients.reorder_level', null, false)
            ->orderBy('ingredients.current_stock', 'ASC')
            ->orderBy('ingredients.name', 'ASC')
            ->get()->getResultArray();

        $avgTicket = $todayTxns > 0 ? ($todaySales / $todayTxns) : 0;

        $data = [
            'title'                => 'Dashboard',
            'pageTitle'            => 'Overview',
            'pageSubtitle'         => 'A quick snapshot of your carinderia operations.',
            'activeUsers'          => $userModel->where('status', 'active')->countAllResults(),
            'recentLogs'           => $auditLogModel->select('audit_logs.*, users.name as user_name')
                                        ->join('users', 'users.id = audit_logs.user_id', 'left')
                                        ->orderBy('audit_logs.created_at', 'DESC')
                                        ->limit(6)
                                        ->findAll(),
            'recentSales'          => $recentSales,
            'lowStockIngredients'  => $lowStockIngredients,
            'topItemsToday'        => $topItemsToday,
            'todaySales'           => $todaySales,
            'todayTxns'            => $todayTxns,
            'avgTicket'            => $avgTicket,
            'paymentBreakdown'     => $byMethod,
            'metrics'              => [
                ['label' => "Today's Sales",      'value' => peso($todaySales),           'icon' => 'philippine-peso', 'note' => 'Completed sales today',            'tone' => 'primary'],
                ['label' => 'Cash Sales',         'value' => peso($byMethod['cash']),     'icon' => 'banknote',        'note' => 'Cash payments today',              'tone' => 'success'],
                ['label' => 'GCash Sales',        'value' => peso($byMethod['gcash']),    'icon' => 'smartphone',      'note' => 'GCash payments today',             'tone' => 'info'],
                ['label' => 'Credit',              'value' => peso($byMethod['utang']),    'icon' => 'notebook-pen',    'note' => 'Credit charged today',              'tone' => 'warning'],
                ['label' => 'Outstanding Balance','value' => peso($outstandingTotal),     'icon' => 'wallet',          'note' => 'Total customer credit balance',     'tone' => 'danger'],
                ['label' => 'Low Stock Items',    'value' => (string) count($lowStockIngredients), 'icon' => 'alert-triangle', 'note' => 'Ingredients at/below reorder level', 'tone' => (count($lowStockIngredients) > 0 ? 'danger' : 'success')],
                ['label' => 'Expenses',           'value' => '₱0.00',                     'icon' => 'receipt',         'note' => 'Wired in Phase 4 (Expenses)',      'tone' => 'secondary'],
                ['label' => 'Transactions',       'value' => (string) $todayTxns,         'icon' => 'shopping-bag',    'note' => 'Completed transactions today',     'tone' => 'primary'],
            ],
        ];

        return view('dashboard/index', $data);
    }
}
