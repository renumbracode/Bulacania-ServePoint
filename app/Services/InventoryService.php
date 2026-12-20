<?php

namespace App\Services;

use App\Models\AuditLogModel;
use App\Models\IngredientModel;
use App\Models\PurchaseItemModel;
use App\Models\PurchaseModel;
use App\Models\RecipeItemModel;
use App\Models\RecipeModel;
use App\Models\StockMovementModel;
use Config\Database;

class InventoryService
{
    public function recordPurchase(array $payload, int $userId): int
    {
        $db = Database::connect();
        $purchaseModel = new PurchaseModel();
        $itemModel = new PurchaseItemModel();
        $ingredientModel = new IngredientModel();
        $movementModel = new StockMovementModel();

        $items = $payload['items'] ?? [];
        if (empty($items)) {
            throw new \RuntimeException('Add at least one purchase item.');
        }

        $db->transException(true)->transStart();
        $now = date('Y-m-d H:i:s');
        $total = 0.0;
        $normalized = [];

        foreach ($items as $it) {
            $ingredientId = (int) ($it['ingredient_id'] ?? 0);
            $qty = (float) ($it['quantity'] ?? 0);
            $unitCost = round((float) ($it['unit_cost'] ?? 0), 2);
            if ($ingredientId <= 0 || $qty <= 0) {
                throw new \RuntimeException('Invalid purchase item.');
            }
            $ingredient = $ingredientModel->find($ingredientId);
            if (! $ingredient) {
                throw new \RuntimeException('Ingredient not found.');
            }
            $lineTotal = round($qty * $unitCost, 2);
            $total = round($total + $lineTotal, 2);
            $normalized[] = [
                'ingredient_id' => $ingredientId,
                'quantity' => $qty,
                'unit_cost' => $unitCost,
                'line_total' => $lineTotal,
                'expiry_date' => !empty($it['expiry_date']) ? $it['expiry_date'] : null,
                'batch_no' => trim((string) ($it['batch_no'] ?? '')) ?: null,
                'created_at' => $now,
            ];
        }

        $purchaseId = $purchaseModel->insert([
            'supplier_id' => !empty($payload['supplier_id']) ? (int) $payload['supplier_id'] : null,
            'reference_no' => trim((string) ($payload['reference_no'] ?? '')) ?: null,
            'purchase_date' => $payload['purchase_date'] ?? date('Y-m-d'),
            'total_cost' => $total,
            'notes' => trim((string) ($payload['notes'] ?? '')) ?: null,
            'created_by' => $userId,
            'created_at' => $now,
            'updated_at' => $now,
        ], true);

        foreach ($normalized as $it) {
            $it['purchase_id'] = $purchaseId;
            $itemModel->insert($it);

            // Update stock
            $ingredient = $ingredientModel->find($it['ingredient_id']);
            $newStock = round((float) $ingredient['current_stock'] + (float) $it['quantity'], 3);
            $ingredientModel->update($it['ingredient_id'], [
                'current_stock' => $newStock,
                'cost_per_unit' => $it['unit_cost'], // latest cost
                'updated_at' => $now,
            ]);

            $movementModel->insert([
                'ingredient_id' => $it['ingredient_id'],
                'type' => 'purchase_in',
                'quantity' => $it['quantity'],
                'unit_cost' => $it['unit_cost'],
                'reference_type' => 'purchase',
                'reference_id' => $purchaseId,
                'notes' => 'Purchase stock-in',
                'created_by' => $userId,
                'created_at' => $now,
            ]);
        }

        (new AuditLogModel())->log([
            'user_id' => $userId,
            'action' => 'purchase.created',
            'entity_type' => 'purchase',
            'entity_id' => $purchaseId,
            'description' => 'Purchase recorded (₱' . number_format($total, 2) . ').',
            'new_values' => ['total_cost' => $total, 'items' => count($normalized)],
        ]);

        $db->transComplete();
        if ($db->transStatus() === false) {
            throw new \RuntimeException('Failed to record purchase.');
        }

        return (int) $purchaseId;
    }

    public function adjustStock(int $ingredientId, string $direction, float $quantity, string $notes, int $userId, string $reason = 'adjustment'): void
    {
        if (! in_array($direction, ['in', 'out'], true)) {
            throw new \RuntimeException('Invalid adjustment direction.');
        }
        if ($quantity <= 0) {
            throw new \RuntimeException('Quantity must be greater than zero.');
        }

        $reason = strtolower(trim($reason));
        $allowedReasons = ['adjustment', 'waste', 'spoilage', 'expired', 'damaged', 'other'];
        if (! in_array($reason, $allowedReasons, true)) {
            $reason = 'adjustment';
        }

        $db = Database::connect();
        $ingredientModel = new IngredientModel();
        $movementModel = new StockMovementModel();
        $ingredient = $ingredientModel->find($ingredientId);
        if (! $ingredient) {
            throw new \RuntimeException('Ingredient not found.');
        }

        $db->transException(true)->transStart();
        $now = date('Y-m-d H:i:s');
        $current = (float) $ingredient['current_stock'];
        $newStock = $direction === 'in' ? round($current + $quantity, 3) : round($current - $quantity, 3);
        if ($newStock < 0) {
            throw new \RuntimeException('Adjustment would result in negative stock.');
        }

        if ($direction === 'in') {
            $type = 'adjustment_in';
            $reasonLabel = 'Stock In';
        } else {
            $type = $reason === 'adjustment' ? 'adjustment_out' : ($reason . '_out');
            $reasonLabel = ucfirst($reason);
        }

        $finalNotes = trim($notes);
        if ($finalNotes === '') {
            $finalNotes = $direction === 'in' ? 'Manual stock adjustment' : ($reasonLabel . ' stock out');
        } else {
            $finalNotes = '[' . $reasonLabel . '] ' . $finalNotes;
        }

        $ingredientModel->update($ingredientId, ['current_stock' => $newStock, 'updated_at' => $now]);
        $movementModel->insert([
            'ingredient_id' => $ingredientId,
            'type' => $type,
            'quantity' => $quantity,
            'unit_cost' => (float) $ingredient['cost_per_unit'],
            'reference_type' => $direction === 'out' && $reason !== 'adjustment' ? 'waste' : 'adjustment',
            'reference_id' => null,
            'notes' => $finalNotes,
            'created_by' => $userId,
            'created_at' => $now,
        ]);

        (new AuditLogModel())->log([
            'user_id' => $userId,
            'action' => 'inventory.adjusted',
            'entity_type' => 'ingredient',
            'entity_id' => $ingredientId,
            'description' => 'Stock adjusted (' . $direction . ', ' . $reason . ') for ' . $ingredient['name'] . ' by ' . $quantity,
            'old_values' => ['current_stock' => $current],
            'new_values' => ['current_stock' => $newStock, 'reason' => $reason, 'type' => $type],
        ]);

        $db->transComplete();
        if ($db->transStatus() === false) {
            throw new \RuntimeException('Failed to adjust stock.');
        }
    }

    /**
     * Deduct ingredient stock for a completed sale based on product recipes.
     * Call inside an existing DB transaction.
     *
     * @param array $saleItems normalized items: [{product_id, quantity, product_name}]
     */
    public function deductForSale(int $saleId, string $saleNumber, array $saleItems, int $userId): void
    {
        $recipeModel = new RecipeModel();
        $recipeItemModel = new RecipeItemModel();
        $ingredientModel = new IngredientModel();
        $movementModel = new StockMovementModel();
        $now = date('Y-m-d H:i:s');

        foreach ($saleItems as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            $soldQty = (float) ($item['quantity'] ?? 0);
            if ($productId <= 0 || $soldQty <= 0) continue;

            $recipe = $recipeModel->where('product_id', $productId)->first();
            if (! $recipe) continue; // no recipe = no ingredient deduction

            $recipeItems = $recipeItemModel->where('recipe_id', $recipe['id'])->findAll();
            foreach ($recipeItems as $ri) {
                $ingredient = $ingredientModel->find($ri['ingredient_id']);
                if (! $ingredient) continue;
                $deductQty = round((float) $ri['qty'] * $soldQty, 3);
                if ($deductQty <= 0) continue;

                $current = (float) $ingredient['current_stock'];
                $newStock = round($current - $deductQty, 3);
                // Allow negative? Better to clamp at 0? We'll block negative by setting to 0 only if you want;
                // but better to allow it to go negative would be bad. We'll prevent negative.
                if ($newStock < 0) {
                    throw new \RuntimeException('Insufficient stock for ingredient: ' . $ingredient['name'] . ' (needed ' . $deductQty . ', available ' . $current . ').');
                }

                $ingredientModel->update($ingredient['id'], ['current_stock' => $newStock, 'updated_at' => $now]);
                $movementModel->insert([
                    'ingredient_id' => $ingredient['id'],
                    'type' => 'sale_deduction',
                    'quantity' => $deductQty,
                    'unit_cost' => (float) $ingredient['cost_per_unit'],
                    'reference_type' => 'sale',
                    'reference_id' => $saleId,
                    'notes' => 'Auto deduction for sale ' . $saleNumber . ' (' . ($item['product_name'] ?? 'product') . ')',
                    'created_by' => $userId,
                    'created_at' => $now,
                ]);
            }
        }
    }

    /**
     * Restore ingredient stock when a sale is voided.
     * Call inside an existing DB transaction.
     */
    public function restoreForSale(int $saleId, string $saleNumber, array $saleItems, int $userId): void
    {
        $recipeModel = new RecipeModel();
        $recipeItemModel = new RecipeItemModel();
        $ingredientModel = new IngredientModel();
        $movementModel = new StockMovementModel();
        $now = date('Y-m-d H:i:s');

        foreach ($saleItems as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            $soldQty = (float) ($item['quantity'] ?? 0);
            if ($productId <= 0 || $soldQty <= 0) continue;

            $recipe = $recipeModel->where('product_id', $productId)->first();
            if (! $recipe) continue;

            $recipeItems = $recipeItemModel->where('recipe_id', $recipe['id'])->findAll();
            foreach ($recipeItems as $ri) {
                $ingredient = $ingredientModel->find($ri['ingredient_id']);
                if (! $ingredient) continue;
                $restoreQty = round((float) $ri['qty'] * $soldQty, 3);
                if ($restoreQty <= 0) continue;

                $current = (float) $ingredient['current_stock'];
                $newStock = round($current + $restoreQty, 3);

                $ingredientModel->update($ingredient['id'], ['current_stock' => $newStock, 'updated_at' => $now]);
                $movementModel->insert([
                    'ingredient_id' => $ingredient['id'],
                    'type' => 'void_return',
                    'quantity' => $restoreQty,
                    'unit_cost' => (float) $ingredient['cost_per_unit'],
                    'reference_type' => 'sale_void',
                    'reference_id' => $saleId,
                    'notes' => 'Stock returned for voided sale ' . $saleNumber . ' (' . ($item['product_name'] ?? 'product') . ')',
                    'created_by' => $userId,
                    'created_at' => $now,
                ]);
            }
        }
    }
}
