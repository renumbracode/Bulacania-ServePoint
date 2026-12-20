<?php
namespace App\Models;
use CodeIgniter\Model;
class UnitModel extends Model {
    protected $table='units'; protected $primaryKey='id'; protected $returnType='array';
    protected $allowedFields=['name','abbreviation']; protected $useTimestamps=true;
}
