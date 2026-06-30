<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Manajemen Lapangan</h5>
        <small class="text-muted"><?= count($fields) ?> lapangan terdaftar</small>
    </div>
    <a href="/admin/fields/create" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Tambah Lapangan
    </a>
</div>

<div class="row g-3">
    <?php foreach ($fields as $f): ?>
    <div class="col-md-4 col-lg-3">
        <div class="card h-100">
            <?php if (!empty($f['image'])): ?>
            <img src="/uploads/fields/<?= esc($f['image']) ?>"
                 class="card-img-top"
                 style="height:160px;object-fit:cover;border-radius:1rem 1rem 0 0"
                 alt="<?= esc($f['name']) ?>">
            <?php else: ?>
            <div class="bg-light d-flex align-items-center justify-content-center"
                 style="height:160px;border-radius:1rem 1rem 0 0">
                <i class="bi bi-grid-3x3 text-muted" style="font-size:3rem"></i>
            </div>
            <?php endif; ?>

            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold mb-0"><?= esc($f['name']) ?></h6>
                    <span class="badge <?= $f['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                        <?= $f['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                </div>
                <div class="d-flex gap-2 mb-2 flex-wrap">
                    <span class="badge bg-light text-dark border">
                        <i class="bi bi-house me-1"></i><?= ucfirst($f['type']) ?>
                    </span>
                    <span class="badge bg-light text-dark border">
                        <i class="bi bi-clock me-1"></i>
                        <?= date('H:i', strtotime($f['open_time'])) ?>–<?= date('H:i', strtotime($f['close_time'])) ?>
                    </span>
                </div>
                <div class="fw-bold text-success fs-5">
                    Rp <?= number_format($f['price_per_hour'], 0, ',', '.') ?>
                    <small class="text-muted fw-normal fs-6">/jam</small>
                </div>
                <?php if (!empty($f['description'])): ?>
                <p class="text-muted small mt-2 mb-0">
                    <?= esc(substr($f['description'], 0, 80)) ?>...
                </p>
                <?php endif; ?>
            </div>

            <div class="card-footer bg-white border-top-0 d-flex gap-2">
                <a href="/admin/fields/edit/<?= $f['id'] ?>"
                   class="btn btn-sm btn-outline-primary flex-fill">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <button class="btn btn-sm <?= $f['is_active'] ? 'btn-warning' : 'btn-success' ?> btn-toggle-field"
                        data-id="<?= (int)$f['id'] ?>"
                        title="<?= $f['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>">
                    <i class="bi bi-toggle-<?= $f['is_active'] ? 'on' : 'off' ?>"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger btn-delete-field"
                        data-id="<?= (int)$f['id'] ?>"
                        data-name="<?= esc($f['name']) ?>">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<script>
(function () {
    'use strict';

    window.addEventListener('load', function () {

        // Toggle aktif/nonaktif
        document.querySelectorAll('.btn-toggle-field').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = this.getAttribute('data-id');
                var data = {};
                data[CSRF_NAME] = CSRF_TOKEN;
                $.ajax({
                    url: '/admin/fields/toggle/' + id,
                    method: 'POST', data: data,
                    success: function (res) {
                        if (res.success) {
                            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Status lapangan diubah.', timer: 1200, showConfirmButton: false })
                                .then(function () { location.reload(); });
                        } else {
                            Swal.fire('Gagal', 'Terjadi kesalahan.', 'error');
                        }
                    },
                    error: function () { Swal.fire('Error', 'Koneksi gagal.', 'error'); }
                });
            });
        });

        // Hapus lapangan
        document.querySelectorAll('.btn-delete-field').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id   = this.getAttribute('data-id');
                var name = this.getAttribute('data-name');
                Swal.fire({
                    title: 'Hapus Lapangan?',
                    html: 'Lapangan <strong>' + name + '</strong> akan dihapus permanen.',
                    icon: 'warning', showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal',
                }).then(function (r) {
                    if (!r.isConfirmed) return;
                    var data = {};
                    data[CSRF_NAME] = CSRF_TOKEN;
                    $.ajax({
                        url: '/admin/fields/delete/' + id,
                        method: 'POST', data: data,
                        success: function (res) {
                            if (res.success) {
                                Swal.fire({ icon: 'success', title: 'Dihapus!', text: 'Lapangan berhasil dihapus.', timer: 1200, showConfirmButton: false })
                                    .then(function () { location.reload(); });
                            } else {
                                Swal.fire('Gagal', res.message || 'Terjadi kesalahan.', 'error');
                            }
                        },
                        error: function () { Swal.fire('Error', 'Koneksi gagal.', 'error'); }
                    });
                });
            });
        });

    }); // end window.load
}());
</script>

<?= $this->endSection() ?>
