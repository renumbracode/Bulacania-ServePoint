<?php

namespace App\Models;

use CodeIgniter\Model;

class SaleModel extends Model
{
    protected $table         = 'sales';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'sale_number', 'client_sale_id', 'customer_id', 'user_id', 'order_type', 'subtotal', 'discount_amount',
        'total_amount', 'amount_paid', 'change_amount', 'payment_status', 'status', 'remarks',
        'void_reason', 'voided_at',
    ];
    protected $useTimestamps = true;

    public function generateSaleNumber(): string
    {
        $prefix = 'SP-' . date('Ymd') . '-';
        $row = $this->selectMax('id')->first();
        $next = ((int) ($row['id'] ?? 0)) + 1;
        return $prefix . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }
}
