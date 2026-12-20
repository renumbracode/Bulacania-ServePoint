<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerLedgerModel extends Model
{
    protected $table         = 'customer_ledger';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['customer_id', 'sale_id', 'payment_id', 'entry_type', 'amount', 'balance_after', 'notes', 'created_by', 'created_at'];
    protected $useTimestamps = false;
}
