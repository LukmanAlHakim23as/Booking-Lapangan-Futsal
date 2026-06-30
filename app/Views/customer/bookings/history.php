<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">
            <i class="bi bi-journal me-2 text-primary"></i>Riwayat Booking
        </h5>
        <small class="text-muted"><?= number_format($total) ?> booking ditemukan</small>
    </div>
    <a href="/customer/booking" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Booking Baru
    </a>
</div>

<!-- Filter Status Tabs -->
<div class="card mb-3">
    <div class="card-body py-2 px-3">
        <div class="d-flex flex-wrap gap-1 align-items-center">
            <small class="text-muted me-1 fw-semibold">Filter:</small>
            <?php
            $tabs = [
                ''          => 'Semua',
                'pending'   => 'Pending',
                'confirmed' => 'Dikonfirmasi',
                'checkin'   => 'Check-In',
                'checkout'  => 'Selesai',
                'cancelled' => 'Dibatalkan',
                'expired'   => 'Kadaluarsa',
                'noshow'    => 'No-Show',
            ];
            foreach ($tabs as $val => $lbl):
            ?>
            <a href="?status=<?= $val ?>"
               class="btn btn-sm <?= ($status ?? '') === $val ? 'btn-primary' : 'btn-outline-secondary' ?>">
                <?= $lbl ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php if (empty($bookings)): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-calendar-x text-muted" style="font-size:3rem"></i>
        <h5 class="mt-3 text-muted">Tidak Ada Booking</h5>
        <a href="/customer/booking" class="btn btn-primary mt-2">
            <i class="bi bi-plus-circle me-1"></i>Booking Sekarang
        </a>
    </div>
</div>
<?php else: ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Lapangan</th>
                    <th>Tanggal & Waktu</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($bookings as $b): ?>
            <tr>
                <td class="fw-semibold small"><?= esc($b['booking_code']) ?></td>
                <td>
                    <div class="fw-semibold small"><?= esc($b['field_name']) ?></div>
                    <span class="badge bg-light text-dark border"><?= ucfirst($b['field_type'] ?? '') ?></span>
                </td>
                <td class="small">
                    <div><?= date('d/m/Y', strtotime($b['booking_date'])) ?></div>
                    <div class="text-muted">
                        <?= date('H:i', strtotime($b['start_time'])) ?>–<?= date('H:i', strtotime($b['end_time'])) ?>
                        (<?= $b['duration'] ?> jam)
                    </div>
                </td>
                <td class="fw-bold text-success small">
                    Rp <?= number_format($b['total_price'], 0, ',', '.') ?>
                </td>
                <td>
                    <?php if ($b['payment_status']): ?>
                    <span class="badge <?= $b['payment_status'] === 'verified' ? 'bg-success' :
                        ($b['payment_status'] === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                        <?= ucfirst($b['payment_status']) ?>
                    </span>
                    <?php else: ?>
                    <span class="text-muted small">—</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge status-<?= $b['status'] ?>">
                        <?= ucfirst($b['status']) ?>
                    </span>
                </td>
                <td>
                    <a href="/customer/booking/detail/<?= $b['id'] ?>"
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center py-2">
        <small class="text-muted">
            Halaman <?= $page ?> dari <?= $totalPages ?>
        </small>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?status=<?= urlencode($status ?? '') ?>&page=<?= $page - 1 ?>">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?status=<?= urlencode($status ?? '') ?>&page=<?= $p ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?status=<?= urlencode($status ?? '') ?>&page=<?= $page + 1 ?>">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
