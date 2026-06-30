<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">
            <i class="bi bi-credit-card me-2 text-warning"></i>Pembayaran
        </h5>
        <small class="text-muted"><?= number_format($total) ?> data ditemukan</small>
    </div>
    <a href="/admin/bookings" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-journal-text me-1"></i>Semua Booking
    </a>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-3">
    <?php foreach (['pending' => 'Menunggu Verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'] as $s => $lbl): ?>
    <li class="nav-item">
        <a class="nav-link <?= $statusTab === $s ? 'active fw-semibold' : '' ?>"
           href="?status=<?= $s ?>">
            <?= $lbl ?>
            <span class="badge ms-1 <?= $s === 'pending' ? 'bg-warning text-dark' :
                ($s === 'verified' ? 'bg-success' : 'bg-danger') ?>">
                <?= $counts[$s] ?>
            </span>
        </a>
    </li>
    <?php endforeach; ?>
</ul>

<!-- Search & Filter -->
<form method="GET" action="/admin/payments" class="card mb-3">
    <div class="card-body py-2">
        <input type="hidden" name="status" value="<?= esc($statusTab) ?>">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control form-control-sm"
                       placeholder="Cari kode, nama, atau HP..."
                       value="<?= esc($filters['search']) ?>">
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" class="form-control form-control-sm"
                       value="<?= esc($filters['date_from']) ?>" placeholder="Dari">
            </div>
            <div class="col-md-2">
                <input type="date" name="date_to" class="form-control form-control-sm"
                       value="<?= esc($filters['date_to']) ?>" placeholder="Sampai">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="bi bi-search"></i>
                </button>
                <a href="?status=<?= esc($statusTab) ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </div>
    </div>
</form>

<?php if (empty($payments)): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-check-circle-fill text-success" style="font-size:3rem"></i>
        <h5 class="mt-3 fw-bold">Tidak Ada Data</h5>
        <p class="text-muted">Tidak ada pembayaran dengan filter saat ini.</p>
    </div>
</div>
<?php else: ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Booking</th>
                    <th>Customer</th>
                    <th>Lapangan & Tanggal</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Bukti</th>
                    <?php if ($statusTab === 'pending'): ?>
                    <th>Aksi</th>
                    <?php else: ?>
                    <th>Info</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($payments as $p): ?>
            <tr>
                <td class="fw-semibold small"><?= esc($p['booking_code']) ?></td>
                <td class="small">
                    <div class="fw-semibold"><?= esc($p['customer_name']) ?></div>
                    <div class="text-muted"><?= esc($p['customer_phone']) ?></div>
                </td>
                <td class="small">
                    <div><?= esc($p['field_name']) ?></div>
                    <div class="text-muted"><?= date('d/m/Y', strtotime($p['booking_date'])) ?></div>
                </td>
                <td class="fw-bold text-success">
                    Rp <?= number_format($p['amount'], 0, ',', '.') ?>
                </td>
                <td>
                    <span class="badge bg-secondary"><?= ucfirst($p['payment_method']) ?></span>
                </td>
                <td>
                    <?php if (! empty($p['proof_image'])): ?>
                    <a href="/uploads/payment_proofs/<?= esc($p['proof_image']) ?>" target="_blank">
                        <img src="/uploads/payment_proofs/<?= esc($p['proof_image']) ?>"
                             class="img-thumbnail" style="height:48px;width:64px;object-fit:cover"
                             alt="Bukti">
                    </a>
                    <?php else: ?>
                    <span class="text-muted small">Belum upload</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($statusTab === 'pending'): ?>
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm btn-success btn-verify"
                                data-id="<?= $p['id'] ?>"
                                title="Verifikasi">
                            <i class="bi bi-check-lg"></i>
                        </button>
                        <button class="btn btn-sm btn-danger btn-reject"
                                data-id="<?= $p['id'] ?>"
                                title="Tolak">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    <?php elseif ($statusTab === 'verified'): ?>
                    <div class="small text-muted">
                        <i class="bi bi-check-circle text-success me-1"></i>
                        <?= $p['verified_at'] ? date('d/m/Y H:i', strtotime($p['verified_at'])) : '' ?>
                    </div>
                    <?php else: ?>
                    <div class="small text-danger">
                        <i class="bi bi-x-circle me-1"></i>Ditolak
                        <?php if ($p['notes']): ?>
                        <div class="text-muted"><?= esc($p['notes']) ?></div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center py-2">
        <small class="text-muted">Halaman <?= $page ?> dari <?= $totalPages ?></small>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $page - 1])) ?>">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php for ($pg = max(1, $page - 2); $pg <= min($totalPages, $page + 2); $pg++): ?>
                <li class="page-item <?= $pg === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $pg])) ?>"><?= $pg ?></a>
                </li>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $page + 1])) ?>">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>



<script>
(function () {
    var csrf    = '<?= csrf_token() ?>';
    var csrfVal = '<?= csrf_hash() ?>';

    function postAction(url, data, cb) {
        data[csrf] = csrfVal;
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams(data).toString()
        }).then(r => r.json()).then(cb).catch(function () {
            Swal.fire('Error', 'Koneksi gagal, coba lagi.', 'error');
        });
    }

    function reloadSuccess(msg) {
        Swal.fire({
            icon: 'success', title: 'Berhasil!',
            text: msg, timer: 1500, showConfirmButton: false
        }).then(function () { location.reload(); });
    }

    // Verify — pakai SweetAlert bukan confirm() bawaan
    document.querySelectorAll('.btn-verify').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = this.dataset.id;
            Swal.fire({
                title: 'Verifikasi Pembayaran?',
                text : 'Booking akan dikonfirmasi otomatis setelah pembayaran diverifikasi.',
                icon : 'question',
                showCancelButton : true,
                confirmButtonColor: '#198754',
                confirmButtonText : 'Ya, Verifikasi',
                cancelButtonText  : 'Batal',
            }).then(function (r) {
                if (! r.isConfirmed) return;
                postAction('/admin/payments/verify/' + id, {}, function (res) {
                    if (res.success) reloadSuccess(res.message);
                    else Swal.fire('Gagal', res.message, 'error');
                });
            });
        });
    });

    // Reject — pakai SweetAlert input bukan modal HTML
    document.querySelectorAll('.btn-reject').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = this.dataset.id;
            Swal.fire({
                title            : 'Tolak Pembayaran?',
                input            : 'textarea',
                inputPlaceholder : 'Masukkan alasan penolakan (misal: bukti tidak jelas, jumlah tidak sesuai)...',
                inputAttributes  : { rows: 3 },
                icon             : 'warning',
                showCancelButton : true,
                confirmButtonColor: '#dc3545',
                confirmButtonText : 'Tolak Pembayaran',
                cancelButtonText  : 'Batal',
                inputValidator: function (val) {
                    if (! val || val.trim().length < 5) {
                        return 'Alasan penolakan minimal 5 karakter.';
                    }
                }
            }).then(function (r) {
                if (! r.isConfirmed) return;
                postAction('/admin/payments/reject/' + id, { notes: r.value.trim() }, function (res) {
                    if (res.success) reloadSuccess(res.message);
                    else Swal.fire('Gagal', res.message, 'error');
                });
            });
        });
    });
}());
</script>

<?php endif; ?>

<?= $this->endSection() ?>
