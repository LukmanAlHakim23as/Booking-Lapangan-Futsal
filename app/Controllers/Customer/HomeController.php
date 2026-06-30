<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\FieldModel;
use App\Models\SettingModel;

class HomeController extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            $role = session()->get('role');
            return redirect()->to($role === 'admin' ? '/admin/dashboard' : '/customer/dashboard');
        }

        $fieldModel   = new FieldModel();
        $settingModel = new SettingModel();

        return view('home', [
            'title'    => 'Selamat Datang',
            'fields'   => $fieldModel->getActiveFields(),
            'settings' => $settingModel->getAllSettings(),
        ]);
    }
}
