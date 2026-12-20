<?php
namespace App\Controllers;
use App\Models\AuditLogModel;
use App\Models\ReservationModel;

class ReservationController extends BaseController {
    public function index() {
        $status = $this->request->getGet('status') ?: '';
        $model = new ReservationModel();
        if ($status !== '') $model->where('status', $status);
        $reservations = $model->orderBy('reservation_date','DESC')->orderBy('reservation_time','ASC')->orderBy('id','DESC')->limit(200)->findAll();
        return view('reservations/index', [
            'title'=>'Reservations','pageTitle'=>'Reservations','pageSubtitle'=>'Online food reservations from customers.',
            'reservations'=>$reservations,'status'=>$status,
        ]);
    }

    public function updateStatus($id) {
        $model = new ReservationModel();
        $r = $model->find((int)$id);
        if (!$r) return redirect()->back()->with('error','Reservation not found.');
        $status = $this->request->getPost('status');
        if (!in_array($status,['pending','confirmed','cancelled','completed'],true)) return redirect()->back()->with('error','Invalid status.');
        $model->update((int)$id, ['status'=>$status, 'notes'=>trim((string)$this->request->getPost('notes')) ?: $r['notes']]);
        (new AuditLogModel())->log(['action'=>'reservation.status_updated','entity_type'=>'reservation','entity_id'=>$id,'description'=>"Reservation #$id status -> $status"]);
        return redirect()->back()->with('success','Reservation updated.');
    }
}
