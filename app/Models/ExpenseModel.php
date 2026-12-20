<?php
namespace App\Models; use CodeIgniter\Model;
class ExpenseModel extends Model {
    protected $table='expenses'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['expense_date','category','description','amount','payment_method','reference_no','is_recurring','created_by','created_at','updated_at'];
    protected $useTimestamps=true;
}
