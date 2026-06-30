<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Manajemen Booking</h5>
        <small class="text-muted">Total: <?= number_format($total) ?> booking</small>
    </div>
    <a href="/admin/bookings/create" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Booking Walk-In
    </a>
</div>

<!-- Filter & Search -->
<form method="GET" action="/admin/bookings" class="card mb-3">
    <div class="card-body py-2">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control form-control-sm"
                       placeholder="Cari kode, nama, atau HP..."
                       value="<?= esc($filters['search'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <?php foreach (['pending'=>'Pending','confirmed'=>'Confirmed','checkin'=>'Check-In','checkout'=>'Selesai','noshow'=>'No-Show','cancelled'=>'Dibatalkan','expired'=>'Expired'] as $v=>$l): ?>
                    <option value="<?= $v ?>" <?= ($filters['status'] ?? '') === $v ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="field_id" class="form-select form-select-sm">
                    <option value="">Semua Lapangan</option>
                    <?php foreach ($fields as $f): ?>
                    <option value="<?= $f['id'] ?>" <?= ($filters['field_id'] ?? '') == $f['id'] ? 'selected' : '' ?>>
                        <?= esc($f['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="bi bi-search"></i>
                </button>
                <a href="/admin/bookings" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tblBookings" class="table table-hover mb-0" style="font-size:.83rem;width:100%">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Kode Booking</th>
                        <th>Customer</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Total</th>
                        <th>Tipe</th>
                        <th>Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $i => $b): ?>
                    <tr data-status="<?= $b['status'] ?>">
                        <td><?= $i + 1 ?></td>
                        <td>
                            <a href="/admin/bookings/detail/<?= $b['id'] ?>"
                               class="fw-semibold text-decoration-none">
                                <?= esc($b['booking_code']) ?>
                            </a>
                        </td>
                        <td><?= esc($b['customer_name']) ?></td>
                        <td><?= esc($b['field_name']) ?></td>
                        <td><?= date('d/m/Y', strtotime($b['booking_date'])) ?></td>
                        <td><?= date('H:i', strtotime($b['start_time'])) ?>-<?= date('H:i', strtotime($b['end_time'])) ?></td>
                        <td>Rp <?= number_format($b['total_price'], 0, ',', '.') ?></td>
                        <td>
                            <span class="badge <?= $b['booking_type']==='online' ? 'bg-primary' : 'bg-secondary' ?>">
                                <?= ucfirst($b['booking_type']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($b['payment_status']): ?>
                            <span class="badge <?= $b['payment_status']==='verified' ? 'bg-success' : ($b['payment_status']==='rejected' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                                <?= ucfirst($b['payment_status']) ?>
                            </span>
                            <?php else: ?>–<?php endif; ?>
                        </td>
                        <td>
                            <span class="badge status-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="/admin/bookings/detail/<?= $b['id'] ?>"
                                   class="btn btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if ($b['status']==='confirmed'): ?>
                                <button class="btn btn-success btn-checkin"
                                        data-id="<?= $b['id'] ?>" title="Check-In">
                                    <i class="bi bi-door-open"></i>
                                </button>
                                <?php endif; ?>
                                <?php if ($b['status']==='checkin'): ?>
                                <button class="btn btn-secondary btn-checkout"
                                        data-id="<?= $b['id'] ?>" title="Check-Out">
                                    <i class="bi bi-door-closed"></i>
                                </button>
                                <?php endif; ?>
                                <?php if (in_array($b['status'],['confirmed','checkin'])): ?>
                                <a href="/admin/whatsapp/send/<?= $b['id'] ?>"
                                   target="_blank" class="btn btn-success" title="WA Reminder">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                                <?php endif; ?>
                                <?php if (!in_array($b['status'],['checkout','cancelled','expired'])): ?>
                                <button class="btn btn-outline-danger btn-cancel"
                                        data-id="<?= $b['id'] ?>" title="Batalkan">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center py-2">
        <small class="text-muted">
            Menampilkan <?= number_format(count($bookings)) ?> dari <?= number_format($total) ?> booking
        </small>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $page - 1])) ?>">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($filters, ['page' => $p])) ?>">
                        <?= $p ?>
                    </a>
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
document.addEventListener('DOMContentLoaded', function() {

    var table = $('#tblBookings').DataTable({
        pageLength: 25,
        order: [[4,'desc']],
        language: {
            search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_-_END_ dari _TOTAL_',
            paginate: { next: '›', previous: '‹' }
        }
    });

    // Filter status buttons
    document.querySelectorAll('.filter-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn')
                .forEach(function(b) { b.classList.remove('btn-primary'); b.classList.add('btn-outline-secondary'); });
            this.classList.add('btn-primary');
            this.classList.remove('btn-outline-secondary');
            var status = this.dataset.status;
            table.column(9).search(status ? status : '', true, false).draw();
        });
    });

    // Check-In
    $(document).on('click', '.btn-checkin', function() {
        var id = $(this).data('id');
        confirmAction('Konfirmasi check-in untuk booking ini?', '/admin/bookings/checkin/' + id, {});
    });

    // Check-Out
    $(document).on('click', '.btn-checkout', function() {
        var id = $(this).data('id');
        confirmAction('Konfirmasi check-out untuk booking ini?', '/admin/bookings/checkout/' + id, {});
    });

    // Cancel
    $(document).on('click', '.btn-cancel', function() {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Batalkan Booking?',
            text: 'Booking yang dibatalkan tidak dapat dikembalikan.',
            icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Ya, Batalkan', cancelButtonText: 'Tidak',
        }).then(function(r) {
            if (r.isConfirmed) ajaxPost('/admin/bookings/cancel/' + id, {});
        });
    });
});
</script>

<?= $this->endSection() ?>
