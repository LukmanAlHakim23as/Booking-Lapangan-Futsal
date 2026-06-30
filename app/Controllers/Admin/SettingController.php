<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class SettingController extends BaseController
{
    public function index()
    {
        $settingModel = new SettingModel();
        return view('admin/settings/index', [
            'title'    => 'Pengaturan',
            'settings' => $settingModel->getAllSettings(),
        ]);
    }

    public function update()
    {
        $settingModel = new SettingModel();

        // === VALIDASI DULU — sebelum simpan apapun ===

        // 1. booking_expired_hours
        $expiredHours = (int) ($this->request->getPost('booking_expired_hours') ?? 24);
        if ($expiredHours < 1 || $expiredHours > 168) {
            return redirect()->back()->withInput()
                ->with('error', 'Batas waktu expired harus antara 1–168 jam.');
        }

        // 2. Validasi QRIS jika ada upload
        $qris = $this->request->getFile('qris_image');
        if ($qris && $qris->isValid() && ! $qris->hasMoved()) {
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (! in_array($qris->getMimeType(), $allowedMimes)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Format QRIS harus JPG, PNG, GIF, atau WEBP.');
            }
            if ($qris->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()->withInput()
                    ->with('error', 'Ukuran QRIS maksimal 2MB.');
            }
        } else {
            $qris = null;
        }

        // === SIMPAN setelah semua validasi lolos ===

        $keys = [
            'app_name', 'app_phone', 'app_address',
            'bank_name', 'bank_account', 'bank_holder',
            'booking_expired_hours', 'whatsapp_template',
        ];
        foreach ($keys as $key) {
            $value = $this->request->getPost($key);
            if ($value !== null) {
                $settingModel->setValue($key, trim((string) $value));
            }
        }

        // Proses QRIS
        if ($qris !== null) {
            $oldQris = $settingModel->getValue('qris_image');
            if ($oldQris) {
                $oldPath = ROOTPATH . 'public/uploads/' . $oldQris;
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $name = 'qris_' . time() . '.' . $qris->getExtension();
            $qris->move(ROOTPATH . 'public/uploads', $name);
            $settingModel->setValue('qris_image', $name);
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
