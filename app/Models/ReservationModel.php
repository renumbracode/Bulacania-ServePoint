<?php
namespace App\Models; use CodeIgniter\Model;
class ReservationModel extends Model {
    protected $table='reservations'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['customer_name','phone','reservation_date','reservation_time','party_size','items_note','status','notes','created_at','updated_at'];
    protected $useTimestamps=true;
}
