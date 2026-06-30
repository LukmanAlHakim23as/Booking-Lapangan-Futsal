<?php

namespace App\Controllers;

use App\Models\BookingModel;
use CodeIgniter\Controller;

/**
 * ApiController — endpoint publik tanpa autentikasi
 * Digunakan untuk cek ketersediaan slot booking dari customer maupun admin
 */
class ApiController extends Controller
{
    /**
     * GET /api/check-availability?field_id=X&date=YYYY-MM-DD[&exclude_id=N]
     * Mengembalikan slot yang sudah dipesan untuk lapangan & tanggal tertentu.
     * exclude_id: booking_id yang dikecualikan (untuk halaman edit booking)
     */
    public function checkAvailability()
    {
        $bookingModel = new BookingModel();
        $fieldId      = (int) $this->request->getGet('field_id');
        $date         = $this->request->getGet('date');
        $excludeId    = (int) $this->request->getGet('exclude_id'); // opsional

        // Validate inputs
        if (! $fieldId || $fieldId < 1) {
            return $this->response->setJSON(['success' => false, 'booked_slots' => [], 'message' => 'field_id tidak valid.']);
        }
        if (! $date || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $this->response->setJSON(['success' => false, 'booked_slots' => [], 'message' => 'Format tanggal tidak valid (YYYY-MM-DD).']);
        }

        $builder = $bookingModel
            ->where('field_id', $fieldId)
            ->where('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed', 'checkin']);

        // Kecualikan booking ini sendiri saat edit agar tidak konflik dengan dirinya
        if ($excludeId > 0) {
            $builder->where('id !=', $excludeId);
        }

        $bookings = $builder->findAll();

        $slots = [];
        foreach ($bookings as $b) {
            $slots[] = [
                'start' => $b['start_time'],
                'end'   => $b['end_time'],
            ];
        }

        return $this->response
            ->setHeader('Content-Type', 'application/json')
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON(['success' => true, 'booked_slots' => $slots]);
    }
}
