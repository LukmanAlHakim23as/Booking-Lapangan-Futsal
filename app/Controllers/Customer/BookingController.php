<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\BookingModel;
use App\Models\FieldModel;
use App\Models\PaymentModel;
use App\Models\SettingModel;

class BookingController extends BaseController
{
    protected BookingModel $bookingModel;
    protected FieldModel $fieldModel;
    protected PaymentModel $paymentModel;
    protected SettingModel $settingModel;
    protected ActivityLogModel $logModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->fieldModel   = new FieldModel();
        $this->paymentModel = new PaymentModel();
        $this->settingModel = new SettingModel();
        $this->logModel     = new ActivityLogModel();
    }

    public function index()
    {
        return view('customer/bookings/create', [
            'title'    => 'Booking Lapangan',
            'fields'   => $this->fieldModel->getActiveFields(),
            'settings' => $this->settingModel->getAllSettings(),
        ]);
    }

    public function check()
    {
        $fieldId   = (int) $this->request->getPost('field_id');
        $date      = $this->request->getPost('booking_date');
        $startTime = $this->request->getPost('start_time');
        $duration  = (int) $this->request->getPost('duration');

        if (! $fieldId || ! $date || ! $startTime || $duration < 1) {
            return $this->response->setJSON(['available' => false, 'message' => 'Data tidak lengkap.']);
        }

        $field = $this->fieldModel->find($fieldId);
        if (! $field || ! $field['is_active']) {
            return $this->response->setJSON(['available' => false, 'message' => 'Lapangan tidak tersedia.']);
        }

        $openH  = (int) date('G', strtotime($field['open_time']));
        $closeH = (int) date('G', strtotime($field['close_time']));
        $startH = (int) date('G', strtotime($startTime));
        $endH   = $startH + $duration;

        if ($startH < $openH || $startH >= $closeH) {
            return $this->response->setJSON(['available' => false, 'message' => 'Jam mulai di luar jam operasional lapangan.']);
        }
        if ($endH > $closeH) {
            return $this->response->setJSON(['available' => false, 'message' => 'Jam selesai melebihi jam tutup lapangan. Kurangi durasi.']);
        }

        $endTime  = date('H:i:s', strtotime($startTime) + ($duration * 3600));
        $isBooked = $this->bookingModel->isDoubleBooked($fieldId, $date, $startTime, $endTime);

        return $this->response->setJSON([
            'available' => ! $isBooked,
            'message'   => $isBooked ? 'Lapangan sudah dipesan pada jam tersebut.' : 'Lapangan tersedia!',
        ]);
    }

    public function store()
    {
        $rules = [
            'field_id'       => 'required|is_natural_no_zero',
            'booking_date'   => 'required|valid_date',
            'start_time'     => 'required',
            'duration'       => 'required|is_natural_no_zero|less_than_equal_to[6]',
            'payment_method' => 'required|in_list[transfer,qris]',
            'phone'          => 'required|min_length[9]|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId    = session()->get('user_id');
        $fieldId   = (int) $this->request->getPost('field_id');
        $field     = $this->fieldModel->find($fieldId);
        $date      = $this->request->getPost('booking_date');
        $startTime = $this->request->getPost('start_time');
        $duration  = (int) $this->request->getPost('duration');

        // Validate field DULU sebelum akses field['price_per_hour']
        if (! $field || ! $field['is_active']) {
            return redirect()->back()->withInput()->with('error', 'Lapangan tidak tersedia.');
        }

        $endTime  = date('H:i:s', strtotime($startTime) + ($duration * 3600));
        $total    = (float) $field['price_per_hour'] * $duration;

        // Hitung expired_at secara cerdas:
        // expired = MIN(sekarang + setting_jam, waktu_main - 30 menit)
        // → customer wajib bayar sebelum main, tidak perlu tunggu 24 jam penuh
        $settingHours    = (int) $this->settingModel->getValue('booking_expired_hours', '24');
        $expiredDefault  = time() + ($settingHours * 3600);
        $playStartTs     = strtotime($date . ' ' . $startTime);
        $deadlinePlay    = $playStartTs - (30 * 60); // 30 menit sebelum main
        // Pakai yang lebih kecil: jika main dalam waktu dekat, deadline dipercepat
        $expiredTs       = min($expiredDefault, $deadlinePlay);
        // Tapi minimal 15 menit dari sekarang agar customer sempat bayar
        $expiredTs       = max($expiredTs, time() + (15 * 60));
        $expiredAt       = date('Y-m-d H:i:s', $expiredTs);

        // Validate not in the past
        if (strtotime("$date $startTime") < time()) {
            return redirect()->back()->withInput()->with('error', 'Tidak dapat booking waktu yang sudah lewat.');
        }

        // Validate start_time within field open hours
        $openH  = (int) date('G', strtotime($field['open_time']));
        $closeH = (int) date('G', strtotime($field['close_time']));
        $startH = (int) date('G', strtotime($startTime));
        $endH   = $startH + $duration;

        if ($startH < $openH || $startH >= $closeH) {
            return redirect()->back()->withInput()->with('error', 'Jam mulai di luar jam operasional lapangan (' . date('H:i', strtotime($field['open_time'])) . '–' . date('H:i', strtotime($field['close_time'])) . ').');
        }

        if ($endH > $closeH) {
            return redirect()->back()->withInput()->with('error', 'Jam selesai (' . ($endH < 10 ? '0' . $endH : $endH) . ':00) melebihi jam tutup lapangan (' . date('H:i', strtotime($field['close_time'])) . '). Kurangi durasi.');
        }

        // Double booking check
        if ($this->bookingModel->isDoubleBooked($fieldId, $date, $startTime, $endTime)) {
            return redirect()->back()->withInput()->with('error', 'Lapangan sudah dipesan pada jam tersebut.');
        }

        $bookingCode = $this->bookingModel->generateBookingCode();
        $bookingId   = $this->bookingModel->insert([
            'booking_code'   => $bookingCode,
            'user_id'        => $userId,
            'field_id'       => $fieldId,
            'customer_name'  => session()->get('name'),
            'customer_phone' => $this->request->getPost('phone') ?? '',
            'booking_date'   => $date,
            'start_time'     => $startTime,
            'end_time'       => $endTime,
            'duration'       => $duration,
            'total_price'    => $total,
            'booking_type'   => 'online',
            'status'         => 'pending',
            'notes'          => $this->request->getPost('notes'),
            'expired_at'     => $expiredAt,
            'created_by'     => $userId,
        ]);

        $this->paymentModel->insert([
            'booking_id'     => $bookingId,
            'payment_method' => $this->request->getPost('payment_method'),
            'amount'         => $total,
            'status'         => 'pending',
        ]);

        $this->logModel->log('BOOKING_CREATE', "Booking online dibuat: $bookingCode");

        return redirect()->to("/customer/booking/detail/$bookingId")->with('success', "Booking $bookingCode berhasil! Silakan upload bukti pembayaran.");
    }

    public function history()
    {
        $userId  = session()->get('user_id');
        $perPage = 10;
        $page    = max(1, (int) ($this->request->getGet('page') ?? 1));
        $offset  = ($page - 1) * $perPage;

        $validStatuses = ['pending', 'confirmed', 'checkin', 'checkout', 'noshow', 'cancelled', 'expired'];
        $status = $this->request->getGet('status') ?? '';
        if (! in_array($status, $validStatuses, true)) $status = '';

        $filters = ['status' => $status, 'search' => ''];
        $total   = $this->bookingModel->countBookings($userId, $filters);
        $bookings = $this->bookingModel->getBookingsWithDetails($userId, $filters, $perPage, $offset);

        return view('customer/bookings/history', [
            'title'      => 'Riwayat Booking',
            'bookings'   => $bookings,
            'status'     => $status,
            'total'      => $total,
            'perPage'    => $perPage,
            'page'       => $page,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ]);
    }

    public function detail(int $id)
    {
        $booking = $this->bookingModel->getBookingDetail($id);
        if (! $booking || $booking['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/booking/history')->with('error', 'Booking tidak ditemukan.');
        }

        // Notifikasi terbaru untuk booking ini
        $logModel = new \App\Models\ActivityLogModel();
        $notifs   = $logModel->getCustomerNotifications(session()->get('user_id'), 5);
        // Filter hanya notif untuk booking ini (cek booking_code di description)
        $bookingNotifs = array_filter($notifs, function ($n) use ($booking) {
            return strpos($n['description'], $booking['booking_code']) !== false;
        });

        return view('customer/bookings/detail', [
            'title'    => 'Detail Booking',
            'booking'  => $booking,
            'settings' => $this->settingModel->getAllSettings(),
            'notifs'   => array_values($bookingNotifs),
        ]);
    }

    public function cancel(int $id)
    {
        $booking = $this->bookingModel->find($id);
        if (! $booking || $booking['user_id'] != session()->get('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Booking tidak ditemukan.']);
        }
        // Customer hanya bisa cancel booking yang masih pending
        if ($booking['status'] !== 'pending') {
            return $this->response->setJSON(['success' => false, 'message' => 'Hanya booking berstatus pending yang dapat dibatalkan.']);
        }

        $this->bookingModel->update($id, ['status' => 'cancelled']);

        // Revert payment yang belum terverifikasi → tandai cancelled/rejected
        $payment = $this->paymentModel->where('booking_id', $id)->orderBy('id', 'DESC')->first();
        if ($payment && $payment['status'] === 'pending') {
            $this->paymentModel->update($payment['id'], [
                'status' => 'rejected',
                'notes'  => 'Booking dibatalkan oleh customer.',
            ]);
        }

        $this->logModel->log('BOOKING_CANCEL', "Booking dibatalkan oleh customer: {$booking['booking_code']}", session()->get('user_id'));
        return $this->response->setJSON(['success' => true, 'message' => 'Booking berhasil dibatalkan.']);
    }

    public function edit(int $id)
    {
        $booking = $this->bookingModel->find($id);
        if (! $booking || $booking['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/booking/history')->with('error', 'Booking tidak ditemukan.');
        }
        if ($booking['status'] !== 'pending') {
            return redirect()->to('/customer/booking/detail/' . $id)
                ->with('error', 'Booking hanya bisa diubah selama status masih Pending.');
        }

        // Tidak boleh ubah jika < 30 menit sebelum main
        $startTs  = strtotime($booking['booking_date'] . ' ' . $booking['start_time']);
        $minBefore = 30 * 60; // 30 menit
        if (($startTs - time()) < $minBefore) {
            return redirect()->to('/customer/booking/detail/' . $id)
                ->with('error', 'Booking tidak bisa diubah kurang dari 30 menit sebelum waktu bermain.');
        }

        $fields = $this->fieldModel->getActiveFields();
        return view('customer/bookings/edit', [
            'title'   => 'Ubah Booking',
            'booking' => $booking,
            'fields'  => $fields,
        ]);
    }

    public function editStore(int $id)
    {
        $booking = $this->bookingModel->find($id);
        if (! $booking || $booking['user_id'] != session()->get('user_id')) {
            return redirect()->back()->with('error', 'Booking tidak ditemukan.');
        }
        if ($booking['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Booking hanya bisa diubah selama status masih Pending.');
        }

        $startTs  = strtotime($booking['booking_date'] . ' ' . $booking['start_time']);
        if (($startTs - time()) < 30 * 60) {
            return redirect()->back()->with('error', 'Booking tidak bisa diubah kurang dari 30 menit sebelum waktu bermain.');
        }

        $newFieldId   = (int) $this->request->getPost('field_id');
        $newPayMethod = $this->request->getPost('payment_method');
        $newDate      = $this->request->getPost('booking_date');
        $newStartTime = $this->request->getPost('start_time');
        $newDuration  = (int) $this->request->getPost('duration');

        // Validasi dasar
        if (! $newFieldId || ! in_array($newPayMethod, ['transfer', 'qris', 'cash'])) {
            return redirect()->back()->with('error', 'Data tidak valid.');
        }
        if (! $newDate || ! $newStartTime || $newDuration < 1 || $newDuration > 6) {
            return redirect()->back()->with('error', 'Tanggal, jam, dan durasi wajib diisi (maks. 6 jam).');
        }

        $newField = $this->fieldModel->find($newFieldId);
        if (! $newField || ! $newField['is_active']) {
            return redirect()->back()->with('error', 'Lapangan tidak tersedia.');
        }

        // Hitung end_time baru
        $newEndTime = date('H:i:s', strtotime($newStartTime) + ($newDuration * 3600));

        // Validasi tidak di masa lalu
        if (strtotime("$newDate $newStartTime") < time()) {
            return redirect()->back()->with('error', 'Tidak dapat booking waktu yang sudah lewat.');
        }

        // Validasi jam operasional lapangan
        $openH  = (int) date('G', strtotime($newField['open_time']));
        $closeH = (int) date('G', strtotime($newField['close_time']));
        $startH = (int) date('G', strtotime($newStartTime));
        $endH   = $startH + $newDuration;

        if ($startH < $openH || $startH >= $closeH) {
            return redirect()->back()->with('error',
                'Jam mulai di luar jam operasional lapangan (' .
                date('H:i', strtotime($newField['open_time'])) . '–' .
                date('H:i', strtotime($newField['close_time'])) . ').'
            );
        }
        if ($endH > $closeH) {
            return redirect()->back()->with('error',
                'Jam selesai melebihi jam tutup lapangan (' .
                date('H:i', strtotime($newField['close_time'])) . '). Kurangi durasi.'
            );
        }

        // Pastikan setelah diubah masih min. 30 menit dari sekarang
        if ((strtotime("$newDate $newStartTime") - time()) < 30 * 60) {
            return redirect()->back()->with('error', 'Waktu bermain baru harus minimal 30 menit dari sekarang.');
        }

        // Cek double booking (exclude booking ini sendiri)
        if ($this->bookingModel->isDoubleBooked($newFieldId, $newDate, $newStartTime, $newEndTime, $id)) {
            return redirect()->back()->with('error', 'Lapangan sudah dipesan pada jam tersebut.');
        }

        // Hitung ulang harga & expired_at
        $newTotal = (float) $newField['price_per_hour'] * $newDuration;

        $settingHours   = (int) $this->settingModel->getValue('booking_expired_hours', '24');
        $expiredDefault = time() + ($settingHours * 3600);
        $playStartTs    = strtotime("$newDate $newStartTime");
        $deadlinePlay   = $playStartTs - (30 * 60);
        $expiredTs      = max(min($expiredDefault, $deadlinePlay), time() + (15 * 60));
        $expiredAt      = date('Y-m-d H:i:s', $expiredTs);

        // Update booking
        $this->bookingModel->update($id, [
            'field_id'     => $newFieldId,
            'booking_date' => $newDate,
            'start_time'   => $newStartTime,
            'end_time'     => $newEndTime,
            'duration'     => $newDuration,
            'total_price'  => $newTotal,
            'expired_at'   => $expiredAt,
        ]);

        // Update payment method & amount
        $payment = $this->paymentModel->where('booking_id', $id)->orderBy('id', 'DESC')->first();
        if ($payment) {
            $this->paymentModel->update($payment['id'], [
                'payment_method' => $newPayMethod,
                'amount'         => $newTotal,
                'status'         => 'pending',
                'proof_image'    => null,
            ]);
        } else {
            $this->paymentModel->insert([
                'booking_id'     => $id,
                'payment_method' => $newPayMethod,
                'amount'         => $newTotal,
                'status'         => 'pending',
            ]);
        }

        $this->logModel->log('BOOKING_EDIT',
            "Customer mengubah booking {$booking['booking_code']}: lapangan → {$newField['name']}, " .
            "tanggal → {$newDate}, jam → {$newStartTime}–{$newEndTime} ({$newDuration} jam), metode → {$newPayMethod}",
            session()->get('user_id')
        );

        return redirect()->to('/customer/booking/detail/' . $id)
            ->with('success', 'Booking berhasil diperbarui.');
    }

    public function uploadPayment(int $id)
    {
        $booking = $this->bookingModel->find($id);

        if (!$booking || $booking['user_id'] != session()->get('user_id')) {
            return redirect()->back()->with(
                'error',
                'Booking tidak ditemukan.'
            );
        }

        $payment = $this->paymentModel
            ->where('booking_id', $id)
            ->orderBy('id', 'DESC')
            ->first();

        $payStatus = $payment['status'] ?? '';

        // Validasi status booking
        if (!in_array($booking['status'], ['pending', 'confirmed'])) {
            return redirect()->back()->with(
                'error',
                'Booking sudah ' . $booking['status'] . ', tidak bisa upload bukti pembayaran.'
            );
        }

        // Sudah diverifikasi
        if ($payStatus === 'verified') {
            return redirect()->back()->with(
                'error',
                'Pembayaran sudah diverifikasi.'
            );
        }

        // Ambil file upload
        $file = $this->request->getFile('proof_image');

        if (!$file) {
            return redirect()->back()->with(
                'error',
                'Field file proof_image tidak ditemukan.'
            );
        }

        if ($file->getError() === UPLOAD_ERR_NO_FILE) {
            return redirect()->back()->with(
                'error',
                'Silakan pilih file terlebih dahulu.'
            );
        }

        if (!$file->isValid()) {
            return redirect()->back()->with(
                'error',
                'Upload gagal: ' . $file->getErrorString()
            );
        }

        if ($file->hasMoved()) {
            return redirect()->back()->with(
                'error',
                'File sudah diproses sebelumnya.'
            );
        }

        // Validasi ekstensi
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        $ext = strtolower($file->getExtension());

        if (!in_array($ext, $allowedExt)) {
            return redirect()->back()->with(
                'error',
                'Format file harus JPG, JPEG, PNG, GIF atau WEBP.'
            );
        }

        // Maksimal 5MB
        if ($file->getSize() > (5 * 1024 * 1024)) {
            return redirect()->back()->with(
                'error',
                'Ukuran file maksimal 5 MB.'
            );
        }

        // Folder upload
        $uploadDir = FCPATH . 'uploads/payment_proofs/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $newFileName = 'proof_' . $id . '_' . time() . '.' . $ext;

        try {

            $file->move($uploadDir, $newFileName);

            if (!file_exists($uploadDir . $newFileName)) {
                return redirect()->back()->with(
                    'error',
                    'File gagal disimpan ke server.'
                );
            }
        } catch (\Throwable $e) {

            return redirect()->back()->with(
                'error',
                'Upload gagal: ' . $e->getMessage()
            );
        }

        // Hapus file lama
        if ($payment && !empty($payment['proof_image'])) {

            $oldFile = $uploadDir . $payment['proof_image'];

            if (file_exists($oldFile)) {
                @unlink($oldFile);
            }
        }

        // Update payment
        if ($payment) {

            $this->paymentModel->update($payment['id'], [
                'proof_image' => $newFileName,
                'status'      => 'pending',
            ]);
        } else {

            $this->paymentModel->insert([
                'booking_id'     => $id,
                'payment_method' => 'transfer',
                'amount'         => $booking['total_price'],
                'proof_image'    => $newFileName,
                'status'         => 'pending',
            ]);
        }

        $this->logModel->log(
            'PAYMENT_UPLOAD',
            "Bukti bayar diupload untuk booking: {$booking['booking_code']}",
            session()->get('user_id')
        );

        return redirect()->back()->with(
            'success',
            'Bukti pembayaran berhasil diupload dan menunggu verifikasi admin.'
        );
    }
}
