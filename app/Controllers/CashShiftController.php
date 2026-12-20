<?php
namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\CashShiftModel;
use Config\Database;

class CashShiftController extends BaseController {
    public function index() {
        $db = Database::connect();
        $model = new CashShiftModel();
        $openShift = $model->getOpenShift();
        $summary = $openShift ? $this->summarizeShift($openShift) : null;

        $recent = $db->table('cash_shifts cs')
            ->select('cs.*, u1.name as opened_by_name, u2.name as closed_by_name')
            ->join('users u1', 'u1.id = cs.opened_by', 'left')
            ->join('users u2', 'u2.id = cs.closed_by', 'left')
            ->orderBy('cs.opened_at', 'DESC')
            ->limit(20)
            ->get()->getResultArray();

        return view('finance/shifts', [
            'title' => 'Cash Shifts',
            'pageTitle' => 'Cash Shift / Drawer',
            'pageSubtitle' => 'Open and close cash drawer shifts and compare expected vs counted cash.',
            'openShift' => $openShift,
            'summary' => $summary,
            'recentShifts' => $recent,
        ]);
    }

    public function open() {
        $model = new CashShiftModel();
        if ($model->getOpenShift()) {
            return redirect()->to(site_url('cash-shifts'))->with('error', 'A cash shift is already open. Close it before opening a new one.');
        }

        $openingCash = round((float) $this->request->getPost('opening_cash'), 2);
        if ($openingCash < 0) {
            return redirect()->back()->with('error', 'Opening cash cannot be negative.');
        }

        $now = date('Y-m-d H:i:s');
        $id = $model->insert([
            'business_date' => date('Y-m-d'),
            'opened_by' => (int) session('user_id'),
            'opened_at' => $now,
            'opening_cash' => $openingCash,
            'status' => 'open',
            'notes' => trim((string) $this->request->getPost('notes')) ?: null,
        ], true);

        (new AuditLogModel())->log([
            'action' => 'cash_shift.opened',
            'entity_type' => 'cash_shift',
            'entity_id' => $id,
            'description' => 'Cash shift opened with opening cash ₱' . number_format($openingCash, 2),
            'new_values' => ['opening_cash' => $openingCash],
        ]);

        return redirect()->to(site_url('cash-shifts'))->with('success', 'Cash shift opened.');
    }

    public function close($id) {
        $model = new CashShiftModel();
        $shift = $model->find((int) $id);
        if (! $shift) return redirect()->to(site_url('cash-shifts'))->with('error', 'Shift not found.');
        if (($shift['status'] ?? '') !== 'open') {
            return redirect()->to(site_url('cash-shifts'))->with('error', 'This shift is already closed.');
        }

        $countedCash = round((float) $this->request->getPost('counted_cash'), 2);
        if ($countedCash < 0) {
            return redirect()->back()->with('error', 'Counted cash cannot be negative.');
        }

        $summary = $this->summarizeShift($shift);
        $expected = round((float) ($summary['expected_cash'] ?? 0), 2);
        $variance = round($countedCash - $expected, 2);
        $now = date('Y-m-d H:i:s');

        $model->update((int) $id, [
            'closed_by' => (int) session('user_id'),
            'closed_at' => $now,
            'counted_cash' => $countedCash,
            'expected_cash' => $expected,
            'cash_sales_total' => round((float) $summary['cash_sales'], 2),
            'cash_in_total' => round((float) $summary['cash_in'], 2),
            'cash_out_total' => round((float) $summary['cash_out'], 2),
            'variance' => $variance,
            'notes' => trim((string) $this->request->getPost('notes')) ?: ($shift['notes'] ?? null),
            'status' => 'closed',
        ]);

        (new AuditLogModel())->log([
            'action' => 'cash_shift.closed',
            'entity_type' => 'cash_shift',
            'entity_id' => (int) $id,
            'description' => 'Cash shift closed. Expected ₱' . number_format($expected, 2) . ', counted ₱' . number_format($countedCash, 2) . '.',
            'new_values' => ['expected_cash' => $expected, 'counted_cash' => $countedCash, 'variance' => $variance],
        ]);

        return redirect()->to(site_url('cash-shifts'))->with('success', 'Cash shift closed.');
    }

    private function summarizeShift(array $shift): array {
        $db = Database::connect();
        $start = $shift['opened_at'];
        $end = $shift['closed_at'] ?: date('Y-m-d H:i:s');

        $salesRow = $db->table('payments p')
            ->select('COALESCE(SUM(p.amount),0) as total')
            ->join('sales s', 's.id = p.sale_id', 'inner')
            ->where('p.method', 'cash')
            ->where('s.status', 'completed')
            ->where('s.created_at >=', $start)
            ->where('s.created_at <=', $end)
            ->get()->getRowArray();
        $cashSales = (float) ($salesRow['total'] ?? 0);

        $cashIn = (float) ($db->table('cash_transactions')
            ->selectSum('amount', 'total')
            ->where('type', 'cash_in')
            ->where('created_at >=', $start)
            ->where('created_at <=', $end)
            ->get()->getRowArray()['total'] ?? 0);

        $cashOut = (float) ($db->table('cash_transactions')
            ->selectSum('amount', 'total')
            ->where('type', 'cash_out')
            ->where('created_at >=', $start)
            ->where('created_at <=', $end)
            ->get()->getRowArray()['total'] ?? 0);

        $cashAdj = (float) ($db->table('cash_transactions')
            ->selectSum('amount', 'total')
            ->where('type', 'adjustment')
            ->where('created_at >=', $start)
            ->where('created_at <=', $end)
            ->get()->getRowArray()['total'] ?? 0);

        $opening = (float) ($shift['opening_cash'] ?? 0);
        $expected = round($opening + $cashSales + $cashIn - $cashOut + $cashAdj, 2);

        return [
            'opening_cash' => $opening,
            'cash_sales' => $cashSales,
            'cash_in' => $cashIn,
            'cash_out' => $cashOut,
            'cash_adjustments' => $cashAdj,
            'expected_cash' => $expected,
        ];
    }
}
