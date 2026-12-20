<?php

namespace App\Services;

use App\Models\DailyMenuItemModel;
use App\Models\DailyMenuModel;
use Config\Database;

class MenuService
{
    /**
     * Get menu items with computed sold/remaining for a menu.
     */
    public function getMenuItemsWithSales(int $menuId): array
    {
        $db = Database::connect();
        $menu = (new DailyMenuModel())->find($menuId);
        if (! $menu) return [];

        $items = $db->table('daily_menu_items dmi')
            ->select('dmi.*, p.name as product_name, p.image_path, c.name as category_name')
            ->join('products p', 'p.id = dmi.product_id', 'left')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('dmi.daily_menu_id', $menuId)
            ->orderBy('dmi.sort_order', 'ASC')
            ->orderBy('p.name', 'ASC')
            ->get()->getResultArray();

        $soldMap = $this->soldQuantitiesForDate($menu['menu_date']);

        foreach ($items as &$item) {
            $sold = (float) ($soldMap[(int) $item['product_id']] ?? 0);
            $prepared = (int) $item['prepared_qty'];
            $remaining = max(0, $prepared - (int) ceil($sold));
            // if prepared is 0, treat as not tracked (remaining null-like) but keep simple
            $item['sold_qty'] = (int) $sold;
            $item['remaining_qty'] = $prepared > 0 ? $remaining : null;
            $item['is_sold_out_effective'] = ((int) $item['is_sold_out'] === 1) || ($prepared > 0 && $remaining <= 0);
        }
        unset($item);

        return $items;
    }

    /**
     * Map of product_id => qty sold (completed sales) for a given date.
     */
    public function soldQuantitiesForDate(string $date): array
    {
        $db = Database::connect();
        $rows = $db->table('sale_items si')
            ->select('si.product_id, SUM(si.quantity) as sold_qty')
            ->join('sales s', 's.id = si.sale_id', 'inner')
            ->where('s.status', 'completed')
            ->where('DATE(s.created_at)', $date)
            ->groupBy('si.product_id')
            ->get()->getResultArray();

        $map = [];
        foreach ($rows as $r) {
            $map[(int) $r['product_id']] = (float) $r['sold_qty'];
        }
        return $map;
    }

    /**
     * Sync sold-out flags for a menu based on sales.
     */
    public function syncSoldOut(int $menuId): void
    {
        $menu = (new DailyMenuModel())->find($menuId);
        if (! $menu) return;
        $itemModel = new DailyMenuItemModel();
        $items = $itemModel->where('daily_menu_id', $menuId)->findAll();
        $soldMap = $this->soldQuantitiesForDate($menu['menu_date']);
        $now = date('Y-m-d H:i:s');
        foreach ($items as $item) {
            $prepared = (int) $item['prepared_qty'];
            $sold = (int) ceil((float) ($soldMap[(int) $item['product_id']] ?? 0));
            $shouldSoldOut = ($prepared > 0 && $sold >= $prepared) ? 1 : 0;
            if ((int) $item['is_sold_out'] !== $shouldSoldOut) {
                $itemModel->update($item['id'], ['is_sold_out' => $shouldSoldOut, 'updated_at' => $now]);
            }
        }
    }

    /**
     * Sync today's active/published menu sold-out flags (called after sale).
     */
    public function syncToday(): void
    {
        $menu = (new DailyMenuModel())->where('menu_date', date('Y-m-d'))->first();
        if ($menu) {
            $this->syncSoldOut((int) $menu['id']);
        }
    }

    public function getTodayMenu(): ?array
    {
        return (new DailyMenuModel())->where('menu_date', date('Y-m-d'))->first() ?: null;
    }
}
