<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['key', 'value', 'group_name', 'updated_at'];
    protected $useTimestamps    = false;

    public function getValue(string $key, mixed $default = null): mixed
    {
        $row = $this->where('key', $key)->first();
        return $row['value'] ?? $default;
    }

    public function setValue(string $key, mixed $value, string $group = 'general'): void
    {
        $existing = $this->where('key', $key)->first();
        $data = [
            'key'        => $key,
            'value'      => is_scalar($value) || $value === null ? $value : json_encode($value),
            'group_name' => $group,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $this->update($existing['id'], $data);
        } else {
            $this->insert($data);
        }
    }

    public function getMany(array $keys): array
    {
        $rows = $this->whereIn('key', $keys)->findAll();
        $out  = [];
        foreach ($rows as $row) {
            $out[$row['key']] = $row['value'];
        }
        foreach ($keys as $key) {
            if (! array_key_exists($key, $out)) {
                $out[$key] = null;
            }
        }
        return $out;
    }
}
