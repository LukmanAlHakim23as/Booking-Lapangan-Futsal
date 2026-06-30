<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\BookingModel;
use App\Models\FieldModel;

class FieldController extends BaseController
{
    protected FieldModel $fieldModel;
    protected ActivityLogModel $logModel;

    protected BookingModel $bookingModel;

    public function __construct()
    {
        $this->fieldModel   = new FieldModel();
        $this->bookingModel = new BookingModel();
        $this->logModel     = new ActivityLogModel();
    }

    public function index()
    {
        return view('admin/fields/index', [
            'title'  => 'Manajemen Lapangan',
            'fields' => $this->fieldModel->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/fields/form', ['title' => 'Tambah Lapangan', 'field' => null]);
    }

    public function store()
    {
        $rules = [
            'name'           => 'required|min_length[3]|max_length[100]',
            'type'           => 'required|in_list[indoor,outdoor]',
            'price_per_hour' => 'required|numeric|greater_than[0]',
            'open_time'      => 'required',
            'close_time'     => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $openTime  = $this->request->getPost('open_time');
        $closeTime = $this->request->getPost('close_time');
        if (strtotime($closeTime) <= strtotime($openTime)) {
            return redirect()->back()->withInput()->with('error', 'Jam tutup harus lebih besar dari jam buka.');
        }

        $imageName = null;
        $image     = $this->request->getFile('image');
        if ($image && $image->isValid() && ! $image->hasMoved()) {
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (! in_array($image->getMimeType(), $allowedMimes)) {
                return redirect()->back()->withInput()->with('error', 'Format foto harus JPG, PNG, GIF, atau WEBP.');
            }
            if ($image->getSize() > 3 * 1024 * 1024) {
                return redirect()->back()->withInput()->with('error', 'Ukuran foto maksimal 3MB.');
            }
            $imageName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/fields', $imageName);
        }

        $this->fieldModel->insert([
            'name'           => $this->request->getPost('name'),
            'description'    => $this->request->getPost('description'),
            'type'           => $this->request->getPost('type'),
            'price_per_hour' => $this->request->getPost('price_per_hour'),
            'image'          => $imageName,
            'open_time'      => $this->request->getPost('open_time'),
            'close_time'     => $this->request->getPost('close_time'),
            'is_active'      => 1,
        ]);

        $this->logModel->log('FIELD_CREATE', "Lapangan baru: {$this->request->getPost('name')}");

        return redirect()->to('/admin/fields')->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $field = $this->fieldModel->find($id);
        if (! $field) {
            return redirect()->to('/admin/fields')->with('error', 'Lapangan tidak ditemukan.');
        }

        return view('admin/fields/form', ['title' => 'Edit Lapangan', 'field' => $field]);
    }

    public function update(int $id)
    {
        $rules = [
            'name'           => 'required|min_length[3]',
            'type'           => 'required|in_list[indoor,outdoor]',
            'price_per_hour' => 'required|numeric|greater_than[0]',
            'open_time'      => 'required',
            'close_time'     => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $openTime  = $this->request->getPost('open_time');
        $closeTime = $this->request->getPost('close_time');
        if (strtotime($closeTime) <= strtotime($openTime)) {
            return redirect()->back()->withInput()->with('error', 'Jam tutup harus lebih besar dari jam buka.');
        }

        $field     = $this->fieldModel->find($id);
        if (! $field) {
            return redirect()->to('/admin/fields')->with('error', 'Lapangan tidak ditemukan.');
        }
        $imageName = $field['image'];

        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && ! $image->hasMoved()) {
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (! in_array($image->getMimeType(), $allowedMimes)) {
                return redirect()->back()->withInput()->with('error', 'Format foto harus JPG, PNG, GIF, atau WEBP.');
            }
            if ($image->getSize() > 3 * 1024 * 1024) {
                return redirect()->back()->withInput()->with('error', 'Ukuran foto maksimal 3MB.');
            }
            // Hapus foto lama
            if (! empty($field['image'])) {
                $oldPath = ROOTPATH . 'public/uploads/fields/' . $field['image'];
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $imageName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/fields', $imageName);
        }

        $this->fieldModel->update($id, [
            'name'           => $this->request->getPost('name'),
            'description'    => $this->request->getPost('description'),
            'type'           => $this->request->getPost('type'),
            'price_per_hour' => $this->request->getPost('price_per_hour'),
            'image'          => $imageName,
            'open_time'      => $this->request->getPost('open_time'),
            'close_time'     => $this->request->getPost('close_time'),
        ]);

        $this->logModel->log('FIELD_UPDATE', "Lapangan diupdate: {$field['name']}");

        return redirect()->to('/admin/fields')->with('success', 'Lapangan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $field = $this->fieldModel->find($id);
        if (! $field) {
            return $this->response->setJSON(['success' => false, 'message' => 'Lapangan tidak ditemukan.']);
        }

        // Cek ada booking aktif (pending/confirmed/checkin) - jangan hapus jika ada
        $activeBookings = $this->bookingModel
            ->where('field_id', $id)
            ->whereIn('status', ['pending', 'confirmed', 'checkin'])
            ->countAllResults();

        if ($activeBookings > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Lapangan tidak bisa dihapus karena masih ada {$activeBookings} booking aktif. Nonaktifkan lapangan terlebih dahulu.",
            ]);
        }

        // Hapus file image jika ada
        if (! empty($field['image'])) {
            $imgPath = ROOTPATH . 'public/uploads/fields/' . $field['image'];
            if (file_exists($imgPath)) {
                @unlink($imgPath);
            }
        }

        $this->fieldModel->delete($id);
        $this->logModel->log('FIELD_DELETE', "Lapangan dihapus: {$field['name']}");

        return $this->response->setJSON(['success' => true, 'message' => 'Lapangan berhasil dihapus.']);
    }

    public function toggle(int $id)
    {
        $field = $this->fieldModel->find($id);
        if (! $field) {
            return $this->response->setJSON(['success' => false]);
        }

        $newStatus = $field['is_active'] ? 0 : 1;
        $this->fieldModel->update($id, ['is_active' => $newStatus]);

        return $this->response->setJSON(['success' => true, 'status' => $newStatus]);
    }
}
