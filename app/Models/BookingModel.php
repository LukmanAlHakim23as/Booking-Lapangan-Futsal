<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'booking_code', 'user_id', 'field_id', 'customer_name', 'customer_phone',
        'booking_date', 'start_time', 'end_time', 'duration', 'total_price',
        'booking_type', 'status', 'notes', 'checkin_at', 'checkout_at',
        'expired_at', 'created_by',
    ];

    protected $useTimestamps = true;

    public function generateBookingCode(): string
    {
        do {
            $code = 'FS-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)) . '-' . date('ymd');
        } while ($this->where('booking_code', $code)->first());

        return $code;
    }

    public function isDoubleBooked(int $fieldId, string $date, string $start, string $end, ?int $excludeId = null): bool
    {
        $builder = $this->where('field_id', $fieldId)
            ->where('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed', 'checkin'])
            ->groupStart()
                ->where('start_time <', $end)
                ->where('end_time >', $start)
            ->groupEnd();

        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    public function getCustomerStats(int $userId): array
    {
        $db = $this->db;
        $stats = [];

        // Semua booking milik user
        $stats['total'] = $db->table('bookings')
            ->where('user_id', $userId)
            ->countAllResults();

        // Booking aktif: confirmed atau checkin (sedang berjalan)
        $stats['active'] = $db->table('bookings')
            ->where('user_id', $userId)
            ->whereIn('status', ['confirmed', 'checkin'])
            ->countAllResults();

        // Booking pending (belum diverifikasi pembayaran)
        $stats['pending'] = $db->table('bookings')
            ->where('user_id', $userId)
            ->where('status', 'pending')
            ->countAllResults();

        // Selesai
        $stats['completed'] = $db->table('bookings')
            ->where('user_id', $userId)
            ->where('status', 'checkout')
            ->countAllResults();

        // Total pengeluaran (payment verified)
        $result = $this->db->query(
            "SELECT SUM(p.amount) as total_spent
             FROM bookings b
             JOIN payments p ON p.id = (
                 SELECT MAX(p2.id) FROM payments p2
                 WHERE p2.booking_id = b.id AND p2.status = 'verified'
             )
             WHERE b.user_id = ?",
            [$userId]
        )->getRowArray();
        $stats['total_spent'] = $result['total_spent'] ?? 0;

        return $stats;
    }

    public function getBookingsWithDetails(?int $userId = null, array $filters = [], int $limit = 0, int $offset = 0): array
    {
        // Subquery untuk ambil payment terbaru per booking (hindari duplikat row)
        $paymentSub = '(SELECT booking_id, status, payment_method FROM payments p2
                         WHERE p2.id = (SELECT MAX(p3.id) FROM payments p3 WHERE p3.booking_id = p2.booking_id))';

        $builder = $this->db->table('bookings b')
            ->select('b.*, f.name as field_name, f.type as field_type, u.name as user_name, p.status as payment_status, p.payment_method')
            ->join('fields f', 'f.id = b.field_id', 'left')
            ->join('users u', 'u.id = b.user_id', 'left')
            ->join($paymentSub . ' p', 'p.booking_id = b.id', 'left')
            ->orderBy('b.created_at', 'DESC');

        if ($userId) {
            $builder->where('b.user_id', $userId);
        }
        if (! empty($filters['status'])) {
            $builder->where('b.status', $filters['status']);
        }
        if (! empty($filters['field_id'])) {
            $builder->where('b.field_id', (int) $filters['field_id']);
        }
        if (! empty($filters['search'])) {
            $q = $filters['search'];
            $builder->groupStart()
                    ->like('b.booking_code', $q)
                    ->orLike('b.customer_name', $q)
                    ->orLike('b.customer_phone', $q)
                    ->groupEnd();
        }
        if ($limit > 0) {
            $builder->limit($limit, $offset);
        }

        return $builder->get()->getResultArray();
    }

    public function countBookings(?int $userId = null, array $filters = []): int
    {
        // Tidak JOIN payments agar tidak duplikat count jika ada >1 payment per booking
        $builder = $this->db->table('bookings b');

        if ($userId)                       $builder->where('b.user_id', $userId);
        if (! empty($filters['status']))   $builder->where('b.status', $filters['status']);
        if (! empty($filters['field_id'])) $builder->where('b.field_id', (int) $filters['field_id']);
        if (! empty($filters['search'])) {
            $q = $filters['search'];
            $builder->groupStart()
                    ->like('b.booking_code', $q)
                    ->orLike('b.customer_name', $q)
                    ->orLike('b.customer_phone', $q)
                    ->groupEnd();
        }
        return (int) $builder->countAllResults();
    }

    public function getBookingDetail(int $id): ?array
    {
        // Ambil payment terbaru (MAX id) untuk hindari duplikat jika customer re-upload
        $paymentSub = '(SELECT * FROM payments p2 WHERE p2.id = (SELECT MAX(p3.id) FROM payments p3 WHERE p3.booking_id = p2.booking_id))';

        return $this->db->table('bookings b')
            ->select('b.*, f.name as field_name, f.type as field_type, f.price_per_hour, u.name as user_name, u.email as user_email, p.status as payment_status, p.payment_method, p.proof_image, p.bank_name, p.account_number, p.id as payment_id')
            ->join('fields f', 'f.id = b.field_id', 'left')
            ->join('users u', 'u.id = b.user_id', 'left')
            ->join($paymentSub . ' p', 'p.booking_id = b.id', 'left')
            ->where('b.id', $id)
            ->get()->getRowArray();
    }

    public function getSchedulerEvents(string $startDate, string $endDate): array
    {
        return $this->db->table('bookings b')
            ->select("b.id, b.booking_code, b.customer_name, b.booking_date, b.start_time, b.end_time, b.status, b.total_price, f.name as field_name, f.id as field_id")
            ->join('fields f', 'f.id = b.field_id')
            ->where('b.booking_date >=', $startDate)
            ->where('b.booking_date <=', $endDate)
            ->whereIn('b.status', ['pending', 'confirmed', 'checkin', 'checkout'])
            ->get()->getResultArray();
    }

    public function expireOldBookings(): int
    {
        $now = date('Y-m-d H:i:s');
        return $this->db->table('bookings')
            ->where('status', 'pending')
            ->where('expired_at <', $now)
            ->update(['status' => 'expired']);
    }

    public function markNoShows(): int
    {
        // Pisahkan perbandingan tanggal dan waktu agar bisa pakai index
        // Booking dianggap no-show jika: tanggal < hari ini, ATAU (tanggal = hari ini DAN end_time < jam sekarang)
        $today   = date('Y-m-d');
        $timeNow = date('H:i:s');

        return $this->db->table('bookings')
            ->where('status', 'confirmed')
            ->groupStart()
                ->where('booking_date <', $today)
                ->orGroupStart()
                    ->where('booking_date', $today)
                    ->where('end_time <', $timeNow)
                ->groupEnd()
            ->groupEnd()
            ->update(['status' => 'noshow']);
    }

    public function getDashboardStats(): array
    {
        $today = date('Y-m-d');
        $thisMonth = date('Y-m');

        $stats = [];

        // Today bookings
        $stats['today_bookings'] = $this->where('booking_date', $today)
            ->whereIn('status', ['confirmed', 'checkin', 'checkout'])
            ->countAllResults();

        // Monthly revenue
        $monthFrom = date('Y-m-01');
        $monthTo   = date('Y-m-t');
        // Subquery: ambil payment terbaru per booking agar tidak double-sum
        $revSub = $this->db->query(
            "SELECT SUM(p.amount) as total_revenue
             FROM bookings b
             JOIN payments p ON p.id = (
                 SELECT MAX(p2.id) FROM payments p2
                 WHERE p2.booking_id = b.id AND p2.status = 'verified'
             )
             WHERE b.booking_date >= ? AND b.booking_date <= ?",
            [$monthFrom, $monthTo]
        )->getRowArray();
        $stats['monthly_revenue'] = $revSub['total_revenue'] ?? 0;

        // Pending payments
        $stats['pending_payments'] = $this->db->table('payments')
            ->where('status', 'pending')
            ->countAllResults();

        // Active bookings (checked in)
        $stats['active_bookings'] = $this->where('status', 'checkin')
            ->where('booking_date', $today)
            ->countAllResults();

        return $stats;
    }

    public function getMonthlyRevenueChart(): array
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $ts        = strtotime("-$i months");
            $dateFrom  = date('Y-m-01', $ts);
            $dateTo    = date('Y-m-t', $ts);
            $label     = date('M Y', $ts);

            $result = $this->db->query(
                "SELECT SUM(p.amount) as revenue
                 FROM bookings b
                 JOIN payments p ON p.id = (
                     SELECT MAX(p2.id) FROM payments p2
                     WHERE p2.booking_id = b.id AND p2.status = 'verified'
                 )
                 WHERE b.booking_date >= ? AND b.booking_date <= ?",
                [$dateFrom, $dateTo]
            )->getRowArray();

            $data[] = ['month' => $label, 'revenue' => $result['revenue'] ?? 0];
        }
        return $data;
    }

    public function getOccupancyByField(): array
    {
        $monthFrom = date('Y-m-01');
        $monthTo   = date('Y-m-t');
        return $this->db->table('bookings b')
            ->select('f.name as field_name, SUM(b.duration) as total_hours')
            ->join('fields f', 'f.id = b.field_id')
            ->whereIn('b.status', ['confirmed', 'checkin', 'checkout'])
            ->where('b.booking_date >=', $monthFrom)
            ->where('b.booking_date <=', $monthTo)
            ->groupBy('b.field_id')
            ->get()->getResultArray();
    }

    public function getReportData(array $filters = []): array
    {
        // Subquery ambil payment terbaru saja — hindari duplikat row
        $paymentSub = '(SELECT * FROM payments p2 WHERE p2.id = (SELECT MAX(p3.id) FROM payments p3 WHERE p3.booking_id = p2.booking_id))';

        $builder = $this->db->table('bookings b')
            ->select('b.*, f.name as field_name, p.payment_method, p.status as payment_status, p.amount as paid_amount')
            ->join('fields f', 'f.id = b.field_id', 'left')
            ->join($paymentSub . ' p', 'p.booking_id = b.id', 'left')
            ->orderBy('b.booking_date', 'ASC');

        if (! empty($filters['date_from'])) {
            $builder->where('b.booking_date >=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $builder->where('b.booking_date <=', $filters['date_to']);
        }
        if (! empty($filters['field_id'])) {
            $builder->where('b.field_id', $filters['field_id']);
        }
        if (! empty($filters['status'])) {
            $builder->where('b.status', $filters['status']);
        }

        return $builder->get()->getResultArray();
    }
}
