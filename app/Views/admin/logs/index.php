<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0"><i class="bi bi-list-ul me-2 text-primary"></i>Log Aktivitas</h5>
        <small class="text-muted"><?= number_format($total) ?> log ditemukan</small>
    </div>
</div>

<form method="GET" action="/admin/logs" class="card mb-3">
    <div class="card-body py-2">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control form-control-sm"
                       placeholder="Cari deskripsi atau nama user..."
                       value="<?= esc($search ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select name="action" class="form-select form-select-sm">
                    <option value="">Semua Aksi</option>
                    <?php foreach ($actions as $a): ?>
                    <option value="<?= esc($a['action']) ?>"
                            <?= ($action ?? '') === $a['action'] ? 'selected' : '' ?>>
                        <?= esc($a['action']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="bi bi-search"></i> Cari
                </button>
                <a href="/admin/logs" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tblLogs" class="table table-hover mb-0" style="font-size:.8rem;width:100%">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $actionColors = [
                        'LOGIN'          => 'bg-success',
                        'LOGOUT'         => 'bg-secondary',
                        'REGISTER'       => 'bg-info',
                        'BOOKING_CREATE' => 'bg-primary',
                        'BOOKING_WALKIN' => 'bg-primary',
                        'BOOKING_CANCEL' => 'bg-warning text-dark',
                        'CANCEL_BOOKING' => 'bg-warning text-dark',
                        'CHECKIN'        => 'bg-success',
                        'CHECKOUT'       => 'bg-secondary',
                        'NOSHOW'         => 'bg-danger',
                        'PAYMENT_VERIFY' => 'bg-success',
                        'PAYMENT_REJECT' => 'bg-danger',
                        'PAYMENT_UPLOAD' => 'bg-info',
                        'WA_REMINDER'    => 'bg-success',
                        'WA_CONFIRM'     => 'bg-success',
                        'FIELD_CREATE'   => 'bg-primary',
                        'FIELD_UPDATE'   => 'bg-warning text-dark',
                        'FIELD_DELETE'   => 'bg-danger',
                    ];
                    foreach ($logs as $i => $log):
                        $color = $actionColors[$log['action']] ?? 'bg-secondary';
                    ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td class="text-nowrap"><?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?></td>
                        <td class="fw-semibold"><?= esc($log['user_name'] ?? 'System') ?></td>
                        <td>
                            <?php $logRole = $log['user_role'] ?? $log['role'] ?? null; ?>
                            <?php if ($logRole): ?>
                            <span class="badge <?= $logRole === 'admin' ? 'bg-danger' : 'bg-primary' ?>">
                                <?= ucfirst($logRole) ?>
                            </span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge <?= $color ?>"><?= esc($log['action']) ?></span></td>
                        <td><?= esc($log['description']) ?></td>
                        <td class="text-muted"><?= esc($log['ip_address']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    $('#tblLogs').DataTable({
        pageLength: 50, order: [[1,'desc']],
        language: {
            search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_',
            paginate: { next: '›', previous: '‹' }
        }
    });
});
</script>

<?= $this->endSection() ?>
