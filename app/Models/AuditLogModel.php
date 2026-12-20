<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table            = 'audit_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'user_id', 'action', 'entity_type', 'entity_id', 'description',
        'old_values', 'new_values', 'ip_address', 'user_agent', 'created_at',
    ];
    protected $useTimestamps = false;

    public function log(array $data): int|false
    {
        $request = service('request');
        $payload = [
            'user_id'     => $data['user_id'] ?? session('user_id'),
            'action'      => $data['action'],
            'entity_type' => $data['entity_type'] ?? null,
            'entity_id'   => isset($data['entity_id']) ? (string) $data['entity_id'] : null,
            'description' => $data['description'] ?? null,
            'old_values'  => isset($data['old_values']) ? json_encode($data['old_values']) : null,
            'new_values'  => isset($data['new_values']) ? json_encode($data['new_values']) : null,
            'ip_address'  => method_exists($request, 'getIPAddress') ? $request->getIPAddress() : null,
            'user_agent'  => substr((string) ($request->getUserAgent() ?? ''), 0, 255),
            'created_at'  => date('Y-m-d H:i:s'),
        ];

        $this->insert($payload);
        return $this->getInsertID();
    }
}
