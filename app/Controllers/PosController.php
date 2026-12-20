<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Services\MenuService;
use App\Services\SaleService;

class PosController extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();
        $customerModel = new CustomerModel();
        $menuService   = new MenuService();

        $todayMenu = $menuService->getTodayMenu();
        $menuStatus = [];
        $todayMenuItems = [];
        if ($todayMenu) {
            $menuService->syncSoldOut((int) $todayMenu['id']);
            $todayMenuItems = $menuService->getMenuItemsWithSales((int) $todayMenu['id']);
            foreach ($todayMenuItems as $mi) {
                $menuStatus[(int) $mi['product_id']] = [
                    'is_available' => (int) $mi['is_available'] === 1,
                    'is_sold_out' => !empty($mi['is_sold_out_effective']),
                    'remaining_qty' => $mi['remaining_qty'],
                    'prepared_qty' => (int) $mi['prepared_qty'],
                ];
            }
        }

        $openShift = null;
        try {
            $openShift = (new \App\Models\CashShiftModel())->getOpenShift();
        } catch (\Throwable $e) {
            // cash_shifts table may not be migrated yet
            $openShift = null;
        }

        return view('pos/index', [
            'title'        => 'POS',
            'pageTitle'    => 'Point of Sale',
            'pageSubtitle' => 'Create and complete customer orders quickly.',
            'categories'   => $categoryModel->where('is_active', 1)->orderBy('sort_order', 'ASC')->orderBy('name', 'ASC')->findAll(),
            'products'     => $productModel->getActiveForPos(),
            'customers'    => $customerModel->where('is_active', 1)->orderBy('name', 'ASC')->findAll(),
            'todayMenu'    => $todayMenu,
            'menuStatus'   => $menuStatus,
            'openShift'    => $openShift,
        ]);
    }

    public function checkout()
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            // form-encoded fallback
            $payload = [
                'order_type'      => $this->request->getPost('order_type'),
                'customer_id'     => $this->request->getPost('customer_id'),
                'remarks'         => $this->request->getPost('remarks'),
                'discount_amount' => $this->request->getPost('discount_amount'),
                'items'           => json_decode((string) $this->request->getPost('items_json'), true) ?: [],
                'payments'        => json_decode((string) $this->request->getPost('payments_json'), true) ?: [],
            ];
        }

        try {
            $result = (new SaleService())->create($payload, (int) session('user_id'));
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Sale completed.',
                'data'    => $result,
                'redirect' => site_url('sales/' . $result['sale_id'] . '/receipt'),
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
