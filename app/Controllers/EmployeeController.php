<?php
namespace App\Controllers;
use App\Models\AuditLogModel;
use App\Models\EmployeeModel;
use App\Models\SalaryModel;
use App\Models\UserModel;
use Config\Database;

class EmployeeController extends BaseController {
    public function index() {
        $db = Database::connect();
        $employees = $db->table('employees e')
            ->select('e.*, u.username, u.name as user_name')
            ->join('users u','u.id = e.user_id','left')
            ->orderBy('e.full_name','ASC')->get()->getResultArray();
        $users = (new UserModel())->select('id,name,username')->orderBy('name','ASC')->findAll();
        $recentSalaries = $db->table('salaries s')
            ->select('s.*, e.full_name')
            ->join('employees e','e.id = s.employee_id','left')
            ->orderBy('s.pay_date','DESC')->orderBy('s.id','DESC')->limit(20)->get()->getResultArray();
        return view('finance/employees', [
            'title'=>'Employees','pageTitle'=>'Employees & Salaries','pageSubtitle'=>'Manage employee records and salary payouts.',
            'employees'=>$employees,'users'=>$users,'recentSalaries'=>$recentSalaries,
        ]);
    }

    public function store() {
        $name = trim((string)$this->request->getPost('full_name'));
        if ($name==='') return redirect()->back()->with('error','Full name is required.');
        $id = (new EmployeeModel())->insert([
            'user_id'=>$this->request->getPost('user_id') ?: null,
            'full_name'=>$name,
            'role_title'=>trim((string)$this->request->getPost('role_title')) ?: null,
            'phone'=>trim((string)$this->request->getPost('phone')) ?: null,
            'address'=>trim((string)$this->request->getPost('address')) ?: null,
            'daily_rate'=>round((float)$this->request->getPost('daily_rate'),2),
            'hire_date'=>$this->request->getPost('hire_date') ?: null,
            'is_active'=>1,
        ], true);
        (new AuditLogModel())->log(['action'=>'employee.created','entity_type'=>'employee','entity_id'=>$id,'description'=>'Employee added: '.$name]);
        return redirect()->to(site_url('employees'))->with('success','Employee added.');
    }

    public function update($id) {
        $m = new EmployeeModel(); $e = $m->find((int)$id);
        if(!$e) return redirect()->to(site_url('employees'))->with('error','Employee not found.');
        $name = trim((string)$this->request->getPost('full_name'));
        if ($name==='') return redirect()->back()->with('error','Name is required.');
        $m->update((int)$id, [
            'user_id'=>$this->request->getPost('user_id') ?: null,
            'full_name'=>$name,
            'role_title'=>trim((string)$this->request->getPost('role_title')) ?: null,
            'phone'=>trim((string)$this->request->getPost('phone')) ?: null,
            'address'=>trim((string)$this->request->getPost('address')) ?: null,
            'daily_rate'=>round((float)$this->request->getPost('daily_rate'),2),
            'hire_date'=>$this->request->getPost('hire_date') ?: null,
            'is_active'=>$this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to(site_url('employees'))->with('success','Employee updated.');
    }

    public function storeSalary($id) {
        $emp = (new EmployeeModel())->find((int)$id);
        if(!$emp) return redirect()->to(site_url('employees'))->with('error','Employee not found.');
        $amount = round((float)$this->request->getPost('amount'),2);
        if ($amount <= 0) return redirect()->back()->with('error','Amount must be greater than zero.');
        (new SalaryModel())->insert([
            'employee_id'=>(int)$id,
            'pay_date'=>$this->request->getPost('pay_date') ?: date('Y-m-d'),
            'period_start'=>$this->request->getPost('period_start') ?: null,
            'period_end'=>$this->request->getPost('period_end') ?: null,
            'amount'=>$amount,
            'method'=>in_array($this->request->getPost('method'),['cash','gcash','other'],true)?$this->request->getPost('method'):'cash',
            'notes'=>trim((string)$this->request->getPost('notes')) ?: null,
            'created_by'=>(int)session('user_id'),
            'created_at'=>date('Y-m-d H:i:s'),
        ]);
        (new AuditLogModel())->log(['action'=>'salary.recorded','entity_type'=>'employee','entity_id'=>$id,'description'=>'Salary recorded for '.$emp['full_name'].' ₱'.number_format($amount,2)]);
        return redirect()->to(site_url('employees'))->with('success','Salary payout recorded.');
    }
}
