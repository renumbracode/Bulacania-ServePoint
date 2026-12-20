<?php
namespace App\Models;
use CodeIgniter\Model;
class PurchaseItemModel extends Model {
    protected $table='purchase_items'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['purchase_id','ingredient_id','quantity','unit_cost','line_total','expiry_date','batch_no','created_at'];
    protected $useTimestamps=false;
}
