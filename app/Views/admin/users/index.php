<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>Manajemen User</h5>
        <small class="text-muted"><?= count($users) ?> user terdaftar</small>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tblUsers" class="table table-hover mb-0" style="font-size:.875rem;width:100%">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $i => $u): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold"
                                     style="width:32px;height:32px;font-size:.8rem;flex-shrink:0">
                                    <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                </div>
                                <span class="fw-semibold"><?= esc($u['name']) ?></span>
                            </div>
                        </td>
                        <td><?= esc($u['email']) ?></td>
                        <td><?= esc($u['phone']) ?></td>
                        <td>
                            <span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?>">
                                <?= ucfirst($u['role']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?= $u['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                                <?= $u['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <?php if ($u['id'] != session()->get('user_id')): ?>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-<?= $u['is_active'] ? 'warning' : 'success' ?> btn-toggle-user"
                                        data-id="<?= (int)$u['id'] ?>"
                                        title="<?= $u['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                    <i class="bi bi-toggle-<?= $u['is_active'] ? 'on' : 'off' ?>"></i>
                                </button>
                                <?php if ($u['role'] !== 'admin'): ?>
                                <button class="btn btn-outline-danger btn-delete-user"
                                        data-id="<?= (int)$u['id'] ?>"
                                        data-name="<?= esc($u['name']) ?>"
                                        title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                            <?php else: ?>
                            <span class="badge bg-light text-dark border">Anda</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    window.addEventListener('load', function () {

        // DataTable
        $('#tblUsers').DataTable({
            pageLength: 25,
            order: [[6, 'desc']],
            language: {
                search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_',
                paginate: { next: '›', previous: '‹' }
            }
        });

        // Toggle aktif/nonaktif
        document.querySelectorAll('.btn-toggle-user').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = this.getAttribute('data-id');
                var data = {};
                data[CSRF_NAME] = CSRF_TOKEN;
                $.ajax({
                    url: '/admin/users/toggle/' + id,
                    method: 'POST', data: data,
                    success: function (res) {
                        if (res.success) {
                            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Status user diubah.', timer: 1200, showConfirmButton: false })
                                .then(function () { location.reload(); });
                        } else {
                            Swal.fire('Gagal', 'Terjadi kesalahan.', 'error');
                        }
                    },
                    error: function () { Swal.fire('Error', 'Koneksi gagal.', 'error'); }
                });
            });
        });

        // Hapus user
        document.querySelectorAll('.btn-delete-user').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id   = this.getAttribute('data-id');
                var name = this.getAttribute('data-name');
                Swal.fire({
                    title: 'Hapus User?',
                    html: 'User <strong>' + name + '</strong> akan dihapus permanen.',
                    icon: 'warning', showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal',
                }).then(function (r) {
                    if (!r.isConfirmed) return;
                    var data = {};
                    data[CSRF_NAME] = CSRF_TOKEN;
                    $.ajax({
                        url: '/admin/users/delete/' + id,
                        method: 'POST', data: data,
                        success: function (res) {
                            if (res.success) {
                                Swal.fire({ icon: 'success', title: 'Dihapus!', text: 'User berhasil dihapus.', timer: 1200, showConfirmButton: false })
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
