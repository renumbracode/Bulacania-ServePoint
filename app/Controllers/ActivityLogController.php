<?php
namespace App\Controllers;
use Config\Database;
class ActivityLogController extends BaseController {
    public function index() {
        $db = Database::connect();
        $logs = $db->table('audit_logs al')
            ->select('al.*, u.name as user_name')
            ->join('users u','u.id = al.user_id','left')
            ->orderBy('al.created_at','DESC')->limit(200)->get()->getResultArray();
        return view('reports/activity_logs', [
            'title'=>'Activity Logs','pageTitle'=>'Activity Logs','pageSubtitle'=>'System activity and audit trail.',
            'logs'=>$logs,
        ]);
    }
}
