<?php
namespace App\Models; use CodeIgniter\Model;
class GcashTransactionModel extends Model {
    protected $table='gcash_transactions'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['txn_date','type','amount','fee_amount','reference','notes','created_by','created_at','updated_at'];
    protected $useTimestamps=true;
}
