<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\FieldModel;
use App\Models\PaymentModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    protected BookingModel $bookingModel;
    protected FieldModel $fieldModel;
    protected PaymentModel $paymentModel;
    protected UserModel $userModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->fieldModel   = new FieldModel();
        $this->paymentModel = new PaymentModel();
        $this->userModel    = new UserModel();
    }

    public function index()
    {
        // Auto expire and mark no-shows
        $this->bookingModel->expireOldBookings();
        $this->bookingModel->markNoShows();

        $stats = $this->bookingModel->getDashboardStats();

        $data = [
            'title'            => 'Dashboard Admin',
            'stats'            => $stats,
            // Langsung LIMIT 5 dari DB — jangan load semua lalu slice PHP
            'pending_payments' => $this->paymentModel->getFilteredPayments(['status' => 'pending'], 5, 0),
            // Langsung LIMIT 10 dari DB
            'recent_bookings'  => $this->bookingModel->getBookingsWithDetails(null, [], 10, 0),
            // countAllResults langsung — jangan load semua user ke PHP
            'total_customers'  => $this->userModel->where('role', 'customer')
                                                   ->where('deleted_at IS NULL', null, false)
                                                   ->countAllResults(),
        ];

        return view('admin/dashboard/index', $data);
    }

    public function stats()
    {
        $stats = $this->bookingModel->getDashboardStats();
        return $this->response->setJSON(['success' => true, 'data' => $stats]);
    }

    public function chart()
    {
        $type = $this->request->getGet('type');

        if ($type === 'revenue') {
            $data = $this->bookingModel->getMonthlyRevenueChart();
        } else {
            $data = $this->bookingModel->getOccupancyByField();
        }

        return $this->response->setJSON(['success' => true, 'data' => $data]);
    }
}
