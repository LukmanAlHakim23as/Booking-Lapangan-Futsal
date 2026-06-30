<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0"><i class="bi bi-bar-chart me-2 text-primary"></i>Laporan Booking</h5>
        <small class="text-muted">
            Total: <?= count($bookings) ?> data &bull;
            Pendapatan Terverifikasi:
            <strong class="text-success">Rp <?= number_format($total_revenue, 0, ',', '.') ?></strong>
        </small>
    </div>
    <a href="/admin/reports/export?<?= http_build_query($filters) ?>" class="btn btn-success">
        <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
    </a>
</div>

<!-- Summary Cards -->
<div class="row g-2 mb-3">
    <div class="col-6 col-md-2">
        <div class="card text-center py-2 border-primary">
            <div class="fw-bold fs-4 text-primary"><?= $summary['total'] ?></div>
            <small class="text-muted">Total</small>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card text-center py-2 border-success">
            <div class="fw-bold fs-4 text-success"><?= ($summary['checkout'] ?? 0) + ($summary['confirmed'] ?? 0) + ($summary['checkin'] ?? 0) ?></div>
            <small class="text-muted">Aktif/Selesai</small>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card text-center py-2 border-warning">
            <div class="fw-bold fs-4 text-warning"><?= $summary['pending'] ?? 0 ?></div>
            <small class="text-muted">Pending</small>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card text-center py-2 border-danger">
            <div class="fw-bold fs-4 text-danger"><?= ($summary['cancelled'] ?? 0) + ($summary['noshow'] ?? 0) + ($summary['expired'] ?? 0) ?></div>
            <small class="text-muted">Batal/Expired</small>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card text-center py-2 border-success bg-success bg-opacity-10">
            <div class="fw-bold fs-5 text-success">Rp <?= number_format($total_revenue, 0, ',', '.') ?></div>
            <small class="text-muted">Pendapatan Terverifikasi</small>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-funnel me-2"></i>Filter Laporan</h6>
    </div>
    <div class="card-body py-2">
        <form method="GET" action="/admin/reports">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control form-control-sm"
                           value="<?= $filters['date_from'] ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                    <input type="date" name="date_to" class="form-control form-control-sm"
                           value="<?= $filters['date_to'] ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Lapangan</label>
                    <select name="field_id" class="form-select form-select-sm">
                        <option value="">Semua Lapangan</option>
                        <?php foreach ($fields as $f): ?>
                        <option value="<?= $f['id'] ?>"
                                <?= $filters['field_id'] == $f['id'] ? 'selected' : '' ?>>
                            <?= esc($f['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <?php foreach (['pending','confirmed','checkin','checkout','noshow','cancelled','expired'] as $s): ?>
                        <option value="<?= $s ?>" <?= $filters['status']===$s ? 'selected' : '' ?>>
                            <?= ucfirst($s) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-sm me-1">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>
                    <a href="/admin/reports" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary cards -->
<?php
$totalAll       = count($bookings);
$totalConfirmed = count(array_filter($bookings, fn($b) => in_array($b['status'],['confirmed','checkin','checkout'])));
$totalCancelled = count(array_filter($bookings, fn($b) => in_array($b['status'],['cancelled','expired','noshow'])));
?>
<div class="row g-3 mb-3">
    <div class="col-md-3 col-6">
        <div class="card border-primary border-2 text-center py-2">
            <div class="fs-2 fw-bold text-primary"><?= $totalAll ?></div>
            <small class="text-muted">Total Booking</small>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-success border-2 text-center py-2">
            <div class="fs-2 fw-bold text-success"><?= $totalConfirmed ?></div>
            <small class="text-muted">Booking Sukses</small>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-danger border-2 text-center py-2">
            <div class="fs-2 fw-bold text-danger"><?= $totalCancelled ?></div>
            <small class="text-muted">Batal/Expired</small>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-warning border-2 text-center py-2">
            <div class="fs-5 fw-bold text-warning">Rp <?= number_format($total_revenue/1000,0,',','.') ?>K</div>
            <small class="text-muted">Total Pendapatan</small>
        </div>
    </div>
</div>

<!-- Tabel -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tblReport" class="table table-hover mb-0" style="font-size:.8rem;width:100%">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Kode</th><th>Lapangan</th><th>Customer</th>
                        <th>Tanggal</th><th>Jam</th><th>Durasi</th><th>Total</th>
                        <th>Tipe</th><th>Metode Bayar</th><th>Status Bayar</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $i => $b): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td class="fw-semibold"><?= esc($b['booking_code']) ?></td>
                        <td><?= esc($b['field_name']) ?></td>
                        <td><?= esc($b['customer_name']) ?></td>
                        <td><?= date('d/m/Y', strtotime($b['booking_date'])) ?></td>
                        <td><?= date('H:i',strtotime($b['start_time'])) ?>–<?= date('H:i',strtotime($b['end_time'])) ?></td>
                        <td><?= $b['duration'] ?> jam</td>
                        <td>Rp <?= number_format($b['total_price'],0,',','.') ?></td>
                        <td>
                            <span class="badge <?= $b['booking_type']==='online' ? 'bg-primary':'bg-secondary' ?>">
                                <?= ucfirst($b['booking_type']) ?>
                            </span>
                        </td>
                        <td><?= $b['payment_method'] ? ucfirst($b['payment_method']) : '-' ?></td>
                        <td>
                            <?php if ($b['payment_status']): ?>
                            <span class="badge <?= $b['payment_status']==='verified' ? 'bg-success':($b['payment_status']==='rejected'?'bg-danger':'bg-warning text-dark') ?>">
                                <?= ucfirst($b['payment_status']) ?>
                            </span>
                            <?php else: ?>–<?php endif; ?>
                        </td>
                        <td><span class="badge status-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    $('#tblReport').DataTable({
        pageLength: 25, order: [[4,'desc']],
        language: {
            search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_',
            paginate: { next: '›', previous: '‹' }
        }
    });
});
</script>

<?= $this->endSection() ?>
