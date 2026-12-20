<?php

namespace App\Models;

use CodeIgniter\Model;

class SaleItemModel extends Model
{
    protected $table         = 'sale_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['sale_id', 'product_id', 'product_name', 'unit_price', 'quantity', 'line_total'];
    protected $useTimestamps = false;
}
