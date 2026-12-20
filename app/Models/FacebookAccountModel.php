<?php
namespace App\Models;
use CodeIgniter\Model;
class FacebookAccountModel extends Model {
    protected $table='facebook_accounts'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['platform','page_name','page_id','access_token','is_active','created_at','updated_at'];
    protected $useTimestamps=true;
}
