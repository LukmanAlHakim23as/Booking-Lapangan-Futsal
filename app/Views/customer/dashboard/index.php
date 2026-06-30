<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card text-center py-3 border-primary border-2 h-100">
            <div class="card-body p-2">
                <div class="fs-2 fw-bold text-primary"><?= $stats['total'] ?></div>
                <small class="text-muted">Total Booking</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card text-center py-3 border-warning border-2 h-100">
            <div class="card-body p-2">
                <div class="fs-2 fw-bold text-warning"><?= $stats['pending'] ?? 0 ?></div>
                <small class="text-muted">Menunggu Verifikasi</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card text-center py-3 border-success border-2 h-100">
            <div class="card-body p-2">
                <div class="fs-2 fw-bold text-success"><?= $stats['completed'] ?></div>
                <small class="text-muted">Selesai</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card text-center py-3 border-info border-2 h-100">
            <div class="card-body p-2">
                <div class="fs-5 fw-bold text-info">
                    Rp <?= number_format($stats['total_spent'], 0, ',', '.') ?>
                </div>
                <small class="text-muted">Total Pengeluaran</small>
            </div>
        </div>
    </div>
</div>

<!-- Booking Terbaru -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Booking Terbaru</h5>
    <a href="/customer/booking" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Booking Baru
    </a>
</div>

<?php if (empty($bookings)): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-calendar-x text-muted" style="font-size:3rem"></i>
        <h5 class="mt-3 text-muted">Belum Ada Booking</h5>
        <p class="text-muted">Mulai booking lapangan futsal sekarang!</p>
        <a href="/customer/booking" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Booking Sekarang
        </a>
    </div>
</div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($bookings as $b): ?>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="fw-bold"><?= esc($b['booking_code']) ?></span>
                        <div class="text-muted small"><?= esc($b['field_name']) ?></div>
                    </div>
                    <span class="badge status-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span>
                </div>
                <hr class="my-2">
                <div class="row g-1 small">
                    <div class="col-6">
                        <i class="bi bi-calendar3 me-1 text-muted"></i>
                        <?= date('d/m/Y', strtotime($b['booking_date'])) ?>
                    </div>
                    <div class="col-6">
                        <i class="bi bi-clock me-1 text-muted"></i>
                        <?= date('H:i', strtotime($b['start_time'])) ?>–<?= date('H:i', strtotime($b['end_time'])) ?>
                    </div>
                    <div class="col-12 mt-1">
                        <span class="fw-bold text-success">
                            Rp <?= number_format($b['total_price'], 0, ',', '.') ?>
                        </span>
                        <?php if ($b['payment_status']): ?>
                        <span class="badge ms-1 <?= $b['payment_status'] === 'verified' ? 'bg-success' :
                            ($b['payment_status'] === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                            <?= ucfirst($b['payment_status']) ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mt-2">
                    <a href="/customer/booking/detail/<?= $b['id'] ?>"
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye me-1"></i>Detail
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<div class="text-center mt-3">
    <a href="/customer/booking/history" class="btn btn-outline-primary">
        <i class="bi bi-journal me-1"></i>Lihat Semua Riwayat
    </a>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
 