<?php

namespace App\Services;

use App\Models\AuditLogModel;
use App\Models\CustomerLedgerModel;
use App\Models\CustomerModel;
use App\Models\PaymentModel;
use App\Models\ProductModel;
use App\Models\SaleItemModel;
use App\Models\SaleModel;
use Config\Database;

class SaleService
{
    /**
     * @param array $payload
     *  - order_type: dine_in|takeout
     *  - customer_id: int|null
     *  - remarks: string|null
     *  - items: [{product_id:int, quantity:float|int}]
     *  - payments: [{method:cash|gcash|utang, amount:float, reference_no?:string}]
     * @return array{sale_id:int,sale_number:string,total:float,change:float}
     * @throws \RuntimeException
     */
    public function create(array $payload, int $userId): array
    {
        $db = Database::connect();

        $orderType  = in_array(($payload['order_type'] ?? 'dine_in'), ['dine_in', 'takeout'], true)
            ? $payload['order_type'] : 'dine_in';
        $customerId = ! empty($payload['customer_id']) ? (int) $payload['customer_id'] : null;
        $remarks    = trim((string) ($payload['remarks'] ?? '')) ?: null;
        $items      = $payload['items'] ?? [];
        $payments   = $payload['payments'] ?? [];

        if (empty($items) || ! is_array($items)) {
            throw new \RuntimeException('Cart is empty. Add at least one item.');
        }
        if (empty($payments) || ! is_array($payments)) {
            throw new \RuntimeException('No payment provided.');
        }

        $productModel = new ProductModel();
        $saleModel    = new SaleModel();
        $itemModel    = new SaleItemModel();
        $paymentModel = new PaymentModel();
        $customerModel= new CustomerModel();
        $ledgerModel  = new CustomerLedgerModel();

        // Normalize and validate items; recompute totals from DB.
        $normalizedItems = [];
        $subtotal = 0.0;
        foreach ($items as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            $qty       = (float) ($item['quantity'] ?? 0);
            if ($productId <= 0 || $qty <= 0) {
                throw new \RuntimeException('Invalid cart item.');
            }
            $product = $productModel->find($productId);
            if (! $product || (int) $product['is_active'] !== 1) {
                throw new \RuntimeException('One or more products are unavailable.');
            }
            $unitPrice = (float) $product['price'];
            $lineTotal = round($unitPrice * $qty, 2);
            $subtotal  = round($subtotal + $lineTotal, 2);
            $normalizedItems[] = [
                'product_id'   => $productId,
                'product_name' => $product['name'],
                'unit_price'   => $unitPrice,
                'quantity'     => $qty,
                'line_total'   => $lineTotal,
            ];
        }

        $discount = round(max(0, (float) ($payload['discount_amount'] ?? 0)), 2);
        if ($discount > $subtotal) {
            throw new \RuntimeException('Discount cannot exceed subtotal.');
        }
        $total = round($subtotal - $discount, 2);

        // Normalize payments
        $normalizedPayments = [];
        $paidTotal = 0.0;
        $utangTotal = 0.0;
        $cashTotal = 0.0;
        $gcashTotal = 0.0;
        foreach ($payments as $p) {
            $method = strtolower(trim((string) ($p['method'] ?? '')));
            $amount = round((float) ($p['amount'] ?? 0), 2);
            if (! in_array($method, ['cash', 'gcash', 'utang'], true)) {
                throw new \RuntimeException('Invalid payment method.');
            }
            if ($amount <= 0) {
                continue; // ignore zero lines
            }
            $ref = trim((string) ($p['reference_no'] ?? '')) ?: null;
            $normalizedPayments[] = [
                'method'       => $method,
                'amount'       => $amount,
                'reference_no' => $ref,
                'notes'        => trim((string) ($p['notes'] ?? '')) ?: null,
            ];
            $paidTotal = round($paidTotal + $amount, 2);
            if ($method === 'utang') $utangTotal = round($utangTotal + $amount, 2);
            if ($method === 'cash')  $cashTotal  = round($cashTotal + $amount, 2);
            if ($method === 'gcash') $gcashTotal = round($gcashTotal + $amount, 2);
        }

        if (empty($normalizedPayments)) {
            throw new \RuntimeException('Enter at least one valid payment amount.');
        }

        $nonUtangPaid = round($cashTotal + $gcashTotal, 2);
        if ($utangTotal > 0 && ! $customerId) {
            throw new \RuntimeException('Select a customer for credit transactions.');
        }

        $effectivePaid = round($nonUtangPaid + $utangTotal, 2);
        if ($effectivePaid < $total) {
            throw new \RuntimeException('Payment total is less than the amount due.');
        }

        // Change is cash only. GCash cannot be over-collected.
        $dueFromNonUtang = round(max(0, $total - $utangTotal), 2);
        if ($gcashTotal > $dueFromNonUtang) {
            throw new \RuntimeException('GCash amount cannot exceed the amount due.');
        }
        $cashDue = round(max(0, $dueFromNonUtang - $gcashTotal), 2);
        $change = round(max(0, $cashTotal - $cashDue), 2);

        // Amount applied to sale (excluding change returned)
        $amountApplied = round($cashDue + $gcashTotal + $utangTotal, 2);

        // Store applied amounts (not tendered cash) so reports are accurate.
        foreach ($normalizedPayments as &$p) {
            if ($p['method'] === 'cash') {
                $p['tendered'] = $p['amount'];
                $p['amount'] = $cashDue; // applied portion only
            }
        }
        unset($p);

        $paymentStatus = 'paid';
        if ($utangTotal > 0 && $utangTotal < $total) {
            $paymentStatus = 'partial';
        } elseif ($utangTotal >= $total) {
            $paymentStatus = 'unpaid'; // fully on utang
        }

        $clientSaleId = trim((string)($payload['client_sale_id'] ?? '')) ?: null;
        if ($clientSaleId) {
            $existing = $saleModel->where('client_sale_id', $clientSaleId)->first();
            if ($existing) {
                return [
                    'sale_id' => (int)$existing['id'],
                    'sale_number' => $existing['sale_number'],
                    'total' => (float)$existing['total_amount'],
                    'change' => (float)$existing['change_amount'],
                    'idempotent' => true,
                ];
            }
        }

        $db->transException(true)->transStart();

        $saleNumber = $saleModel->generateSaleNumber();
        $now = date('Y-m-d H:i:s');

        $saleId = $saleModel->insert([
            'sale_number'     => $saleNumber,
            'client_sale_id'  => $clientSaleId,
            'customer_id'     => $customerId,
            'user_id'         => $userId,
            'order_type'      => $orderType,
            'subtotal'        => $subtotal,
            'discount_amount' => $discount,
            'total_amount'    => $total,
            'amount_paid'     => $amountApplied,
            'change_amount'   => $change,
            'payment_status'  => $paymentStatus,
            'status'          => 'completed',
            'remarks'         => $remarks,
            'created_at'      => $now,
            'updated_at'      => $now,
        ], true);

        foreach ($normalizedItems as $it) {
            $it['sale_id']    = $saleId;
            $it['created_at'] = $now;
            $itemModel->insert($it);
        }

        $hasUtang = false;
        foreach ($normalizedPayments as $p) {
            $paymentId = $paymentModel->insert([
                'sale_id'      => $saleId,
                'customer_id'  => $customerId,
                'method'       => $p['method'],
                'amount'       => $p['amount'],
                'reference_no' => $p['reference_no'],
                'received_by'  => $userId,
                'notes'        => $p['notes'],
                'created_at'   => $now,
            ], true);

            if ($p['method'] === 'utang') {
                $hasUtang = true;
                $customer = $customerModel->find($customerId);
                if (! $customer) {
                    throw new \RuntimeException('Customer not found.');
                }
                $newBalance = round((float) $customer['outstanding_balance'] + (float) $p['amount'], 2);
                $customerModel->update($customerId, [
                    'outstanding_balance' => $newBalance,
                    'updated_at'          => $now,
                ]);
                $ledgerModel->insert([
                    'customer_id'   => $customerId,
                    'sale_id'       => $saleId,
                    'payment_id'    => $paymentId,
                    'entry_type'    => 'charge',
                    'amount'        => $p['amount'],
                    'balance_after' => $newBalance,
                    'notes'         => 'Credit from sale ' . $saleNumber,
                    'created_by'    => $userId,
                    'created_at'    => $now,
                ]);
            }
        }

        // Recipe-based ingredient deduction (Phase 2). Runs in same transaction.
        (new \App\Services\InventoryService())->deductForSale($saleId, $saleNumber, $normalizedItems, $userId);

        (new AuditLogModel())->log([
            'user_id'     => $userId,
            'action'      => 'sale.created',
            'entity_type' => 'sale',
            'entity_id'   => $saleId,
            'description' => 'Sale ' . $saleNumber . ' completed (' . $paymentStatus . ').',
            'new_values'  => [
                'sale_number' => $saleNumber,
                'total'       => $total,
                'payment_status' => $paymentStatus,
                'has_utang'   => $hasUtang,
            ],
        ]);

        $db->transComplete();
        if ($db->transStatus() === false) {
            throw new \RuntimeException('Failed to save sale. Please try again.');
        }

        // Sync today's daily menu sold-out status (Phase 3). Non-blocking.
        try {
            (new \App\Services\MenuService())->syncToday();
        } catch (\Throwable $e) {
            log_message('warning', 'Menu sold-out sync failed: {msg}', ['msg' => $e->getMessage()]);
        }

        return [
            'sale_id'     => (int) $saleId,
            'sale_number' => $saleNumber,
            'total'       => $total,
            'change'      => $change,
        ];
    }

    /**
     * Void a completed sale. Reverses utang ledger impact and ingredient deductions.
     */
    public function voidSale(int $saleId, int $userId, string $reason): array
    {
        $db = Database::connect();
        $saleModel = new SaleModel();
        $itemModel = new SaleItemModel();
        $paymentModel = new PaymentModel();
        $customerModel = new CustomerModel();
        $ledgerModel = new CustomerLedgerModel();

        $reason = trim($reason);
        if ($reason === '') {
            throw new \RuntimeException('Void reason is required.');
        }

        $sale = $saleModel->find($saleId);
        if (! $sale) {
            throw new \RuntimeException('Sale not found.');
        }
        if (($sale['status'] ?? '') === 'voided') {
            throw new \RuntimeException('Sale is already voided.');
        }
        if (($sale['status'] ?? '') !== 'completed') {
            throw new \RuntimeException('Only completed sales can be voided.');
        }

        $items = $itemModel->where('sale_id', $saleId)->findAll();
        $payments = $paymentModel->where('sale_id', $saleId)->findAll();
        $now = date('Y-m-d H:i:s');

        $db->transException(true)->transStart();

        // Reverse utang charges for this sale.
        foreach ($payments as $p) {
            if (($p['method'] ?? '') !== 'utang') continue;
            $customerId = (int) ($p['customer_id'] ?? $sale['customer_id'] ?? 0);
            $amount = round((float) ($p['amount'] ?? 0), 2);
            if ($customerId <= 0 || $amount <= 0) continue;

            $customer = $customerModel->find($customerId);
            if (! $customer) {
                throw new \RuntimeException('Customer not found for utang reversal.');
            }

            $newBalance = round((float) $customer['outstanding_balance'] - $amount, 2);
            if ($newBalance < 0) $newBalance = 0.00; // safety clamp

            $customerModel->update($customerId, [
                'outstanding_balance' => $newBalance,
                'updated_at' => $now,
            ]);

            $ledgerModel->insert([
                'customer_id' => $customerId,
                'sale_id' => $saleId,
                'payment_id' => (int) $p['id'],
                'entry_type' => 'adjustment',
                'amount' => $amount,
                'balance_after' => $newBalance,
                'notes' => 'Void reversal for sale ' . ($sale['sale_number'] ?? $saleId),
                'created_by' => $userId,
                'created_at' => $now,
            ]);
        }

        // Restore stock deducted by recipes (if any).
        (new \App\Services\InventoryService())->restoreForSale(
            $saleId,
            (string) ($sale['sale_number'] ?? $saleId),
            $items,
            $userId
        );

        $saleModel->update($saleId, [
            'status' => 'voided',
            'void_reason' => $reason,
            'voided_at' => $now,
            'updated_at' => $now,
        ]);

        (new AuditLogModel())->log([
            'user_id' => $userId,
            'action' => 'sale.voided',
            'entity_type' => 'sale',
            'entity_id' => $saleId,
            'description' => 'Sale ' . ($sale['sale_number'] ?? $saleId) . ' voided.',
            'old_values' => ['status' => $sale['status'] ?? null],
            'new_values' => ['status' => 'voided', 'void_reason' => $reason],
        ]);

        $db->transComplete();
        if ($db->transStatus() === false) {
            throw new \RuntimeException('Failed to void sale. Please try again.');
        }

        try {
            (new \App\Services\MenuService())->syncToday();
        } catch (\Throwable $e) {
            log_message('warning', 'Menu sync after void failed: {msg}', ['msg' => $e->getMessage()]);
        }

        return ['sale_id' => $saleId, 'status' => 'voided'];
    }
}
