<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $user      = $userModel->find(session()->get('user_id'));
        return view('admin/profile/index', ['title' => 'Profil Admin', 'user' => $user]);
    }

    public function update()
    {
        $userModel = new UserModel();
        $userId    = session()->get('user_id');

        $rules = [
            'name'  => 'required|min_length[3]|max_length[100]',
            'phone' => 'required|min_length[9]|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'  => trim($this->request->getPost('name')),
            'phone' => trim($this->request->getPost('phone')),
        ];

        // Ganti password
        $newPassword = $this->request->getPost('new_password');
        if ($newPassword) {
            if (strlen($newPassword) < 6) {
                return redirect()->back()->withInput()->with('error', 'Password baru minimal 6 karakter.');
            }
            if ($newPassword !== $this->request->getPost('confirm_password')) {
                return redirect()->back()->withInput()->with('error', 'Konfirmasi password tidak cocok.');
            }
            $user = $userModel->find($userId);
            if (! password_verify($this->request->getPost('current_password'), $user['password'])) {
                return redirect()->back()->withInput()->with('error', 'Password lama tidak cocok.');
            }
            $data['password'] = $newPassword;
        }

        // Avatar upload
        $avatar = $this->request->getFile('avatar');
        if ($avatar && $avatar->isValid() && ! $avatar->hasMoved()) {
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (! in_array($avatar->getMimeType(), $allowedMimes)) {
                return redirect()->back()->withInput()->with('error', 'Format foto harus JPG, PNG, GIF, atau WEBP.');
            }
            if ($avatar->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()->withInput()->with('error', 'Ukuran foto maksimal 2MB.');
            }
            $user = $userModel->find($userId);
            if (! empty($user['avatar'])) {
                $oldPath = ROOTPATH . 'public/uploads/avatars/' . $user['avatar'];
                if (file_exists($oldPath)) @unlink($oldPath);
            }
            $avatarName = 'avatar_' . $userId . '_' . time() . '.' . $avatar->getExtension();
            @mkdir(ROOTPATH . 'public/uploads/avatars', 0755, true);
            $avatar->move(ROOTPATH . 'public/uploads/avatars', $avatarName);
            $data['avatar'] = $avatarName;
        }

        $userModel->update($userId, $data);
        session()->set('name', $data['name']);
        if (isset($data['avatar'])) {
            session()->set('avatar', $data['avatar']);
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
}
