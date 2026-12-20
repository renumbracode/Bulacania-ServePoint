<?php
namespace App\Models;
use CodeIgniter\Model;
class RecipeItemModel extends Model {
    protected $table='recipe_items'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['recipe_id','ingredient_id','qty','created_at']; protected $useTimestamps=false;
}
