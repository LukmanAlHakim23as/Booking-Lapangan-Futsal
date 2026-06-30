<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use App\Models\BookingModel;
use App\Models\SettingModel;

class WhatsAppController extends BaseController
{
    protected BookingModel    $bookingModel;
    protected SettingModel    $settingModel;
    protected ActivityLogModel $logModel;
    protected \CodeIgniter\Database\ConnectionInterface $db;

    public function __construct()
    {
        date_default_timezone_set('Asia/Jakarta');
        $this->bookingModel = new BookingModel();
        $this->settingModel = new SettingModel();
        $this->logModel     = new ActivityLogModel();
        $this->db           = \Config\Database::connect();
    }

    // ============================================================
    // Routes
    // ============================================================

    /** GET /admin/whatsapp/reminders */
    public function reminders(): string
    {
        // Ambil semua booking confirmed hari ini (bukan hanya 30 menit)
        $allToday   = $this->getAllTodayConfirmed();
        $upcoming   = $this->getUpcomingBookings(60); // tampilkan 60 menit ke depan di halaman

        return view('admin/whatsapp/reminders', [
            'title'    => 'WhatsApp Reminder',
            'upcoming' => $upcoming,
            'all_today'=> $allToday,
        ]);
    }

    /** GET /admin/whatsapp/send/{id} */
    public function send(int $id)
    {
        $booking = $this->bookingModel->getBookingDetail($id);
        if (! $booking) {
            return redirect()->back()->with('error', 'Booking tidak ditemukan.');
        }
        $this->logModel->log('WA_REMINDER', "WA reminder dikirim: {$booking['booking_code']}");
        return redirect()->to($this->buildWhatsAppUrl($booking, 'reminder'));
    }

    /** GET /admin/whatsapp/confirm/{id} */
    public function confirm(int $id)
    {
        $booking = $this->bookingModel->getBookingDetail($id);
        if (! $booking) {
            return redirect()->back()->with('error', 'Booking tidak ditemukan.');
        }
        $this->logModel->log('WA_CONFIRM', "WA konfirmasi dikirim: {$booking['booking_code']}");
        return redirect()->to($this->buildWhatsAppUrl($booking, 'confirm'));
    }

    /**
     * GET /admin/whatsapp/check-reminders
     * JSON untuk badge sidebar & auto-send
     */
    public function checkReminders()
    {
        // Badge = booking yang 25-35 menit ke depan (untuk auto-send)
        $upcoming = $this->getUpcomingBookings(35);

        $result = array_map(function ($b) {
            return [
                'id'             => $b['id'],
                'booking_code'   => $b['booking_code'],
                'customer_name'  => $b['customer_name'],
                'customer_phone' => $b['customer_phone'],
                'field_name'     => $b['field_name'],
                'start_time'     => $b['start_time'],
                'minutes_left'   => $b['minutes_left'],
                'wa_url'         => $b['wa_url_reminder'],
            ];
        }, $upcoming);

        return $this->response->setJSON([
            'count'    => count($result),
            'bookings' => $result,
        ]);
    }

    // ============================================================
    // Private helpers
    // ============================================================

    /**
     * Semua booking confirmed hari ini (untuk tabel lengkap di halaman reminders)
     */
    private function getAllTodayConfirmed(): array
    {
        $today = date('Y-m-d');
        $now   = time();

        $bookings = $this->db
            ->table('bookings b')
            ->select('b.id, b.booking_code, b.customer_name, b.customer_phone,
                      b.booking_date, b.start_time, b.end_time, b.total_price, b.status,
                      f.name as field_name')
            ->join('fields f', 'f.id = b.field_id')
            ->where('b.booking_date', $today)
            ->whereIn('b.status', ['confirmed', 'checkin'])
            ->orderBy('b.start_time', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($bookings as &$b) {
            $startTs          = strtotime($b['booking_date'] . ' ' . $b['start_time']);
            $min              = ($startTs - $now) / 60;
            $b['minutes_left']    = (int) round($min);
            $b['wa_url_reminder'] = $this->buildWhatsAppUrl($b, 'reminder');
            $b['wa_url_confirm']  = $this->buildWhatsAppUrl($b, 'confirm');

            // Label status waktu
            if ($b['status'] === 'checkin') {
                $b['time_label'] = '🟢 Sedang Main';
                $b['time_color'] = 'success';
            } elseif ($min < -5) {
                $b['time_label'] = '⏰ Sudah Lewat';
                $b['time_color'] = 'secondary';
            } elseif ($min <= 0) {
                $b['time_label'] = '🔴 Sekarang!';
                $b['time_color'] = 'danger';
            } elseif ($min <= 30) {
                $b['time_label'] = (int)round($min) . ' menit lagi';
                $b['time_color'] = 'danger';
            } elseif ($min <= 60) {
                $b['time_label'] = (int)round($min) . ' menit lagi';
                $b['time_color'] = 'warning';
            } else {
                $h = floor($min / 60);
                $m = (int)round($min % 60);
                $b['time_label'] = $h . 'j ' . ($m > 0 ? $m . 'm' : '') . ' lagi';
                $b['time_color'] = 'info';
            }
        }

        return $bookings;
    }

    /**
     * Booking confirmed yang mulai dalam X menit ke depan (untuk auto-send)
     */
    private function getUpcomingBookings(int $minutesBefore = 60): array
    {
        $all      = $this->getAllTodayConfirmed();
        $upcoming = [];

        foreach ($all as $b) {
            $min = $b['minutes_left'];
            // Upcoming: dari sekarang (0) sampai X menit ke depan
            // Toleransi: booking yang baru mulai ≤ 2 menit lalu masih ditampilkan
            if ($min >= -2 && $min <= $minutesBefore) {
                $upcoming[] = $b;
            }
        }

        return $upcoming;
    }

    /** Bangun URL wa.me */
    private function buildWhatsAppUrl(array $booking, string $type = 'reminder'): string
    {
        $phone = preg_replace('/^0/', '62', $booking['customer_phone'] ?? '');
        $phone = preg_replace('/[^0-9]/', '', $phone);

        $startTime = date('H:i', strtotime($booking['start_time']));
        $endTime   = date('H:i', strtotime($booking['end_time']));
        $date      = date('d/m/Y', strtotime($booking['booking_date']));
        $total     = number_format($booking['total_price'], 0, ',', '.');
        $appName   = $this->settingModel->getValue('app_name', 'FutsalGo');

        if ($type === 'reminder') {
            $min      = $booking['minutes_left'] ?? 30;
            $timeInfo = $min > 0 ? "{$min} menit lagi ({$startTime} WIB)" : "SEKARANG! ({$startTime} WIB)";

            $message = "⏰ *REMINDER — {$appName}*\n\n"
                . "Halo *{$booking['customer_name']}*!\n\n"
                . "Booking lapangan Anda akan dimulai *{$timeInfo}*\n\n"
                . "📋 Kode    : *{$booking['booking_code']}*\n"
                . "🏟️ Lapangan: *{$booking['field_name']}*\n"
                . "📅 Tanggal : *{$date}*\n"
                . "⏰ Waktu   : *{$startTime} – {$endTime}*\n"
                . "💰 Total   : *Rp {$total}*\n\n"
                . "Mohon hadir 5 menit sebelum jadwal. ✅\n\n"
                . "Terima kasih telah booking di *{$appName}*! 🙏";
        } else {
            $template = $this->settingModel->getValue(
                'whatsapp_template',
                'Halo {nama}, konfirmasi booking #{kode} Lapangan {lapangan} tanggal {tanggal} jam {jam}. Total: Rp {total}. Terima kasih!'
            );
            $message = str_replace(
                ['{nama}', '{kode}', '{lapangan}', '{tanggal}', '{jam}', '{total}'],
                [$booking['customer_name'], $booking['booking_code'], $booking['field_name'],
                 $date, "{$startTime} - {$endTime}", $total],
                $template
            );
        }

        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }
}
