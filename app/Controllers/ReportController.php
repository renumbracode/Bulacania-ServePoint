<?php
namespace App\Controllers;
use Config\Database;

class ReportController extends BaseController {
    public function index() {
        $db = Database::connect();
        $from = $this->request->getGet('from') ?: date('Y-m-01');
        $to = $this->request->getGet('to') ?: date('Y-m-d');

        $sales = $db->query("SELECT COUNT(*) c, COALESCE(SUM(total_amount),0) gross, COALESCE(SUM(discount_amount),0) discounts
            FROM sales WHERE status='completed' AND DATE(created_at) BETWEEN ? AND ?", [$from,$to])->getRowArray();
        $byMethod = $db->query("SELECT p.method, COALESCE(SUM(p.amount),0) total FROM payments p JOIN sales s ON s.id=p.sale_id
            WHERE s.status='completed' AND DATE(s.created_at) BETWEEN ? AND ? GROUP BY p.method", [$from,$to])->getResultArray();
        $methodTotals = ['cash'=>0,'gcash'=>0,'utang'=>0];
        foreach($byMethod as $m) $methodTotals[$m['method']] = (float)$m['total'];

        $best = $db->query("SELECT si.product_name, SUM(si.quantity) qty, SUM(si.line_total) total
            FROM sale_items si JOIN sales s ON s.id=si.sale_id
            WHERE s.status='completed' AND DATE(s.created_at) BETWEEN ? AND ?
            GROUP BY si.product_id, si.product_name ORDER BY qty DESC LIMIT 10", [$from,$to])->getResultArray();

        $expenses = $db->query("SELECT COALESCE(SUM(amount),0) total FROM expenses WHERE expense_date BETWEEN ? AND ?", [$from,$to])->getRowArray();
        $expenseTotal = (float)($expenses['total'] ?? 0);
        $expensesByCat = $db->query("SELECT category, COALESCE(SUM(amount),0) total FROM expenses WHERE expense_date BETWEEN ? AND ? GROUP BY category ORDER BY total DESC", [$from,$to])->getResultArray();

        $purchases = $db->query("SELECT COALESCE(SUM(total_cost),0) total FROM purchases WHERE purchase_date BETWEEN ? AND ?", [$from,$to])->getRowArray();
        $purchaseTotal = (float)($purchases['total'] ?? 0);

        $utang = $db->query("SELECT COALESCE(SUM(outstanding_balance),0) total FROM customers WHERE is_active=1")->getRowArray();
        $collections = $db->query("SELECT COALESCE(SUM(amount),0) total FROM customer_ledger WHERE entry_type='payment' AND DATE(created_at) BETWEEN ? AND ?", [$from,$to])->getRowArray();

        $gcashSales = $methodTotals['gcash'];
        $gcashSvc = $db->query("SELECT 
            COALESCE(SUM(CASE WHEN type='cash_in' THEN amount ELSE 0 END),0) cash_in,
            COALESCE(SUM(CASE WHEN type='cash_out' THEN amount ELSE 0 END),0) cash_out,
            COALESCE(SUM(fee_amount),0) fees
            FROM gcash_transactions WHERE txn_date BETWEEN ? AND ?", [$from,$to])->getRowArray();

        $voids = $db->query("SELECT sale_number, total_amount, created_at, void_reason FROM sales WHERE status='voided' AND DATE(created_at) BETWEEN ? AND ? ORDER BY created_at DESC", [$from,$to])->getResultArray();

        $gross = (float)($sales['gross'] ?? 0);
        $discounts = (float)($sales['discounts'] ?? 0);
        $salesCount = (int)($sales['c'] ?? 0);
        $netSales = round($gross - $discounts, 2);
        $avgTicket = $salesCount > 0 ? ($gross / $salesCount) : 0;
        // Estimated profit = gross sales - purchases(ingredient cost proxy) - expenses. (Simple/transparent)
        $estimatedProfit = $gross - $purchaseTotal - $expenseTotal;

        $daily = $db->query("SELECT DATE(created_at) d, COUNT(*) orders, COALESCE(SUM(total_amount),0) total
            FROM sales WHERE status='completed' AND DATE(created_at) BETWEEN ? AND ?
            GROUP BY DATE(created_at) ORDER BY d ASC", [$from,$to])->getResultArray();

        return view('reports/index', [
            'title'=>'Reports','pageTitle'=>'Reports & Analytics','pageSubtitle'=>'Sales, expenses, credit, GCash, and profit summaries.',
            'from'=>$from,'to'=>$to,
            'salesCount'=>$salesCount,'gross'=>$gross,'discounts'=>$discounts,'netSales'=>$netSales,'avgTicket'=>$avgTicket,
            'methodTotals'=>$methodTotals,'best'=>$best,
            'expenseTotal'=>$expenseTotal,'expensesByCat'=>$expensesByCat,
            'purchaseTotal'=>$purchaseTotal,'estimatedProfit'=>$estimatedProfit,
            'utangOutstanding'=>(float)($utang['total'] ?? 0),'collections'=>(float)($collections['total'] ?? 0),
            'gcashSales'=>$gcashSales,'gcashSvc'=>$gcashSvc,'voids'=>$voids,
            'daily'=>$daily,
        ]);
    }

    public function exportSales() {
        $db = Database::connect();
        $from = $this->request->getGet('from') ?: date('Y-m-01');
        $to = $this->request->getGet('to') ?: date('Y-m-d');
        $rows = $db->query("SELECT sale_number, created_at, order_type, subtotal, discount_amount, total_amount, payment_status, status FROM sales WHERE DATE(created_at) BETWEEN ? AND ? ORDER BY created_at DESC", [$from,$to])->getResultArray();
        $filename = "sales-{$from}-to-{$to}.csv";
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$filename.'"');
        $out = fopen('php://output','w');
        fputcsv($out, ['Sale Number','Date','Order Type','Subtotal','Discount','Total','Payment Status','Status']);
        foreach($rows as $r) fputcsv($out, $r);
        fclose($out);
        exit;
    }

    public function exportExpenses() {
        $db = Database::connect();
        $from = $this->request->getGet('from') ?: date('Y-m-01');
        $to = $this->request->getGet('to') ?: date('Y-m-d');
        $rows = $db->query("SELECT expense_date, category, description, amount, payment_method, reference_no, is_recurring FROM expenses WHERE expense_date BETWEEN ? AND ? ORDER BY expense_date DESC", [$from,$to])->getResultArray();
        $filename = "expenses-{$from}-to-{$to}.csv";
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$filename.'"');
        $out = fopen('php://output','w');
        fputcsv($out, ['Date','Category','Description','Amount','Payment Method','Reference','Recurring']);
        foreach($rows as $r) fputcsv($out, $r);
        fclose($out);
        exit;
    }
}
