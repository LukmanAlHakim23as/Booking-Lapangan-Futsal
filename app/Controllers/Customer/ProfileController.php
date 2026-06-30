<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $user      = $userModel->find(session()->get('user_id'));
        return view('customer/profile/index', ['title' => 'Profil Saya', 'user' => $user]);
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

        $newPassword = $this->request->getPost('new_password');
        if ($newPassword) {
            if (strlen($newPassword) < 6) {
                return redirect()->back()->withInput()->with('error', 'Password baru minimal 6 karakter.');
            }
            $confirmPassword = $this->request->getPost('confirm_password');
            if ($newPassword !== $confirmPassword) {
                return redirect()->back()->withInput()->with('error', 'Konfirmasi password baru tidak cocok.');
            }
            $current = $this->request->getPost('current_password');
            $user    = $userModel->find($userId);
            if (! $user || ! password_verify($current, $user['password'])) {
                return redirect()->back()->withInput()->with('error', 'Password lama tidak cocok.');
            }
            $data['password'] = $newPassword;
        }

        $userModel->update($userId, $data);
        session()->set('name', $data['name']);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function uploadAvatar()
    {
        $userModel = new UserModel();
        $userId    = session()->get('user_id');

        $avatar = $this->request->getFile('avatar');
        if (! $avatar || ! $avatar->isValid() || $avatar->hasMoved()) {
            return redirect()->back()->with('error', 'Tidak ada file yang diupload.');
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (! in_array($avatar->getMimeType(), $allowedMimes)) {
            return redirect()->back()->with('error', 'Format foto harus JPG, PNG, GIF, atau WEBP.');
        }
        if ($avatar->getSize() > 2 * 1024 * 1024) {
            return redirect()->back()->with('error', 'Ukuran foto maksimal 2MB.');
        }

        $user = $userModel->find($userId);
        // Hapus avatar lama
        if (! empty($user['avatar'])) {
            $oldPath = ROOTPATH . 'public/uploads/avatars/' . $user['avatar'];
            if (file_exists($oldPath)) @unlink($oldPath);
        }

        @mkdir(ROOTPATH . 'public/uploads/avatars', 0755, true);
        $avatarName = 'avatar_' . $userId . '_' . time() . '.' . $avatar->getExtension();
        $avatar->move(ROOTPATH . 'public/uploads/avatars', $avatarName);

        $userModel->update($userId, ['avatar' => $avatarName]);
        session()->set('avatar', $avatarName);

        return redirect()->back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}
