<?php
namespace App\Controllers;
use App\Models\ReservationModel;
use App\Services\MenuService;

class PublicController extends BaseController {
    public function menu() {
        $menuService = new MenuService();
        $todayMenu = $menuService->getTodayMenu();
        $items = [];
        if ($todayMenu) {
            $menuService->syncSoldOut((int)$todayMenu['id']);
            $items = $menuService->getMenuItemsWithSales((int)$todayMenu['id']);
            // only show available items to public
            $items = array_values(array_filter($items, fn($i) => (int)$i['is_available'] === 1));
        }
        return view('public/menu', [
            'title' => 'Today\'s Menu',
            'menu' => $todayMenu,
            'items' => $items,
        ]);
    }

    public function reserve() {
        $menuService = new MenuService();
        $todayMenu = $menuService->getTodayMenu();
        $items = $todayMenu ? $menuService->getMenuItemsWithSales((int)$todayMenu['id']) : [];
        return view('public/reserve', [
            'title' => 'Reserve Food',
            'menu' => $todayMenu,
            'items' => $items,
        ]);
    }

    public function submitReservation() {
        $payload = $this->request->getJSON(true);
        if (!is_array($payload)) $payload = $this->request->getPost();
        $isApi = $this->request->isAJAX() || str_contains((string)$this->request->getHeaderLine('Content-Type'), 'application/json');

        // Honeypot (bots fill this). Silent accept.
        if (!empty($payload['website'])) {
            return $isApi ? $this->response->setJSON(['success'=>true,'message'=>'Reservation submitted.']) : redirect()->to(site_url('reserve'))->with('success', 'Reservation submitted! We will confirm your reservation shortly.');
        }

        $rules = [
            'customer_name' => 'required|min_length[2]|max_length[150]',
            'phone' => 'permit_empty|max_length[50]',
            'reservation_date' => 'required|valid_date[Y-m-d]',
            'reservation_time' => 'permit_empty',
            'party_size' => 'permit_empty|integer',
        ];
        // Validate against payload array.
        $val = \Config\Services::validation();
        $val->setRules($rules);
        if (!$val->run($payload)) {
            $msg = implode(' ', $val->getErrors());
            return $isApi ? $this->response->setStatusCode(422)->setJSON(['success'=>false,'message'=>$msg]) : redirect()->back()->withInput()->with('error', $msg);
        }
        $date = $payload['reservation_date'];
        if ($date < date('Y-m-d')) {
            $msg = 'Reservation date cannot be in the past.';
            return $isApi ? $this->response->setStatusCode(422)->setJSON(['success'=>false,'message'=>$msg]) : redirect()->back()->withInput()->with('error', $msg);
        }
        $id = (new ReservationModel())->insert([
            'customer_name' => trim((string)($payload['customer_name'] ?? '')),
            'phone' => trim((string)($payload['phone'] ?? '')) ?: null,
            'reservation_date' => $date,
            'reservation_time' => ($payload['reservation_time'] ?? null) ?: null,
            'party_size' => max(1, (int)($payload['party_size'] ?? 1)),
            'items_note' => trim((string)($payload['items_note'] ?? '')) ?: null,
            'status' => 'pending',
            'notes' => null,
        ], true);

        if ($isApi) {
            return $this->response->setJSON(['success'=>true,'message'=>'Reservation submitted.','data'=>['id'=>$id]]);
        }
        return redirect()->to(site_url('reserve'))->with('success', 'Reservation submitted! We will confirm your reservation shortly.');
    }
}
