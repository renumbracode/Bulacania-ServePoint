<?php
namespace App\Models;
use CodeIgniter\Model;
class PurchaseModel extends Model {
    protected $table='purchases'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['supplier_id','reference_no','purchase_date','total_cost','notes','created_by'];
    protected $useTimestamps=true;
}
