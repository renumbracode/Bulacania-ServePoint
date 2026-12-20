<?php
namespace App\Models; use CodeIgniter\Model;
class CashTransactionModel extends Model {
    protected $table='cash_transactions'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['txn_date','type','category','amount','reference','notes','created_by','created_at','updated_at'];
    protected $useTimestamps=true;
}
