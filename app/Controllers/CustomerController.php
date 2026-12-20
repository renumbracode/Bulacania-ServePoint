<?php
namespace App\Controllers;
use App\Models\AuditLogModel;
use App\Models\CustomerLedgerModel;
use App\Models\CustomerModel;
use Config\Database;

class CustomerController extends BaseController {
    public function index() {
        $customers = (new CustomerModel())->orderBy('name','ASC')->findAll();
        $totalOutstanding = array_sum(array_map(fn($c)=>(float)$c['outstanding_balance'], $customers));
        return view('utang/customers', [
            'title'=>'Customers / Credit','pageTitle'=>'Credit & Customers','pageSubtitle'=>'Manage customer credit and collect payments.',
            'customers'=>$customers,'totalOutstanding'=>$totalOutstanding,
        ]);
    }

    public function store() {
        $name = trim((string)$this->request->getPost('name'));
        if ($name==='') return redirect()->back()->with('error','Customer name is required.');
        $id = (new CustomerModel())->insert([
            'name'=>$name,
            'phone'=>trim((string)$this->request->getPost('phone')) ?: null,
            'address'=>trim((string)$this->request->getPost('address')) ?: null,
            'credit_limit'=>(float)($this->request->getPost('credit_limit') ?: 0),
            'outstanding_balance'=>0,
            'is_active'=>1,
        ], true);
        (new AuditLogModel())->log(['action'=>'customer.created','entity_type'=>'customer','entity_id'=>$id,'description'=>'Customer created: '.$name]);
        return redirect()->to(site_url('customers'))->with('success','Customer added.');
    }

    public function update($id) {
        $m = new CustomerModel(); $c = $m->find((int)$id);
        if (!$c) return redirect()->to(site_url('customers'))->with('error','Customer not found.');
        $name = trim((string)$this->request->getPost('name'));
        if ($name==='') return redirect()->back()->with('error','Name is required.');
        $m->update((int)$id, [
            'name'=>$name,
            'phone'=>trim((string)$this->request->getPost('phone')) ?: null,
            'address'=>trim((string)$this->request->getPost('address')) ?: null,
            'credit_limit'=>(float)($this->request->getPost('credit_limit') ?: 0),
            'is_active'=>$this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to(site_url('customers'))->with('success','Customer updated.');
    }

    public function show($id) {
        $customer = (new CustomerModel())->find((int)$id);
        if (!$customer) return redirect()->to(site_url('customers'))->with('error','Customer not found.');
        $db = Database::connect();
        $ledger = $db->table('customer_ledger')
            ->select('customer_ledger.*, users.name as created_by_name, sales.sale_number')
            ->join('users','users.id = customer_ledger.created_by','left')
            ->join('sales','sales.id = customer_ledger.sale_id','left')
            ->where('customer_ledger.customer_id',(int)$id)
            ->orderBy('customer_ledger.created_at','DESC')->orderBy('customer_ledger.id','DESC')
            ->limit(200)->get()->getResultArray();
        return view('utang/customer_show', [
            'title'=>'Customer: '.$customer['name'],'pageTitle'=>$customer['name'],'pageSubtitle'=>'Credit ledger and payment history.',
            'customer'=>$customer,'ledger'=>$ledger,
        ]);
    }

    public function recordPayment($id) {
        $customerModel = new CustomerModel();
        $customer = $customerModel->find((int)$id);
        if (!$customer) return redirect()->to(site_url('customers'))->with('error','Customer not found.');

        $amount = round((float)$this->request->getPost('amount'), 2);
        $notes = trim((string)$this->request->getPost('notes')) ?: null;
        if ($amount <= 0) return redirect()->back()->with('error','Payment amount must be greater than zero.');

        $db = Database::connect();
        $db->transException(true)->transStart();
        $now = date('Y-m-d H:i:s');
        $newBalance = round((float)$customer['outstanding_balance'] - $amount, 2);
        if ($newBalance < 0) $newBalance = 0.00; // prevent overpayment leaving negative balance

        $customerModel->update((int)$id, ['outstanding_balance'=>$newBalance,'updated_at'=>$now]);
        (new CustomerLedgerModel())->insert([
            'customer_id'=>(int)$id,
            'sale_id'=>null,
            'payment_id'=>null,
            'entry_type'=>'payment',
            'amount'=>$amount,
            'balance_after'=>$newBalance,
            'notes'=>$notes ?: 'Credit payment',
            'created_by'=>(int)session('user_id'),
            'created_at'=>$now,
        ]);

        (new AuditLogModel())->log([
            'action'=>'utang.payment_recorded','entity_type'=>'customer','entity_id'=>$id,
            'description'=>'Credit payment recorded for '.$customer['name'].': ₱'.number_format($amount,2),
            'old_values'=>['outstanding_balance'=>$customer['outstanding_balance']],
            'new_values'=>['outstanding_balance'=>$newBalance,'amount'=>$amount],
        ]);
        $db->transComplete();

        return redirect()->to(site_url('customers/'.$id))->with('success','Payment recorded.');
    }
}
