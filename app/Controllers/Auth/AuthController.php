<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\UserModel;

class AuthController extends BaseController
{
    protected UserModel $userModel;
    protected ActivityLogModel $logModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->logModel  = new ActivityLogModel();
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return $this->redirectByRole();
        }
        return view('auth/login', ['title' => 'Login']);
    }

    public function loginProcess()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim($this->request->getPost('email')));
        $password = $this->request->getPost('password');
        $user     = $this->userModel->findByEmail($email);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        $sessionData = [
            'user_id'   => $user['id'],
            'name'      => $user['name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
            'avatar'    => $user['avatar'],
            'logged_in' => true,
        ];

        // Regenerate session ID setelah login — cegah session fixation attack
        session()->regenerate(true);
        session()->set($sessionData);
        $this->logModel->log('LOGIN', "User {$user['name']} berhasil login", $user['id']);

        return $this->redirectByRole();
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return $this->redirectByRole();
        }
        return view('auth/register', ['title' => 'Daftar Akun']);
    }

    public function registerProcess()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'required|min_length[10]|max_length[20]',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        $messages = [
            'email' => ['is_unique' => 'Email sudah terdaftar.'],
            'confirm_password' => ['matches' => 'Konfirmasi password tidak cocok.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId = $this->userModel->insert([
            'name'     => trim($this->request->getPost('name')),
            'email'    => strtolower(trim($this->request->getPost('email'))),
            'phone'    => trim($this->request->getPost('phone')),
            'password' => $this->request->getPost('password'),
            'role'     => 'customer',
        ]);

        $this->logModel->log('REGISTER', "Customer baru terdaftar: {$this->request->getPost('name')}", $userId);

        return redirect()->to('/auth/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout()
    {
        $this->logModel->log('LOGOUT', 'User logout', session()->get('user_id'));
        session()->destroy();
        // Hapus cookie session lama sepenuhnya
        $sessionName = config('Session')->cookieName ?? session_name();
        if (isset($_COOKIE[$sessionName])) {
            setcookie($sessionName, '', time() - 3600, '/');
        }
        return redirect()->to('/auth/login')->with('success', 'Berhasil logout.');
    }

    private function redirectByRole(): \CodeIgniter\HTTP\RedirectResponse
    {
        $role = session()->get('role');
        if ($role === 'admin') {
            return redirect()->to('/admin/dashboard');
        }
        return redirect()->to('/customer/dashboard');
    }
}
