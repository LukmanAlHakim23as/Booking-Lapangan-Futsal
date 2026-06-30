<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\FieldModel;

class ReportController extends BaseController
{
    protected BookingModel $bookingModel;
    protected FieldModel $fieldModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->fieldModel   = new FieldModel();
    }

    private function sanitizeFilters(): array
    {
        $dateFrom = $this->request->getGet('date_from') ?? date('Y-m-01');
        $dateTo   = $this->request->getGet('date_to')   ?? date('Y-m-d');
        $fieldId  = $this->request->getGet('field_id');
        $status   = $this->request->getGet('status');

        // Validasi format tanggal
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) $dateFrom = date('Y-m-01');
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo))   $dateTo   = date('Y-m-d');
        // date_from tidak boleh lebih besar dari date_to
        if ($dateFrom > $dateTo) $dateFrom = $dateTo;

        // Sanitasi field_id
        $fieldId = $fieldId ? (int) $fieldId : null;
        if ($fieldId !== null && $fieldId < 1) $fieldId = null;

        // Whitelist status
        $validStatuses = ['pending','confirmed','checkin','checkout','noshow','cancelled','expired'];
        if (! in_array($status, $validStatuses, true)) $status = null;

        return [
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
            'field_id'  => $fieldId,
            'status'    => $status,
        ];
    }

    public function index()
    {
        $filters = $this->sanitizeFilters();

        $bookings     = $this->bookingModel->getReportData($filters);
        $totalRevenue = 0;
        $summary      = [
            'total'     => count($bookings),
            'confirmed' => 0, 'checkout'  => 0, 'checkin'   => 0,
            'cancelled' => 0, 'noshow'    => 0, 'pending'   => 0, 'expired' => 0,
        ];
        foreach ($bookings as $b) {
            if (isset($summary[$b['status']])) $summary[$b['status']]++;
            if ($b['payment_status'] === 'verified') {
                $totalRevenue += (float) $b['paid_amount'];
            }
        }

        return view('admin/reports/index', [
            'title'         => 'Laporan',
            'bookings'      => $bookings,
            'fields'        => $this->fieldModel->findAll(),
            'filters'       => $filters,
            'total_revenue' => $totalRevenue,
            'summary'       => $summary,
        ]);
    }

    public function export()
    {
        $filters = $this->sanitizeFilters();

        $bookings = $this->bookingModel->getReportData($filters);

        // Generate CSV (Excel-compatible)
        $filename = 'laporan-booking-' . date('Ymd-His') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-cache, no-store, must-revalidate');

        $output = fopen('php://output', 'w');
        // BOM for UTF-8 Excel compatibility
        fputs($output, "\xEF\xBB\xBF");

        // Header row
        fputcsv($output, [
            'No', 'Kode Booking', 'Lapangan', 'Nama Customer', 'Tanggal',
            'Jam Mulai', 'Jam Selesai', 'Durasi (Jam)', 'Total Harga',
            'Tipe Booking', 'Metode Bayar', 'Status Bayar', 'Status Booking',
        ]);

        foreach ($bookings as $i => $b) {
            fputcsv($output, [
                $i + 1,
                $b['booking_code'],
                $b['field_name'],
                $b['customer_name'],
                $b['booking_date'],
                $b['start_time'],
                $b['end_time'],
                $b['duration'],
                $b['total_price'],
                $b['booking_type'],
                $b['payment_method'] ?? '-',
                $b['payment_status'] ?? '-',
                $b['status'],
            ]);
        }

        fclose($output);
        exit;
    }
}
