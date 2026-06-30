<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\BookingModel;
use App\Models\PaymentModel;

class PaymentController extends BaseController
{
    protected PaymentModel $paymentModel;
    protected BookingModel $bookingModel;
    protected ActivityLogModel $logModel;

    public function __construct()
    {
        $this->paymentModel = new PaymentModel();
        $this->bookingModel = new BookingModel();
        $this->logModel     = new ActivityLogModel();
    }

    public function index()
    {
        $perPage = 15;
        $page    = max(1, (int) ($this->request->getGet('page') ?? 1));
        $offset  = ($page - 1) * $perPage;

        $validStatuses = ['pending', 'verified', 'rejected'];
        $statusTab = $this->request->getGet('status') ?? 'pending';
        if (! in_array($statusTab, $validStatuses, true)) $statusTab = 'pending';

        $filters = [
            'status'    => $statusTab,
            'search'    => trim($this->request->getGet('q') ?? ''),
            'date_from' => $this->request->getGet('date_from') ?? '',
            'date_to'   => $this->request->getGet('date_to') ?? '',
        ];

        // Counts per tab
        $counts = [
            'pending'  => $this->paymentModel->countPayments(['status' => 'pending']),
            'verified' => $this->paymentModel->countPayments(['status' => 'verified']),
            'rejected' => $this->paymentModel->countPayments(['status' => 'rejected']),
        ];

        $total    = $this->paymentModel->countPayments($filters);
        $payments = $this->paymentModel->getFilteredPayments($filters, $perPage, $offset);

        return view('admin/payments/index', [
            'title'      => 'Pembayaran',
            'payments'   => $payments,
            'filters'    => $filters,
            'statusTab'  => $statusTab,
            'counts'     => $counts,
            'total'      => $total,
            'perPage'    => $perPage,
            'page'       => $page,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ]);
    }

    public function verify(int $id)
    {
        $payment = $this->paymentModel->find($id);
        if (! $payment) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pembayaran tidak ditemukan.']);
        }
        if ($payment['status'] === 'verified') {
            return $this->response->setJSON(['success' => false, 'message' => 'Pembayaran sudah terverifikasi sebelumnya.']);
        }

        // Cek booking masih dalam status yang valid untuk dikonfirmasi
        $booking = $this->bookingModel->find($payment['booking_id']);
        if (! $booking || in_array($booking['status'], ['cancelled', 'expired'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Booking sudah dibatalkan atau kadaluarsa, tidak bisa verifikasi.']);
        }

        $this->paymentModel->update($id, [
            'status'      => 'verified',
            'verified_by' => session()->get('user_id'),
            'verified_at' => date('Y-m-d H:i:s'),
        ]);

        $this->bookingModel->update($payment['booking_id'], ['status' => 'confirmed']);
        $this->logModel->log('PAYMENT_VERIFY', "Pembayaran diverifikasi: booking ID {$payment['booking_id']}");

        // Tandai notifikasi untuk customer (disimpan di DB sebagai activity log customer)
        $this->logModel->logForUser(
            $booking['user_id'],
            'PAYMENT_VERIFIED',
            "Pembayaran booking {$booking['booking_code']} telah diverifikasi. Silakan check-in sesuai jadwal."
        );

        return $this->response->setJSON(['success' => true, 'message' => 'Pembayaran berhasil diverifikasi.']);
    }

    public function reject(int $id)
    {
        $payment = $this->paymentModel->find($id);
        if (! $payment) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pembayaran tidak ditemukan.']);
        }
        if ($payment['status'] === 'verified') {
            return $this->response->setJSON(['success' => false, 'message' => 'Tidak bisa menolak pembayaran yang sudah terverifikasi.']);
        }

        $notes = $this->request->getPost('notes') ?? 'Bukti bayar tidak valid.';

        $this->paymentModel->update($id, [
            'status' => 'rejected',
            'notes'  => $notes,
        ]);

        $this->logModel->log('PAYMENT_REJECT', "Pembayaran ditolak: booking ID {$payment['booking_id']}");

        // Tandai notifikasi untuk customer
        $bookingForNotif = $this->bookingModel->find($payment['booking_id']);
        if ($bookingForNotif && $bookingForNotif['user_id']) {
            $this->logModel->logForUser(
                $bookingForNotif['user_id'],
                'PAYMENT_REJECTED',
                "Pembayaran booking {$bookingForNotif['booking_code']} ditolak. Alasan: {$notes}. Silakan upload ulang bukti pembayaran."
            );
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Pembayaran berhasil ditolak.']);
    }
}
