<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\FieldModel;

class SchedulerController extends BaseController
{
    public function index()
    {
        $fieldModel = new FieldModel();
        return view('customer/scheduler/index', [
            'title'  => 'Jadwal Lapangan',
            'fields' => $fieldModel->getActiveFields(),
        ]);
    }

    public function events()
    {
        $bookingModel = new BookingModel();
        $start        = $this->request->getGet('start') ?? date('Y-m-d');
        $end          = $this->request->getGet('end') ?? date('Y-m-d', strtotime('+30 days'));

        $bookings = $bookingModel->getSchedulerEvents(substr($start, 0, 10), substr($end, 0, 10));

        $events = [];
        foreach ($bookings as $b) {
            $events[] = [
                'resourceId' => 'field_' . $b['field_id'],
                'title'      => in_array($b['status'], ['checkin', 'confirmed']) ? 'Terpesan' : ucfirst($b['status']),
                'start'      => $b['booking_date'] . 'T' . $b['start_time'],
                'end'        => $b['booking_date'] . 'T' . $b['end_time'],
                'color'      => in_array($b['status'], ['confirmed', 'checkin']) ? '#dc3545' : '#adb5bd',
            ];
        }

        return $this->response->setJSON($events);
    }
}
