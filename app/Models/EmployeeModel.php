<?php
namespace App\Models; use CodeIgniter\Model;
class EmployeeModel extends Model {
    protected $table='employees'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['user_id','full_name','role_title','phone','address','daily_rate','hire_date','is_active','created_at','updated_at'];
    protected $useTimestamps=true;
}
