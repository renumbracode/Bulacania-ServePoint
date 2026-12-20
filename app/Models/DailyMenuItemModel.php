<?php
namespace App\Models;
use CodeIgniter\Model;
class DailyMenuItemModel extends Model {
    protected $table='daily_menu_items'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['daily_menu_id','product_id','price','prepared_qty','is_available','is_sold_out','sort_order','created_at','updated_at'];
    protected $useTimestamps=true;
}
