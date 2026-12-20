<?php
namespace App\Models;
use CodeIgniter\Model;
class RecipeModel extends Model {
    protected $table='recipes'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['product_id','notes']; protected $useTimestamps=true;
}
