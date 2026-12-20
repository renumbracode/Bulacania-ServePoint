<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['sale_id', 'customer_id', 'method', 'amount', 'reference_no', 'received_by', 'notes', 'created_at'];
    protected $useTimestamps = false;
}
