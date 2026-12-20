<?php
namespace App\Models;
use CodeIgniter\Model;
class FoodPreparationModel extends Model {
    protected $table='food_preparations'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['daily_menu_item_id','quantity_prepared','notes','prepared_at','created_by','created_at'];
    protected $useTimestamps=false;
}
