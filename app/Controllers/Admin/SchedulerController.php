<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\FieldModel;

class SchedulerController extends BaseController
{
    public function index()
    {
        $fieldModel = new FieldModel();
        return view('admin/scheduler/index', [
            'title'  => 'Scheduler Timeline',
            'fields' => $fieldModel->getActiveFields(),
        ]);
    }

    public function events()
    {
        $bookingModel = new BookingModel();

        // FullCalendar kirim ISO8601, ambil hanya tanggal YYYY-MM-DD
        $startRaw = $this->request->getGet('start') ?? date('Y-m-d');
        $endRaw   = $this->request->getGet('end')   ?? date('Y-m-d', strtotime('+7 days'));

        // Handle format ISO: "2026-06-05T00:00:00" → "2026-06-05"
        $start = preg_match('/^\d{4}-\d{2}-\d{2}/', $startRaw) ? substr($startRaw, 0, 10) : date('Y-m-d');
        $end   = preg_match('/^\d{4}-\d{2}-\d{2}/', $endRaw)   ? substr($endRaw,   0, 10) : date('Y-m-d', strtotime('+7 days'));

        // Batasi range maksimal 90 hari
        $maxEnd = date('Y-m-d', strtotime($start . ' +90 days'));
        if ($end > $maxEnd) $end = $maxEnd;

        $bookings = $bookingModel->getSchedulerEvents($start, $end);

        $statusColors = [
            'pending'   => '#f0ad4e',
            'confirmed' => '#5bc0de',
            'checkin'   => '#5cb85c',
            'checkout'  => '#777777',
            'noshow'    => '#d9534f',
            'cancelled' => '#adb5bd',
            'expired'   => '#ced4da',
        ];

        $events = [];
        foreach ($bookings as $b) {
            // Pastikan end time tidak sama dengan start (minimal 1 jam)
            $startDt = $b['booking_date'] . 'T' . $b['start_time'];
            $endDt   = $b['booking_date'] . 'T' . $b['end_time'];

            $events[] = [
                'id'         => (int) $b['id'],
                'resourceId' => 'field_' . $b['field_id'],
                'title'      => $b['customer_name'] . ' — ' . $b['booking_code'],
                'start'      => $startDt,
                'end'        => $endDt,
                'color'      => $statusColors[$b['status']] ?? '#337ab7',
                'textColor'  => '#ffffff',
                'extendedProps' => [
                    'status'        => $b['status'],
                    'field_name'    => $b['field_name'],
                    'customer_name' => $b['customer_name'],
                    'price'         => (float) $b['total_price'],
                    'booking_code'  => $b['booking_code'],
                ],
            ];
        }

        // Header CORS agar tidak diblok (localhost dev)
        return $this->response
            ->setHeader('Content-Type', 'application/json')
            ->setJSON($events);
    }
}
