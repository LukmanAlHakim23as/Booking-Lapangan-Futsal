<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ActivityLogModel;

class UserController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $search    = $this->request->getGet('q');
        $role      = $this->request->getGet('role');

        $builder = $userModel->orderBy('created_at', 'DESC');
        if ($search) {
            $builder->groupStart()
                    ->like('name', $search)
                    ->orLike('email', $search)
                    ->orLike('phone', $search)
                    ->groupEnd();
        }
        if ($role && in_array($role, ['admin', 'customer'])) {
            $builder->where('role', $role);
        }

        return view('admin/users/index', [
            'title'  => 'Manajemen User',
            'users'  => $builder->findAll(),
            'search' => $search,
            'role'   => $role,
        ]);
    }

    public function create()
    {
        return view('admin/users/create', ['title' => 'Tambah User']);
    }

    public function store()
    {
        $userModel = new UserModel();
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'phone'    => 'required|min_length[9]|max_length[20]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,customer]',
        ];
        $messages = ['email' => ['is_unique' => 'Email sudah terdaftar.']];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel->insert([
            'name'      => trim($this->request->getPost('name')),
            'email'     => trim($this->request->getPost('email')),
            'phone'     => trim($this->request->getPost('phone')),
            'password'  => $this->request->getPost('password'),
            'role'      => $this->request->getPost('role'),
            'is_active' => 1,
        ]);

        return redirect()->to('/admin/users')->with('success', 'User berhasil ditambahkan.');
    }

    public function toggle(int $id)
    {
        $userModel = new UserModel();
        $user      = $userModel->find($id);
        if (! $user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User tidak ditemukan.']);
        }
        // Admin tidak bisa toggle diri sendiri
        if ($id === (int) session()->get('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tidak bisa menonaktifkan akun sendiri.']);
        }
        $newStatus = $user['is_active'] ? 0 : 1;
        $userModel->update($id, ['is_active' => $newStatus]);
        return $this->response->setJSON(['success' => true, 'status' => $newStatus]);
    }

    public function delete(int $id)
    {
        $userModel = new UserModel();
        $user      = $userModel->find($id);
        if (! $user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User tidak ditemukan.']);
        }
        // Admin tidak bisa menghapus diri sendiri
        if ($id === (int) session()->get('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tidak bisa menghapus akun sendiri.']);
        }
        // Admin tidak bisa menghapus admin lain (optional — hapus jika ingin superadmin bisa)
        if ($user['role'] === 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Tidak bisa menghapus akun admin.']);
        }
        $userModel->delete($id);
        return $this->response->setJSON(['success' => true, 'message' => 'User berhasil dihapus.']);
    }
}
