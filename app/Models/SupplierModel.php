<?php
namespace App\Models;
use CodeIgniter\Model;
class SupplierModel extends Model {
    protected $table='suppliers'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['name','contact_person','phone','address','is_active']; protected $useTimestamps=true;
}
