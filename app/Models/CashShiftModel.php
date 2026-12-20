<?php
namespace App\Models;
use CodeIgniter\Model;

class CashShiftModel extends Model {
    protected $table = 'cash_shifts';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'business_date','opened_by','opened_at','opening_cash',
        'closed_by','closed_at','counted_cash','expected_cash',
        'cash_sales_total','cash_in_total','cash_out_total','variance',
        'notes','status','created_at','updated_at'
    ];
    protected $useTimestamps = true;

    public function getOpenShift(): ?array {
        $row = $this->where('status','open')->orderBy('opened_at','DESC')->first();
        return $row ?: null;
    }
}
