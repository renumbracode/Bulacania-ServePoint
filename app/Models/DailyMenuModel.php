<?php
namespace App\Models;
use CodeIgniter\Model;
class DailyMenuModel extends Model {
    protected $table='daily_menus'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['menu_date','title','status','notes','created_by','created_at','updated_at'];
    protected $useTimestamps=true;
}
