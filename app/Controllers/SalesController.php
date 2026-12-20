<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\SaleItemModel;
use App\Models\SaleModel;
use App\Services\SaleService;

class SalesController extends BaseController
{
    public function index()
    {
        $saleModel = new SaleModel();
        $q = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));
        $date = trim((string) $this->request->getGet('date'));

        $builder = $saleModel->select('sales.*, users.name as cashier_name, customers.name as customer_name')
            ->join('users', 'users.id = sales.user_id', 'left')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->orderBy('sales.created_at', 'DESC');

        if ($q !== '') {
            $builder->groupStart()
                ->like('sales.sale_number', $q)
                ->orLike('customers.name', $q)
                ->orLike('users.name', $q)
                ->groupEnd();
        }
        if ($status !== '') {
            $builder->where('sales.status', $status);
        }
        if ($date !== '') {
            $builder->where('DATE(sales.created_at)', $date);
        }

        $sales = $builder->findAll(100);

        return view('sales/index', [
            'title'        => 'Sales',
            'pageTitle'    => 'Sales History',
            'pageSubtitle' => 'Review completed transactions and receipts.',
            'sales'        => $sales,
            'q'            => $q,
            'status'       => $status,
            'date'         => $date,
        ]);
    }

    public function show($id)
    {
        return $this->receipt($id, false);
    }

    public function receipt($id, bool $standalone = true)
    {
        $saleModel = new SaleModel();
        $sale = $saleModel->select('sales.*, users.name as cashier_name, customers.name as customer_name')
            ->join('users', 'users.id = sales.user_id', 'left')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->where('sales.id', (int) $id)
            ->first();

        if (! $sale) {
            return redirect()->to(site_url('sales'))->with('error', 'Sale not found.');
        }

        $items = (new SaleItemModel())->where('sale_id', (int) $id)->findAll();
        $payments = (new PaymentModel())->where('sale_id', (int) $id)->findAll();

        $data = [
            'title'        => 'Receipt ' . $sale['sale_number'],
            'pageTitle'    => 'Receipt',
            'pageSubtitle' => $sale['sale_number'],
            'sale'         => $sale,
            'items'        => $items,
            'payments'     => $payments,
        ];

        if ($this->request->getGet('print') === '1') {
            return view('sales/receipt_print', $data);
        }

        return view('sales/show', $data);
    }

    public function void($id)
    {
        $reason = trim((string) $this->request->getPost('reason'));
        try {
            (new SaleService())->voidSale((int) $id, (int) session('user_id'), $reason);
            return redirect()->to(site_url('sales/' . (int) $id))->with('success', 'Sale voided successfully.');
        } catch (\Throwable $e) {
            return redirect()->to(site_url('sales/' . (int) $id))->with('error', $e->getMessage());
        }
    }
}
