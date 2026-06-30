<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#2563eb,#1d4ed8)">
            <i class="bi bi-calendar-check icon"></i>
            <p class="mb-1">Booking Hari Ini</p>
            <h3><?= (int)($stats['today_bookings'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#059669)">
            <i class="bi bi-cash-stack icon"></i>
            <p class="mb-1">Pendapatan Bulan Ini</p>
            <h3 style="font-size:1.4rem">Rp <?= number_format($stats['monthly_revenue'] ?? 0, 0, ',', '.') ?></h3>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#f59e0b,#d97706)">
            <i class="bi bi-hourglass-split icon"></i>
            <p class="mb-1">Menunggu Verifikasi</p>
            <h3><?= (int)($stats['pending_payments'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#8b5cf6,#7c3aed)">
            <i class="bi bi-people icon"></i>
            <p class="mb-1">Total Customer</p>
            <h3><?= (int)($total_customers ?? 0) ?></h3>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-bar-chart-line me-2 text-primary"></i>Pendapatan 6 Bulan Terakhir
                </h6>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" style="max-height:260px"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-pie-chart me-2 text-success"></i>Occupancy Lapangan
                </h6>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="occupancyChart" style="max-height:220px"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Bottom section -->
<div class="row g-3">
    <!-- Pending payments -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-credit-card me-2 text-warning"></i>Pembayaran Menunggu
                </h6>
                <a href="/admin/payments" class="btn btn-sm btn-outline-primary">Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($pending_payments)): ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-check-circle fs-2 text-success"></i>
                    <p class="small mt-2 mb-0">Tidak ada pembayaran menunggu</p>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach (array_slice($pending_payments, 0, 5) as $p): ?>
                    <a href="/admin/bookings/detail/<?= $p['booking_id'] ?>"
                       class="list-group-item list-group-item-action px-3 py-2">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="fw-semibold small"><?= esc($p['customer_name']) ?></div>
                                <div class="text-muted" style="font-size:.75rem">
                                    <?= esc($p['booking_code']) ?> &bull; <?= esc($p['field_name']) ?>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold small text-success">
                                    Rp <?= number_format($p['amount'], 0, ',', '.') ?>
                                </div>
                                <span class="badge bg-warning text-dark"><?= ucfirst($p['payment_method']) ?></span>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent bookings -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-journal-text me-2 text-primary"></i>Booking Terbaru
                </h6>
                <a href="/admin/bookings" class="btn btn-sm btn-outline-primary">Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="font-size:.83rem">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Customer</th>
                                <th>Lapangan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_bookings as $b): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($b['booking_code']) ?></td>
                                <td><?= esc($b['customer_name']) ?></td>
                                <td><?= esc($b['field_name']) ?></td>
                                <td><?= date('d/m/Y', strtotime($b['booking_date'])) ?></td>
                                <td>
                                    <span class="badge status-<?= $b['status'] ?>">
                                        <?= ucfirst($b['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/admin/bookings/detail/<?= $b['id'] ?>"
                                       class="btn btn-xs btn-outline-primary" style="font-size:.75rem;padding:2px 8px">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    fetch('/admin/dashboard/chart?type=revenue')
        .then(function(r) { return r.json(); })
        .then(function(res) {
            var labels = res.data.map(function(d) { return d.month; });
            var values = res.data.map(function(d) { return parseFloat(d.revenue); });
            new Chart(document.getElementById('revenueChart'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: values,
                        backgroundColor: 'rgba(37,99,235,.8)',
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            ticks: {
                                callback: function(v) {
                                    return 'Rp ' + (v / 1000).toFixed(0) + 'K';
                                }
                            }
                        }
                    }
                }
            });
        });

    // Occupancy Chart
    fetch('/admin/dashboard/chart?type=occupancy')
        .then(function(r) { return r.json(); })
        .then(function(res) {
            var labels = res.data.map(function(d) { return d.field_name; });
            var values = res.data.map(function(d) { return parseFloat(d.total_hours); });
            var colors = ['#2563eb','#10b981','#f59e0b','#8b5cf6','#ef4444'];
            new Chart(document.getElementById('occupancyChart'), {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: colors,
                        borderWidth: 2,
                        borderColor: '#fff',
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { font: { size: 11 }, padding: 10 }
                        }
                    }
                }
            });
        });
});
</script>

<?= $this->endSection() ?>
