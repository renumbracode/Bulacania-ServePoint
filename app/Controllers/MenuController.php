<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\DailyMenuItemModel;
use App\Models\DailyMenuModel;
use App\Models\FoodPreparationModel;
use App\Models\ProductModel;
use App\Services\MenuService;
use Config\Database;

class MenuController extends BaseController
{
    public function index()
    {
        $menuModel = new DailyMenuModel();
        $menus = $menuModel->orderBy('menu_date', 'DESC')->limit(60)->findAll();
        $today = date('Y-m-d');
        $todayMenu = $menuModel->where('menu_date', $today)->first();
        $todayItems = [];
        if ($todayMenu) {
            (new MenuService())->syncSoldOut((int) $todayMenu['id']);
            $todayItems = (new MenuService())->getMenuItemsWithSales((int) $todayMenu['id']);
        }
        return view('menu/index', [
            'title' => 'Menu Management',
            'pageTitle' => 'Daily Menu & Food Prep',
            'pageSubtitle' => 'Plan daily dishes, track prepared/sold/remaining, and manage availability.',
            'menus' => $menus,
            'todayMenu' => $todayMenu,
            'todayItems' => $todayItems,
            'today' => $today,
        ]);
    }

    public function store()
    {
        $date = $this->request->getPost('menu_date') ?: date('Y-m-d');
        $title = trim((string) $this->request->getPost('title')) ?: null;
        $model = new DailyMenuModel();
        $existing = $model->where('menu_date', $date)->first();
        if ($existing) {
            return redirect()->to(site_url('menu/' . $existing['id'] . '/edit'))->with('info', 'Menu for that date already exists. Opened it.');
        }
        $id = $model->insert([
            'menu_date' => $date,
            'title' => $title,
            'status' => 'draft',
            'notes' => trim((string) $this->request->getPost('notes')) ?: null,
            'created_by' => (int) session('user_id'),
        ], true);
        (new AuditLogModel())->log(['action' => 'menu.created', 'entity_type' => 'daily_menu', 'entity_id' => $id, 'description' => 'Daily menu created for ' . $date]);
        return redirect()->to(site_url('menu/' . $id . '/edit'))->with('success', 'Daily menu created.');
    }

    public function edit($id)
    {
        $menu = (new DailyMenuModel())->find((int) $id);
        if (! $menu) return redirect()->to(site_url('menu'))->with('error', 'Menu not found.');
        (new MenuService())->syncSoldOut((int) $id);
        $items = (new MenuService())->getMenuItemsWithSales((int) $id);
        $products = (new ProductModel())
            ->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.is_active', 1)->orderBy('products.name', 'ASC')->findAll();
        $menus = (new DailyMenuModel())->orderBy('menu_date', 'DESC')->limit(30)->findAll();
        return view('menu/edit', [
            'title' => 'Edit Menu',
            'pageTitle' => 'Menu for ' . date('M j, Y', strtotime($menu['menu_date'])),
            'pageSubtitle' => 'Add dishes, set prepared quantities and prices.',
            'menu' => $menu,
            'items' => $items,
            'products' => $products,
            'menus' => $menus,
        ]);
    }

    public function update($id)
    {
        $model = new DailyMenuModel();
        $menu = $model->find((int) $id);
        if (! $menu) return redirect()->to(site_url('menu'))->with('error', 'Menu not found.');
        $date = $this->request->getPost('menu_date') ?: $menu['menu_date'];
        $conflict = $model->where('menu_date', $date)->where('id !=', (int) $id)->first();
        if ($conflict) return redirect()->back()->with('error', 'Another menu already exists for that date.');
        $model->update((int) $id, [
            'menu_date' => $date,
            'title' => trim((string) $this->request->getPost('title')) ?: null,
            'status' => $this->request->getPost('status') === 'published' ? 'published' : 'draft',
            'notes' => trim((string) $this->request->getPost('notes')) ?: null,
        ]);
        return redirect()->to(site_url('menu/' . $id . '/edit'))->with('success', 'Menu details updated.');
    }

    public function saveItems($id)
    {
        $menu = (new DailyMenuModel())->find((int) $id);
        if (! $menu) return redirect()->to(site_url('menu'))->with('error', 'Menu not found.');
        $itemsJson = (string) $this->request->getPost('items_json');
        $items = json_decode($itemsJson, true);
        if (! is_array($items)) $items = [];

        $db = Database::connect();
        $itemModel = new DailyMenuItemModel();
        $prepModel = new FoodPreparationModel();
        $now = date('Y-m-d H:i:s');

        $db->transException(true)->transStart();
        $itemModel->where('daily_menu_id', (int) $id)->delete();
        $count = 0;
        foreach ($items as $idx => $it) {
            $productId = (int) ($it['product_id'] ?? 0);
            if ($productId <= 0) continue;
            $prepared = max(0, (int) ($it['prepared_qty'] ?? 0));
            $price = round((float) ($it['price'] ?? 0), 2);
            $available = !empty($it['is_available']) ? 1 : 0;
            $itemId = $itemModel->insert([
                'daily_menu_id' => (int) $id,
                'product_id' => $productId,
                'price' => $price,
                'prepared_qty' => $prepared,
                'is_available' => $available,
                'is_sold_out' => 0,
                'sort_order' => $idx,
                'created_at' => $now,
                'updated_at' => $now,
            ], true);
            if ($prepared > 0) {
                $prepModel->insert([
                    'daily_menu_item_id' => $itemId,
                    'quantity_prepared' => $prepared,
                    'notes' => 'Set via menu builder',
                    'prepared_at' => $now,
                    'created_by' => (int) session('user_id'),
                    'created_at' => $now,
                ]);
            }
            $count++;
        }
        $db->transComplete();

        (new MenuService())->syncSoldOut((int) $id);
        (new AuditLogModel())->log(['action' => 'menu.items_saved', 'entity_type' => 'daily_menu', 'entity_id' => $id, 'description' => 'Menu items saved (' . $count . ' items) for ' . $menu['menu_date']]);
        return redirect()->to(site_url('menu/' . $id . '/edit'))->with('success', 'Menu items saved.');
    }

    public function duplicate($id)
    {
        $source = (new DailyMenuModel())->find((int) $id);
        if (! $source) return redirect()->to(site_url('menu'))->with('error', 'Source menu not found.');
        $targetDate = $this->request->getPost('target_date') ?: date('Y-m-d');
        $model = new DailyMenuModel();
        $existing = $model->where('menu_date', $targetDate)->first();
        if ($existing) return redirect()->back()->with('error', 'A menu already exists for the target date.');

        $db = Database::connect();
        $itemModel = new DailyMenuItemModel();
        $prepModel = new FoodPreparationModel();
        $now = date('Y-m-d H:i:s');
        $db->transException(true)->transStart();
        $newId = $model->insert([
            'menu_date' => $targetDate,
            'title' => $source['title'],
            'status' => 'draft',
            'notes' => 'Duplicated from ' . $source['menu_date'],
            'created_by' => (int) session('user_id'),
            'created_at' => $now,
            'updated_at' => $now,
        ], true);
        $items = $itemModel->where('daily_menu_id', (int) $id)->findAll();
        foreach ($items as $it) {
            $newItemId = $itemModel->insert([
                'daily_menu_id' => $newId,
                'product_id' => $it['product_id'],
                'price' => $it['price'],
                'prepared_qty' => $it['prepared_qty'],
                'is_available' => $it['is_available'],
                'is_sold_out' => 0,
                'sort_order' => $it['sort_order'],
                'created_at' => $now,
                'updated_at' => $now,
            ], true);
            if ((int) $it['prepared_qty'] > 0) {
                $prepModel->insert([
                    'daily_menu_item_id' => $newItemId,
                    'quantity_prepared' => $it['prepared_qty'],
                    'notes' => 'Duplicated from menu ' . $source['menu_date'],
                    'prepared_at' => $now,
                    'created_by' => (int) session('user_id'),
                    'created_at' => $now,
                ]);
            }
        }
        $db->transComplete();
        (new AuditLogModel())->log(['action' => 'menu.duplicated', 'entity_type' => 'daily_menu', 'entity_id' => $newId, 'description' => 'Menu duplicated from ' . $source['menu_date'] . ' to ' . $targetDate]);
        return redirect()->to(site_url('menu/' . $newId . '/edit'))->with('success', 'Menu duplicated.');
    }

    public function toggleSoldOut($menuId, $itemId)
    {
        $itemModel = new DailyMenuItemModel();
        $item = $itemModel->where('id', (int) $itemId)->where('daily_menu_id', (int) $menuId)->first();
        if (! $item) return redirect()->back()->with('error', 'Menu item not found.');
        $itemModel->update((int) $itemId, ['is_sold_out' => (int) $item['is_sold_out'] === 1 ? 0 : 1]);
        return redirect()->back()->with('success', 'Item availability updated.');
    }
}
