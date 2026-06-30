<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($title ?? 'Customer') ?> - FutsalGo</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/app.css">

    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .navbar { background: #fff !important; box-shadow: 0 1px 4px rgba(0,0,0,.07); }
        .navbar-brand { font-weight: 800; color: var(--primary) !important; font-size: 1.25rem; }
        .nav-link { font-size: .88rem; }
    </style>
    <?= $extra_css ?? '' ?>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/customer/dashboard">
            <i class="bi bi-dribbble me-1 text-success"></i>FutsalGo
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() === 'customer/dashboard' ? 'fw-semibold text-primary' : '' ?>"
                       href="/customer/dashboard">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(),'customer/booking') !== false && strpos(uri_string(),'history') === false ? 'fw-semibold text-primary' : '' ?>"
                       href="/customer/booking">
                        <i class="bi bi-plus-circle me-1"></i>Booking
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(),'history') !== false ? 'fw-semibold text-primary' : '' ?>"
                       href="/customer/booking/history">
                        <i class="bi bi-journal me-1"></i>Riwayat
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(),'scheduler') !== false ? 'fw-semibold text-primary' : '' ?>"
                       href="/customer/scheduler">
                        <i class="bi bi-calendar3 me-1"></i>Jadwal
                    </a>
                </li>
                <li class="nav-item dropdown ms-lg-2">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                       data-bs-toggle="dropdown">
                        <?php if (session()->get('avatar')): ?>
                        <img src="/uploads/avatars/<?= esc(session()->get('avatar')) ?>"
                             class="rounded-circle object-fit-cover"
                             style="width:28px;height:28px;flex-shrink:0" alt="Avatar">
                        <?php else: ?>
                        <span class="avatar-sm bg-primary text-white">
                            <?= strtoupper(substr(session()->get('name') ?? 'U', 0, 1)) ?>
                        </span>
                        <?php endif; ?>
                        <span class="d-none d-lg-inline"><?= esc(session()->get('name') ?? '') ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item" href="/customer/profile">
                            <i class="bi bi-person me-2"></i>Profil Saya
                        </a></li>
                        <li><a class="dropdown-item" href="/customer/booking/history">
                            <i class="bi bi-journal me-2"></i>Riwayat Booking
                        </a></li>
                        <li><a class="dropdown-item" href="/customer/booking">
                            <i class="bi bi-plus-circle me-2"></i>Booking Baru
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="/auth/logout">
                            <i class="bi bi-box-arrow-left me-2"></i>Logout
                        </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-4">
    <!-- Flash messages -->
    <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i><?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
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

    <?= $this->renderSection('content') ?>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script src="/assets/js/app.js"></script>

<script>
var CSRF_TOKEN = '<?= csrf_hash() ?>';
var CSRF_NAME  = '<?= csrf_token() ?>';
</script>

<?= $extra_js ?? '' ?>
</body>
</html>
