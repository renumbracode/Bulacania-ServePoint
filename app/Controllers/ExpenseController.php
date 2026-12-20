<?php
namespace App\Controllers;
use App\Models\AuditLogModel;
use App\Models\ExpenseModel;
class ExpenseController extends BaseController {
    public function index() {
        $from = $this->request->getGet('from') ?: date('Y-m-01');
        $to = $this->request->getGet('to') ?: date('Y-m-d');
        $model = new ExpenseModel();
        $expenses = $model->where('expense_date >=',$from)->where('expense_date <=',$to)->orderBy('expense_date','DESC')->orderBy('id','DESC')->findAll();
        $total = 0.0; foreach($expenses as $e) $total += (float)$e['amount'];
        $byCategory = [];
        foreach($expenses as $e){ $byCategory[$e['category']] = ($byCategory[$e['category']] ?? 0) + (float)$e['amount']; }
        arsort($byCategory);
        $categories = ['Ingredients','Electricity','Water','Rent','Wages','Transportation','Supplies','Maintenance','Miscellaneous'];
        return view('finance/expenses', [
            'title'=>'Expenses & Bills','pageTitle'=>'Expenses & Bills','pageSubtitle'=>'Record operating expenses and review spending.',
            'expenses'=>$expenses,'total'=>$total,'byCategory'=>$byCategory,'categories'=>$categories,'from'=>$from,'to'=>$to,
        ]);
    }
    public function store() {
        $amount = round((float)$this->request->getPost('amount'),2);
        $category = trim((string)$this->request->getPost('category'));
        if ($category === '') return redirect()->back()->with('error','Category is required.');
        if ($amount <= 0) return redirect()->back()->with('error','Amount must be greater than zero.');
        $id = (new ExpenseModel())->insert([
            'expense_date'=>$this->request->getPost('expense_date') ?: date('Y-m-d'),
            'category'=>$category,
            'description'=>trim((string)$this->request->getPost('description')) ?: null,
            'amount'=>$amount,
            'payment_method'=>in_array($this->request->getPost('payment_method'),['cash','gcash','other'],true)?$this->request->getPost('payment_method'):'cash',
            'reference_no'=>trim((string)$this->request->getPost('reference_no')) ?: null,
            'is_recurring'=>$this->request->getPost('is_recurring') ? 1 : 0,
            'created_by'=>(int)session('user_id'),
        ], true);
        (new AuditLogModel())->log(['action'=>'expense.recorded','entity_type'=>'expense','entity_id'=>$id,'description'=>"Expense recorded: $category ₱".number_format($amount,2)]);
        return redirect()->to(site_url('expenses'))->with('success','Expense recorded.');
    }
}
