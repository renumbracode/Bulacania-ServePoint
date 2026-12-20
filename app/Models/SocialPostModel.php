<?php
namespace App\Models;
use CodeIgniter\Model;
class SocialPostModel extends Model {
    protected $table='social_posts'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['facebook_account_id','daily_menu_id','post_type','caption','image_path','status','platform_post_id','error_message','published_at','created_by','created_at','updated_at'];
    protected $useTimestamps=true;
}
