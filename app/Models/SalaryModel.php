<?php
namespace App\Models; use CodeIgniter\Model;
class SalaryModel extends Model {
    protected $table='salaries'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['employee_id','pay_date','period_start','period_end','amount','method','notes','created_by','created_at'];
    protected $useTimestamps=false;
}
