<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($title ?? 'Admin') ?> - FutsalGo</title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/app.css">

    <style>
        body { background: #f0f4f8; font-family: 'Segoe UI', sans-serif; }
        #sidebar {
            width: var(--sidebar-w); height: 100vh; position: fixed; top: 0; left: 0;
            background: linear-gradient(180deg, #1e3a5f 0%, #0f2540 100%);
            overflow-y: auto; z-index: 1000; transition: transform .3s;
        }
        #sidebar .brand          { padding: 1.5rem 1.25rem; border-bottom: 1px solid rgba(255,255,255,.1); }
        #sidebar .brand h5       { color: #fff; font-weight: 700; margin: 0; font-size: 1.1rem; }
        #sidebar .brand small    { color: rgba(255,255,255,.45); font-size: .72rem; }
        #sidebar .nav-section    { padding: .6rem 1.25rem .25rem; color: rgba(255,255,255,.35); font-size: .68rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        #sidebar .nav-link       { color: rgba(255,255,255,.72); padding: .55rem 1.25rem; border-radius: .5rem; margin: .1rem .5rem; display: flex; align-items: center; gap: .7rem; font-size: .855rem; transition: .2s; }
        #sidebar .nav-link:hover,
        #sidebar .nav-link.active { background: rgba(255,255,255,.14); color: #fff; }
        #sidebar .nav-link i     { font-size: 1rem; width: 1.1rem; flex-shrink: 0; }
        #main    { margin-left: var(--sidebar-w); min-height: 100vh; }
        .topbar  { background: #fff; padding: .75rem 1.5rem; border-bottom: 1px solid #e5e7eb; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 999; box-shadow: 0 1px 3px rgba(0,0,0,.05); }
        .content { padding: 1.5rem; }

        /* Mobile sidebar */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main { margin-left: 0; }
        }
    </style>
    <?= $extra_css ?? '' ?>
</head>
<body>

<!-- ======================== SIDEBAR ======================== -->
<nav id="sidebar">
    <div class="brand">
        <h5><i class="bi bi-dribbble me-2 text-success"></i>FutsalGo</h5>
        <small>Admin Panel</small>
    </div>

    <div class="nav-section mt-2">Utama</div>
    <a href="/admin/dashboard" class="nav-link <?= uri_string() === 'admin/dashboard' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="/admin/scheduler" class="nav-link <?= strpos(uri_string(), 'admin/scheduler') !== false ? 'active' : '' ?>">
        <i class="bi bi-calendar3"></i> Scheduler
    </a>

    <div class="nav-section">Booking</div>
    <a href="/admin/bookings" class="nav-link <?= strpos(uri_string(), 'admin/bookings') !== false ? 'active' : '' ?>">
        <i class="bi bi-journal-text"></i> Booking
    </a>
    <a href="/admin/payments" class="nav-link <?= strpos(uri_string(), 'admin/payments') !== false ? 'active' : '' ?>">
        <i class="bi bi-credit-card"></i> Pembayaran
    </a>

    <div class="nav-section">Master Data</div>
    <a href="/admin/fields" class="nav-link <?= strpos(uri_string(), 'admin/fields') !== false ? 'active' : '' ?>">
        <i class="bi bi-grid-3x3"></i> Lapangan
    </a>
    <a href="/admin/users" class="nav-link <?= strpos(uri_string(), 'admin/users') !== false ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Users
    </a>

    <div class="nav-section">Laporan</div>
    <a href="/admin/reports" class="nav-link <?= strpos(uri_string(), 'admin/reports') !== false ? 'active' : '' ?>">
        <i class="bi bi-bar-chart"></i> Laporan
    </a>
    <a href="/admin/logs" class="nav-link <?= strpos(uri_string(), 'admin/logs') !== false ? 'active' : '' ?>">
        <i class="bi bi-list-ul"></i> Log Aktivitas
    </a>
    <a href="/admin/whatsapp/reminders"
       class="nav-link <?= strpos(uri_string(), 'admin/whatsapp') !== false ? 'active' : '' ?>"
       id="waReminderNav">
        <i class="bi bi-whatsapp"></i> WA Reminder
        <span class="badge bg-danger ms-auto" id="waBadge" style="display:none">0</span>
    </a>

    <div class="nav-section">Pengaturan</div>
    <a href="/admin/profile" class="nav-link <?= strpos(uri_string(), 'admin/profile') !== false ? 'active' : '' ?>">
        <i class="bi bi-person-gear"></i> Profil Saya
    </a>
    <a href="/admin/settings" class="nav-link <?= strpos(uri_string(), 'admin/settings') !== false ? 'active' : '' ?>">
        <i class="bi bi-gear"></i> Pengaturan
    </a>
    <a href="/auth/logout" class="nav-link" style="color:rgba(255,100,100,.8)">
        <i class="bi bi-box-arrow-left"></i> Logout
    </a>
</nav>

<!-- ======================== MAIN ======================== -->
<div id="main">
    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-md-none"
                    onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>
            <h6 class="mb-0 fw-semibold text-truncate" style="max-width:300px">
                <?= esc($title ?? '') ?>
            </h6>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger d-none d-sm-inline"><?= esc(session()->get('role') ?? '') ?></span>
            <a href="/admin/profile" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
                <?php if (session()->get('avatar')): ?>
                <img src="/uploads/avatars/<?= esc(session()->get('avatar')) ?>"
                     class="rounded-circle object-fit-cover"
                     style="width:32px;height:32px;" alt="Avatar">
                <?php else: ?>
                <div class="rounded-circle bg-danger d-flex align-items-center justify-content-center text-white fw-bold"
                     style="width:32px;height:32px;font-size:.85rem;flex-shrink:0">
                    <?= strtoupper(substr(session()->get('name') ?? 'A', 0, 1)) ?>
                </div>
                <?php endif; ?>
                <span class="fw-semibold small d-none d-sm-inline"><?= esc(session()->get('name') ?? '') ?></span>
            </a>
            <a href="/auth/logout" class="btn btn-sm btn-outline-danger ms-1" title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="content">
        <!-- Flash messages -->
        <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i><?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-warning alert-dismissible fade show">
            <ul class="mb-0 ps-3">
                <?php foreach ((array)session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Page content -->
        <?= $this->renderSection('content') ?>
    </div>
</div>

<!-- ======================== SCRIPTS ======================== -->
<!-- jQuery (HARUS sebelum Bootstrap) -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<!-- Custom JS -->
<script src="/assets/js/app.js"></script>

<script>
/* ---- CSRF globals ---- */
var CSRF_TOKEN = '<?= csrf_hash() ?>';
var CSRF_NAME  = '<?= csrf_token() ?>';

/* ---- WA Reminder: badge + auto-send global (berjalan di semua halaman admin) ---- */
var _waAutoSendKey = 'futsalgo_autosend';
var _waSentKey     = 'futsalgo_wa_sent';

function _waSentSet() {
    try { return new Set(JSON.parse(localStorage.getItem(_waSentKey) || '[]')); }
    catch(e) { return new Set(); }
}
function _waMarkSent(id) {
    var s = _waSentSet(); s.add(String(id));
    var a = Array.from(s); if (a.length > 100) a = a.slice(-100);
    localStorage.setItem(_waSentKey, JSON.stringify(a));
}
function _waAlreadySent(id) { return _waSentSet().has(String(id)); }
function _waIsAutoOn()      { return localStorage.getItem(_waAutoSendKey) !== 'off'; }

function checkWaBadge() {
    fetch('/admin/whatsapp/check-reminders')
        .then(function(r) { return r.json(); })
        .then(function(res) {
            /* Update badge sidebar */
            var badge = document.getElementById('waBadge');
            if (badge) {
                if (res.count > 0) { badge.textContent = res.count; badge.style.display = 'inline-block'; }
                else               { badge.style.display = 'none'; }
            }

            /* Auto-send: 25-35 menit sebelum main, belum pernah dikirim, toggle ON */
            if (_waIsAutoOn() && res.bookings) {
                res.bookings.forEach(function(b) {
                    var min = parseInt(b.minutes_left, 10);
                    if (min >= 25 && min <= 35 && !_waAlreadySent(b.id)) {
                        _waMarkSent(b.id);
                        /* Buka WA di tab baru setelah 1.2 detik */
                        setTimeout(function() { window.open(b.wa_url, '_blank'); }, 1200);
                        /* Toast notifikasi */
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: '⏰ Auto-Reminder Terkirim!',
                                html: 'WA dikirim ke <strong>' + b.customer_name + '</strong><br>'
                                    + '<small class="text-muted">' + b.field_name + ' — ' + b.minutes_left + ' menit lagi</small>',
                                timer: 5000,
                                showConfirmButton: false,
                                toast: true,
                                position: 'bottom-end',
                            });
                        }
                    }
                });
            }
        })
        .catch(function() { /* silent */ });
}

window.addEventListener('load', function() {
    checkWaBadge();
    setInterval(checkWaBadge, 60000); /* poll tiap 60 detik */
});
</script>

<?= $extra_js ?? '' ?>
</body>
</html>
