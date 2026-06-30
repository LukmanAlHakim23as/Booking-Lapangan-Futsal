<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FutsalGo - Sistem Booking Lapangan Futsal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --primary: #2563eb; --accent: #10b981; }
        body { font-family: 'Segoe UI', sans-serif; }
        .hero {
            background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 60%, #1e40af 100%);
            min-height: 90vh; display: flex; align-items: center; position: relative; overflow: hidden;
        }
        .hero::before {
            content: ''; position: absolute; top: -50%; right: -20%;
            width: 600px; height: 600px;
            background: rgba(255,255,255,.05); border-radius: 50%;
        }
        .hero::after {
            content: ''; position: absolute; bottom: -30%; left: -10%;
            width: 400px; height: 400px;
            background: rgba(16,185,129,.1); border-radius: 50%;
        }
        .hero-title { font-size: 3.5rem; font-weight: 800; line-height: 1.1; }
        .hero-subtitle { font-size: 1.25rem; opacity: .85; }
        .feature-icon { width: 56px; height: 56px; border-radius: 1rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .field-card { border-radius: 1.25rem; overflow: hidden; transition: transform .2s, box-shadow .2s; border: none; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        .field-card:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,.15); }
        .navbar { background: rgba(255,255,255,.95) !important; backdrop-filter: blur(10px); }
        .navbar-brand { font-weight: 800; color: var(--primary) !important; font-size: 1.4rem; }
        .btn-hero { padding: .75rem 2rem; border-radius: 3rem; font-weight: 600; font-size: 1rem; }
        .stat-number { font-size: 2.5rem; font-weight: 800; }
        @media (max-width: 768px) { .hero-title { font-size: 2.2rem; } }
    </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/"><i class="bi bi-dribbble me-1"></i>FutsalGo</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="#fields">Lapangan</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Fitur</a></li>
                <li class="nav-item"><a class="nav-link" href="#how">Cara Booking</a></li>
            </ul>
            <div class="d-flex gap-2">
                <a href="/auth/login" class="btn btn-outline-primary">Login</a>
                <a href="/auth/register" class="btn btn-primary">Daftar Gratis</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero text-white">
    <div class="container position-relative" style="z-index:10">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="badge bg-white bg-opacity-20 text-white px-3 py-2 mb-3">
                    <i class="bi bi-lightning-charge-fill me-1"></i>Booking Online 24/7
                </div>
                <h1 class="hero-title mb-3">Booking Lapangan Futsal <span style="color:#34d399">Lebih Mudah</span></h1>
                <p class="hero-subtitle mb-4">Sistem booking online terpercaya. Pilih lapangan, tentukan jadwal, dan bayar dengan mudah. Tersedia 5 lapangan indoor & outdoor.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="/auth/register" class="btn btn-success btn-hero">
                        <i class="bi bi-calendar-check me-2"></i>Booking Sekarang
                    </a>
                    <a href="#fields" class="btn btn-outline-light btn-hero">
                        <i class="bi bi-grid-3x3 me-2"></i>Lihat Lapangan
                    </a>
                </div>
                <div class="row g-3 mt-4">
                    <div class="col-4 text-center">
                        <div class="stat-number">5</div>
                        <small class="opacity-75">Lapangan</small>
                    </div>
                    <div class="col-4 text-center">
                        <div class="stat-number">24/7</div>
                        <small class="opacity-75">Booking Online</small>
                    </div>
                    <div class="col-4 text-center">
                        <div class="stat-number">3</div>
                        <small class="opacity-75">Metode Bayar</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center d-none d-lg-block">
                <div style="font-size:14rem;opacity:.15"><i class="bi bi-dribbble"></i></div>
            </div>
        </div>
    </div>
</section>

<!-- Fields -->
<section id="fields" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Lapangan Kami</h2>
            <p class="text-muted">Tersedia <?= count($fields) ?> lapangan dengan fasilitas terbaik</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php foreach ($fields as $f): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card field-card">
                    <?php if ($f['image']): ?>
                    <img src="/uploads/fields/<?= esc($f['image']) ?>" class="card-img-top" style="height:180px;object-fit:cover">
                    <?php else: ?>
                    <div class="d-flex align-items-center justify-content-center bg-gradient"
                         style="height:180px;background:linear-gradient(135deg,#1e3a5f,#2563eb)">
                        <i class="bi bi-grid-3x3 text-white" style="font-size:4rem;opacity:.5"></i>
                    </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="fw-bold mb-1"><?= esc($f['name']) ?></h5>
                            <span class="badge <?= $f['type'] === 'indoor' ? 'bg-primary' : 'bg-success' ?>"><?= ucfirst($f['type']) ?></span>
                        </div>
                        <div class="text-muted small mb-3"><i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($f['open_time'])) ?> – <?= date('H:i', strtotime($f['close_time'])) ?></div>
                        <?php if ($f['description']): ?>
                        <p class="text-muted small"><?= esc(substr($f['description'], 0, 80)) ?>...</p>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="fw-bold text-success fs-5">Rp <?= number_format($f['price_per_hour'], 0, ',', '.') ?><span class="text-muted fw-normal fs-6">/jam</span></div>
                            <a href="/auth/register" class="btn btn-primary btn-sm">Booking</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Features -->
<section id="features" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Kenapa FutsalGo?</h2>
            <p class="text-muted">Fitur lengkap untuk kemudahan booking lapangan futsal Anda</p>
        </div>
        <div class="row g-4">
            <?php
            $features = [
                ['bi-calendar-check','bg-primary','Booking Online','Pesan lapangan kapan saja dan di mana saja melalui website kami.'],
                ['bi-qr-code','bg-success','QRIS & Transfer','Pembayaran mudah via QRIS statis atau transfer bank, upload bukti bayar langsung di website.'],
                ['bi-clock-history','bg-warning','Scheduler Real-time','Lihat jadwal ketersediaan lapangan secara real-time sebelum booking.'],
                ['bi-whatsapp','bg-success','Notifikasi WhatsApp','Konfirmasi booking otomatis dikirim via WhatsApp oleh admin.'],
                ['bi-shield-check','bg-danger','Anti Double Booking','Sistem validasi otomatis mencegah terjadinya double booking.'],
                ['bi-receipt','bg-info','Riwayat Lengkap','Pantau status booking dan riwayat transaksi dengan mudah.'],
            ];
            foreach ($features as $f):
            ?>
            <div class="col-md-4 col-6">
                <div class="d-flex gap-3">
                    <div class="feature-icon <?= $f[1] ?> text-white flex-shrink-0"><?= "<i class='bi {$f[0]}'></i>" ?></div>
                    <div>
                        <h6 class="fw-bold mb-1"><?= $f[2] ?></h6>
                        <p class="text-muted small mb-0"><?= $f[3] ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How to Book -->
<section id="how" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Cara Booking</h2>
            <p class="text-muted">4 langkah mudah untuk booking lapangan</p>
        </div>
        <div class="row g-4 text-center">
            <?php
            $steps = [
                ['1','bi-person-plus','Daftar Akun','Buat akun gratis dengan email dan nomor HP Anda.'],
                ['2','bi-calendar-plus','Pilih Jadwal','Pilih lapangan, tanggal, dan jam yang Anda inginkan.'],
                ['3','bi-credit-card','Bayar','Transfer atau scan QRIS, lalu upload bukti pembayaran.'],
                ['4','bi-check-circle','Konfirmasi','Admin memverifikasi dan booking Anda dikonfirmasi!'],
            ];
            foreach ($steps as $step):
            ?>
            <div class="col-md-3 col-6">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 fw-bold"
                     style="width:50px;height:50px;font-size:1.25rem"><?= $step[0] ?></div>
                <h6 class="fw-bold"><?= $step[2] ?></h6>
                <p class="text-muted small"><?= $step[3] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/auth/register" class="btn btn-primary btn-hero">
                <i class="bi bi-play-circle me-2"></i>Mulai Booking Sekarang
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-4">
    <div class="container text-center">
        <div class="fw-bold fs-5 mb-1"><i class="bi bi-dribbble me-1"></i>FutsalGo</div>
        <p class="text-white-50 small mb-0">
            <?= esc($settings['app_address'] ?? '') ?> &bull;
            Sistem Booking Lapangan Futsal &bull; Tugas Akhir
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
