<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'role_id', 'name', 'username', 'email', 'password_hash', 'status', 'last_login_at',
        'reset_token_hash', 'reset_expires_at', 'password_changed_at',
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'role_id'  => 'required|is_natural_no_zero',
        'name'     => 'required|min_length[2]|max_length[100]',
        'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username,id,{id}]',
        'email'    => 'permit_empty|valid_email|max_length[150]',
        'status'   => 'required|in_list[active,inactive]',
    ];

    public function findActiveByUsername(string $username): ?array
    {
        $user = $this->select('users.*, roles.name as role_name, roles.slug as role_slug')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.username', $username)
            ->where('users.status', 'active')
            ->first();

        return $user ?: null;
    }

    public function getWithRole(int $id): ?array
    {
        $user = $this->select('users.*, roles.name as role_name, roles.slug as role_slug')
            ->join('roles', 'roles.id = users.role_id')
            ->find($id);

        return $user ?: null;
    }
}
