<?php
namespace App\Models;
use CodeIgniter\Model;
class StockMovementModel extends Model {
    protected $table='stock_movements'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['ingredient_id','type','quantity','unit_cost','reference_type','reference_id','notes','created_by','created_at'];
    protected $useTimestamps=false;
}
