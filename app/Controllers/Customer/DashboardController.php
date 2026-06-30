<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\BookingModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        $userId       = session()->get('user_id');

        // Stats langsung dari DB — tidak load semua booking ke PHP
        $stats = $bookingModel->getCustomerStats($userId);

        // 5 booking terbaru saja
        $recent = $bookingModel->getBookingsWithDetails($userId, [], 5, 0);

        return view('customer/dashboard/index', [
            'title'   => 'Dashboard',
            'stats'   => $stats,
            'bookings' => $recent,
        ]);
    }
}
