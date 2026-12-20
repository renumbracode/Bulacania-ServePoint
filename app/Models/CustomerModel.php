<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table         = 'customers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'phone', 'address', 'credit_limit', 'outstanding_balance', 'is_active'];
    protected $useTimestamps = true;
}
