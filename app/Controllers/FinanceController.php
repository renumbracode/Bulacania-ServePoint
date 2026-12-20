<?php
namespace App\Controllers;
use App\Models\AuditLogModel;
use App\Models\CashTransactionModel;
use App\Models\GcashTransactionModel;
use Config\Database;

class FinanceController extends BaseController {
    public function index() {
        $db = Database::connect();
        $from = $this->request->getGet('from') ?: date('Y-m-01');
        $to = $this->request->getGet('to') ?: date('Y-m-d');

        $cashTxns = (new CashTransactionModel())->where('txn_date >=', $from)->where('txn_date <=', $to)->orderBy('txn_date','DESC')->orderBy('id','DESC')->findAll();
        $gcashTxns = (new GcashTransactionModel())->where('txn_date >=', $from)->where('txn_date <=', $to)->orderBy('txn_date','DESC')->orderBy('id','DESC')->findAll();

        // Sales-derived totals (completed)
        $sales = $db->table('payments p')
            ->select("SUM(CASE WHEN p.method='cash' THEN p.amount ELSE 0 END) as cash_sales, SUM(CASE WHEN p.method='gcash' THEN p.amount ELSE 0 END) as gcash_sales")
            ->join('sales s','s.id = p.sale_id','inner')
            ->where('s.status','completed')
            ->where('DATE(s.created_at) >=', $from)->where('DATE(s.created_at) <=', $to)
            ->get()->getRowArray();
        $cashSales = (float)($sales['cash_sales'] ?? 0);
        $gcashSales = (float)($sales['gcash_sales'] ?? 0);

        $cashIn = (float)(new CashTransactionModel())->selectSum('amount','t')->where('type','cash_in')->where('txn_date >=',$from)->where('txn_date <=',$to)->first()['t'] ?? 0;
        $cashOut = (float)(new CashTransactionModel())->selectSum('amount','t')->where('type','cash_out')->where('txn_date >=',$from)->where('txn_date <=',$to)->first()['t'] ?? 0;
        $cashAdj = (float)(new CashTransactionModel())->selectSum('amount','t')->where('type','adjustment')->where('txn_date >=',$from)->where('txn_date <=',$to)->first()['t'] ?? 0;

        $gcashIn = (float)(new GcashTransactionModel())->selectSum('amount','t')->where('type','cash_in')->where('txn_date >=',$from)->where('txn_date <=',$to)->first()['t'] ?? 0;
        $gcashOut = (float)(new GcashTransactionModel())->selectSum('amount','t')->where('type','cash_out')->where('txn_date >=',$from)->where('txn_date <=',$to)->first()['t'] ?? 0;
        $gcashFees = (float)(new GcashTransactionModel())->selectSum('fee_amount','t')->where('txn_date >=',$from)->where('txn_date <=',$to)->first()['t'] ?? 0;

        // Simple balances (period-based; good for monitoring)
        $cashOnHand = $cashSales + $cashIn - $cashOut + $cashAdj;
        $gcashBalance = $gcashSales + $gcashIn - $gcashOut - $gcashFees;

        return view('finance/index', [
            'title'=>'GCash & Cash',
            'pageTitle'=>'GCash & Cash Management',
            'pageSubtitle'=>'Monitor cash-on-hand, GCash wallet, and service transactions.',
            'from'=>$from,'to'=>$to,
            'cashTxns'=>$cashTxns,'gcashTxns'=>$gcashTxns,
            'cashSales'=>$cashSales,'gcashSales'=>$gcashSales,
            'cashIn'=>$cashIn,'cashOut'=>$cashOut,'cashOnHand'=>$cashOnHand,
            'gcashIn'=>$gcashIn,'gcashOut'=>$gcashOut,'gcashFees'=>$gcashFees,'gcashBalance'=>$gcashBalance,
        ]);
    }

    public function storeCash() {
        $amount = round((float)$this->request->getPost('amount'),2);
        if ($amount <= 0) return redirect()->back()->with('error','Amount must be greater than zero.');
        $type = $this->request->getPost('type');
        if (!in_array($type,['cash_in','cash_out','adjustment'],true)) $type='cash_in';
        $id = (new CashTransactionModel())->insert([
            'txn_date'=>$this->request->getPost('txn_date') ?: date('Y-m-d'),
            'type'=>$type,
            'category'=>trim((string)$this->request->getPost('category')) ?: null,
            'amount'=>$amount,
            'reference'=>trim((string)$this->request->getPost('reference')) ?: null,
            'notes'=>trim((string)$this->request->getPost('notes')) ?: null,
            'created_by'=>(int)session('user_id'),
        ], true);
        (new AuditLogModel())->log(['action'=>'cash.txn_recorded','entity_type'=>'cash_transaction','entity_id'=>$id,'description'=>"Cash $type ₱".number_format($amount,2)]);
        return redirect()->to(site_url('finance'))->with('success','Cash transaction recorded.');
    }

    public function storeGcash() {
        $amount = round((float)$this->request->getPost('amount'),2);
        $fee = round((float)$this->request->getPost('fee_amount'),2);
        $type = $this->request->getPost('type');
        if (!in_array($type,['cash_in','cash_out','service_fee','adjustment'],true)) $type='cash_in';
        if ($amount <= 0 && $fee <= 0) return redirect()->back()->with('error','Amount or fee is required.');
        $id = (new GcashTransactionModel())->insert([
            'txn_date'=>$this->request->getPost('txn_date') ?: date('Y-m-d'),
            'type'=>$type,
            'amount'=>$amount,
            'fee_amount'=>$fee,
            'reference'=>trim((string)$this->request->getPost('reference')) ?: null,
            'notes'=>trim((string)$this->request->getPost('notes')) ?: null,
            'created_by'=>(int)session('user_id'),
        ], true);
        (new AuditLogModel())->log(['action'=>'gcash.txn_recorded','entity_type'=>'gcash_transaction','entity_id'=>$id,'description'=>"GCash $type ₱".number_format($amount,2)]);
        return redirect()->to(site_url('finance'))->with('success','GCash transaction recorded.');
    }
}
