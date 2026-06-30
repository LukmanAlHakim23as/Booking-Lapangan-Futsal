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
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'email', 'phone', 'password', 'role', 'avatar', 'is_active'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'name'  => 'required|min_length[3]|max_length[100]',
        'email' => 'required|valid_email|max_length[150]',
        'phone' => 'required|min_length[10]|max_length[20]',
        'role'  => 'required|in_list[admin,customer]',
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password']) && ! empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        }
        return $data;
    }

    public function findByEmail(string $email): ?array
    {
        // withDeleted(false) memastikan user yang di-soft-delete tidak bisa login
        return $this->where('email', $email)
                     ->where('is_active', 1)
                     ->where('deleted_at IS NULL', null, false)
                     ->first();
    }

    public function getCustomers()
    {
        return $this->where('role', 'customer')->findAll();
    }

    public function getAdmins()
    {
        return $this->where('role', 'admin')->findAll();
    }
}
