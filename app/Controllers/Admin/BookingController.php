<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\BookingModel;
use App\Models\FieldModel;
use App\Models\PaymentModel;

class BookingController extends BaseController
{
    protected BookingModel $bookingModel;
    protected FieldModel $fieldModel;
    protected PaymentModel $paymentModel;
    protected ActivityLogModel $logModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->fieldModel   = new FieldModel();
        $this->paymentModel = new PaymentModel();
        $this->logModel     = new ActivityLogModel();
    }

    public function index()
    {
        $perPage = 20;
        $page    = max(1, (int) ($this->request->getGet('page') ?? 1));
        $offset  = ($page - 1) * $perPage;

        $validStatuses = ['pending','confirmed','checkin','checkout','noshow','cancelled','expired'];
        $statusFilter  = $this->request->getGet('status');
        $rawFieldId    = (int) ($this->request->getGet('field_id') ?? 0);
        $filters = [
            'status'   => in_array($statusFilter, $validStatuses, true) ? $statusFilter : '',
            'field_id' => $rawFieldId > 0 ? $rawFieldId : '',   // '' bukan null agar tidak hilang saat http_build_query
            'search'   => trim($this->request->getGet('q') ?? ''),
        ];

        $total      = $this->bookingModel->countBookings(null, $filters);
        $bookings   = $this->bookingModel->getBookingsWithDetails(null, $filters, $perPage, $offset);
        $totalPages = max(1, (int) ceil($total / $perPage));

        return view('admin/bookings/index', [
            'title'      => 'Manajemen Booking',
            'bookings'   => $bookings,
            'fields'     => $this->fieldModel->getActiveFields(),
            'filters'    => $filters,
            'total'      => $total,
            'perPage'    => $perPage,
            'page'       => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function create()
    {
        return view('admin/bookings/create', [
            'title'  => 'Booking Walk-In',
            'fields' => $this->fieldModel->getActiveFields(),
        ]);
    }

    public function store()
    {
        $rules = [
            'field_id'      => 'required|is_natural_no_zero',
            'customer_name' => 'required|min_length[3]',
            'customer_phone' => 'required|min_length[10]',
            'booking_date'  => 'required|valid_date',
            'start_time'    => 'required',
            'duration'      => 'required|is_natural_no_zero|less_than_equal_to[6]',
            'payment_method' => 'required|in_list[transfer,qris,cash]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fieldId   = (int) $this->request->getPost('field_id');
        $field     = $this->fieldModel->find($fieldId);
        $date      = $this->request->getPost('booking_date');
        $startTime = $this->request->getPost('start_time');
        $duration  = (int) $this->request->getPost('duration');

        // Validate field DULU sebelum akses field['price_per_hour']
        if (! $field || ! $field['is_active']) {
            return redirect()->back()->withInput()->with('error', 'Lapangan tidak tersedia.');
        }

        $endTime    = date('H:i:s', strtotime($startTime) + ($duration * 3600));
        $totalPrice = (float) $field['price_per_hour'] * $duration;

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

        // Check double booking
        if ($this->bookingModel->isDoubleBooked($fieldId, $date, $startTime, $endTime)) {
            return redirect()->back()->withInput()->with('error', 'Lapangan sudah dipesan pada jam tersebut.');
        }

        // expired_at cerdas: MIN(+24jam, waktu_main - 30mnt), minimal +15mnt
        $settingModel   = new \App\Models\SettingModel();
        $settingHours   = (int) $settingModel->getValue('booking_expired_hours', '24');
        $expiredDefault = time() + ($settingHours * 3600);
        $playStartTs    = strtotime($date . ' ' . $startTime);
        $deadlinePlay   = $playStartTs - (30 * 60);
        $expiredTs      = max(min($expiredDefault, $deadlinePlay), time() + (15 * 60));
        $expiredAt      = date('Y-m-d H:i:s', $expiredTs);

        $paymentMethod = $this->request->getPost('payment_method');
        $bookingCode   = $this->bookingModel->generateBookingCode();
        $bookingStatus = $paymentMethod === 'cash' ? 'confirmed' : 'pending';

        $bookingId   = $this->bookingModel->insert([
            'booking_code'   => $bookingCode,
            'field_id'       => $fieldId,
            'customer_name'  => $this->request->getPost('customer_name'),
            'customer_phone' => $this->request->getPost('customer_phone'),
            'booking_date'   => $date,
            'start_time'     => $startTime,
            'end_time'       => $endTime,
            'duration'       => $duration,
            'total_price'    => $totalPrice,
            'booking_type'   => 'walkin',
            'status'         => $bookingStatus,
            'notes'          => $this->request->getPost('notes'),
            'expired_at'     => $paymentMethod !== 'cash' ? $expiredAt : null,
            'created_by'     => session()->get('user_id'),
        ]);

        // Create payment record
        $this->paymentModel->insert([
            'booking_id'     => $bookingId,
            'payment_method' => $paymentMethod,
            'amount'         => $totalPrice,
            'status'         => $paymentMethod === 'cash' ? 'verified' : 'pending',
            'verified_by'    => $paymentMethod === 'cash' ? session()->get('user_id') : null,
            'verified_at'    => $paymentMethod === 'cash' ? date('Y-m-d H:i:s') : null,
        ]);

        $this->logModel->log('BOOKING_WALKIN', "Booking walk-in dibuat: $bookingCode", session()->get('user_id'));

        return redirect()->to('/admin/bookings')->with('success', "Booking $bookingCode berhasil dibuat.");
    }

    public function detail(int $id)
    {
        $booking = $this->bookingModel->getBookingDetail($id);
        if (! $booking) {
            return redirect()->to('/admin/bookings')->with('error', 'Booking tidak ditemukan.');
        }

        return view('admin/bookings/detail', ['title' => 'Detail Booking', 'booking' => $booking]);
    }

    public function checkin(int $id)
    {
        $booking = $this->bookingModel->find($id);
        if (! $booking || $booking['status'] !== 'confirmed') {
            return $this->response->setJSON(['success' => false, 'message' => 'Booking tidak valid untuk check-in.']);
        }

        $startTs = strtotime($booking['booking_date'] . ' ' . $booking['start_time']);
        $endTs   = strtotime($booking['booking_date'] . ' ' . $booking['end_time']);

        // Tolak check-in jika belum waktunya bermain
        if (time() < $startTs) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Belum bisa check-in. Waktu bermain dimulai pukul '
                             . date('H:i', $startTs) . ' (' . date('d/m/Y', $startTs) . ').',
            ]);
        }

        // Tolak check-in jika waktu bermain sudah habis
        if (time() > $endTs) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tidak dapat check-in: waktu bermain sudah berakhir pukul '
                             . date('H:i', $endTs) . '. Gunakan No-Show jika customer tidak datang.',
            ]);
        }

        $this->bookingModel->update($id, ['status' => 'checkin', 'checkin_at' => date('Y-m-d H:i:s')]);
        $this->logModel->log('CHECKIN', "Check-in booking: {$booking['booking_code']}", session()->get('user_id'));

        return $this->response->setJSON(['success' => true, 'message' => 'Check-in berhasil.']);
    }

    public function checkout(int $id)
    {
        $booking = $this->bookingModel->find($id);
        if (! $booking || $booking['status'] !== 'checkin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Booking tidak valid untuk check-out.']);
        }

        $this->bookingModel->update($id, ['status' => 'checkout', 'checkout_at' => date('Y-m-d H:i:s')]);
        $this->logModel->log('CHECKOUT', "Check-out booking: {$booking['booking_code']}");

        return $this->response->setJSON(['success' => true, 'message' => 'Check-out berhasil.']);
    }

    public function cancel(int $id)
    {
        $booking = $this->bookingModel->find($id);
        $nonCancellable = ['checkout', 'cancelled', 'expired', 'checkin'];
        if (! $booking || in_array($booking['status'], $nonCancellable)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Booking tidak dapat dibatalkan (status: ' . ($booking['status'] ?? '-') . ').',
            ]);
        }

        $this->bookingModel->update($id, ['status' => 'cancelled']);

        // Revert payment: jika masih pending → rejected; jika verified → tandai catatan refund diperlukan
        $payment = $this->paymentModel->where('booking_id', $id)->orderBy('id', 'DESC')->first();
        if ($payment) {
            if ($payment['status'] === 'pending') {
                $this->paymentModel->update($payment['id'], [
                    'status' => 'rejected',
                    'notes'  => 'Booking dibatalkan oleh admin.',
                ]);
            } elseif ($payment['status'] === 'verified') {
                // Tandai dengan notes bahwa refund perlu diproses manual
                $this->paymentModel->update($payment['id'], [
                    'notes' => ($payment['notes'] ? $payment['notes'] . ' | ' : '') .
                               'PERLU REFUND: booking dibatalkan admin setelah payment verified.',
                ]);
            }
        }

        $adminName = session()->get('name');
        $this->logModel->log('CANCEL_BOOKING',
            "Booking {$booking['booking_code']} dibatalkan oleh admin {$adminName}.",
            session()->get('user_id')
        );

        return $this->response->setJSON(['success' => true, 'message' => 'Booking berhasil dibatalkan.']);
    }

    public function noshow(int $id)
    {
        $booking = $this->bookingModel->find($id);
        if (! $booking || $booking['status'] !== 'confirmed') {
            return $this->response->setJSON(['success' => false, 'message' => 'Booking tidak valid.']);
        }

        $this->bookingModel->update($id, ['status' => 'noshow']);
        $this->logModel->log('NOSHOW', "Booking no-show: {$booking['booking_code']}");

        return $this->response->setJSON(['success' => true, 'message' => 'Status no-show berhasil diset.']);
    }

    public function checkAvailability()
    {
        $fieldId = $this->request->getGet('field_id');
        $date    = $this->request->getGet('date');

        if (! $fieldId || ! $date) {
            return $this->response->setJSON(['success' => false]);
        }

        $bookings = $this->bookingModel
            ->where('field_id', $fieldId)
            ->where('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed', 'checkin'])
            ->findAll();

        $slots = [];
        foreach ($bookings as $b) {
            $slots[] = ['start' => $b['start_time'], 'end' => $b['end_time']];
        }

        return $this->response->setJSON(['success' => true, 'booked_slots' => $slots]);
    }

    public function whatsapp(int $id)
    {
        $booking = $this->bookingModel->getBookingDetail($id);
        if (! $booking) {
            return redirect()->back();
        }

        $settingModel = new \App\Models\SettingModel();
        $template     = $settingModel->getValue('whatsapp_template');
        $phone        = $booking['customer_phone'];

        $message = str_replace(
            ['{nama}', '{kode}', '{lapangan}', '{tanggal}', '{jam}', '{total}'],
            [
                $booking['customer_name'],
                $booking['booking_code'],
                $booking['field_name'],
                date('d/m/Y', strtotime($booking['booking_date'])),
                date('H:i', strtotime($booking['start_time'])) . ' - ' . date('H:i', strtotime($booking['end_time'])),
                number_format($booking['total_price'], 0, ',', '.'),
            ],
            $template
        );

        $waPhone = preg_replace('/^0/', '62', $phone);
        $waPhone = preg_replace('/[^0-9]/', '', $waPhone);
        $url     = "https://wa.me/$waPhone?text=" . urlencode($message);

        return redirect()->to($url);
    }
}
