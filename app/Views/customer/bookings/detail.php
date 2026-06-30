<?php date_default_timezone_set('Asia/Jakarta'); ?>
<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<?php if (! empty($notifs)): ?>
    <?php foreach ($notifs as $notif): ?>
        <div class="alert alert-<?= $notif['action'] === 'PAYMENT_VERIFIED' ? 'success' : 'warning' ?> alert-dismissible fade show py-2 mb-3">
            <i class="bi bi-<?= $notif['action'] === 'PAYMENT_VERIFIED' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
            <strong><?= $notif['action'] === 'PAYMENT_VERIFIED' ? 'Pembayaran Dikonfirmasi' : 'Pembayaran Ditolak' ?>:</strong>
            <?= esc($notif['description']) ?>
            <div class="small text-muted mt-1">
                <?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">
        <i class="bi bi-journal-text me-2 text-primary"></i>Detail Booking
    </h5>
    <a href="/customer/booking/history" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row g-3">

    <!-- ===== KIRI: Info Booking ===== -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold fs-6"><?= esc($booking['booking_code']) ?></span>
                    <span class="badge status-<?= $booking['status'] ?> fs-6">
                        <?= ucfirst($booking['status']) ?>
                    </span>
                </div>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Lapangan</small>
                        <span class="fw-semibold"><?= esc($booking['field_name']) ?></span>
                        <span class="badge bg-secondary ms-1"><?= $booking['field_type'] ?></span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Tanggal</small>
                        <span class="fw-semibold">
                            <?= date('l, d F Y', strtotime($booking['booking_date'])) ?>
                        </span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Waktu</small>
                        <span class="fw-semibold">
                            <?= date('H:i', strtotime($booking['start_time'])) ?>
                            –
                            <?= date('H:i', strtotime($booking['end_time'])) ?>
                            <span class="text-muted">(<?= $booking['duration'] ?> jam)</span>
                        </span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Tipe Booking</small>
                        <span class="badge <?= $booking['booking_type'] === 'online' ? 'bg-primary' : 'bg-secondary' ?>">
                            <?= ucfirst($booking['booking_type']) ?>
                        </span>
                    </div>
                    <?php if (!empty($booking['notes'])): ?>
                        <div class="col-12">
                            <small class="text-muted d-block">Catatan</small>
                            <span><?= esc($booking['notes']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Harga/Jam</small>
                        <div>Rp <?= number_format($booking['price_per_hour'], 0, ',', '.') ?></div>
                    </div>
                    <div>
                        <small class="text-muted">Durasi</small>
                        <div><?= $booking['duration'] ?> Jam</div>
                    </div>
                    <div class="text-end">
                        <small class="text-muted">Total Bayar</small>
                        <div class="fs-3 fw-bold text-success">
                            Rp <?= number_format($booking['total_price'], 0, ',', '.') ?>
                        </div>
                    </div>
                </div>

                <?php if (!empty($booking['expired_at']) && $booking['status'] === 'pending'): ?>
                    <!-- COUNTDOWN KADALUARSA REALTIME -->
                    <?php
                    $expiredTs  = strtotime($booking['expired_at']);
                    $serverNow  = time();
                    $remaining  = $expiredTs - $serverNow; // detik tersisa di server
                    ?>
                    <?php
                    // Konteks: seberapa dekat waktu main?
                    $playStartTs2 = strtotime($booking['booking_date'] . ' ' . $booking['start_time']);
                    $minsToPlay   = (int) round(($playStartTs2 - time()) / 60);
                    ?>
                    <?php if ($minsToPlay > 0 && $minsToPlay <= 60): ?>
                        <div class="alert alert-danger small py-2 mt-2 mb-0">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            <strong>Segera bayar!</strong> Main dimulai <?= $minsToPlay ?> menit lagi.
                            Deadline pembayaran: <strong><?= date('H:i', $playStartTs2 - 1800) ?></strong>.
                        </div>
                    <?php else: ?>
                        <div class="alert small py-2 mt-2 mb-0 alert-info">
                            <i class="bi bi-info-circle me-1"></i>
                            Bayar sebelum <strong><?= date('H:i, d/m/Y', $expiredTs) ?></strong>
                            atau minimal 30 menit sebelum waktu main.
                        </div>
                    <?php endif; ?>
                    <div class="mt-2" id="expiredContainer">
                        <div class="alert <?= $remaining > 0 ? 'alert-warning' : 'alert-danger' ?> py-2 mb-0"
                            id="expiredAlert">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-clock-history fs-5"></i>
                                <div>
                                    <div class="small fw-semibold">
                                        <?= $remaining > 0 ? 'Batas Waktu Pembayaran:' : 'Booking Kadaluarsa!' ?>
                                    </div>
                                    <div id="countdownDisplay" class="fw-bold fs-5">
                                        <?php if ($remaining > 0):
                                            $h = floor($remaining / 3600);
                                            $m = floor(($remaining % 3600) / 60);
                                            $s = $remaining % 60;
                                            echo sprintf('%02d:%02d:%02d', $h, $m, $s);
                                        else: ?>
                                            00:00:00
                                        <?php endif; ?>
                                    </div>
                                    <div class="small text-muted">
                                        Kadaluarsa: <?= date('d/m/Y H:i', $expiredTs) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($booking['status'] === 'pending'):
                $bStartTs = strtotime($booking['booking_date'] . ' ' . $booking['start_time']);
                $canEdit  = ($booking['status'] === 'pending') && (($bStartTs - time()) >= 30 * 60);
            ?>
                <div class="card-footer bg-white d-flex gap-2 flex-wrap">
                    <?php if ($canEdit): ?>
                        <a href="/customer/booking/edit/<?= $booking['id'] ?>"
                            class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-pencil me-1"></i>Ubah Lapangan / Pembayaran
                        </a>
                    <?php else: ?>
                        <button class="btn btn-outline-secondary btn-sm" disabled
                            title="Tidak bisa diubah kurang dari 30 menit sebelum bermain">
                            <i class="bi bi-lock me-1"></i>Ubah (Terkunci)
                        </button>
                    <?php endif; ?>
                    <button class="btn btn-outline-danger btn-sm" id="btnCancel">
                        <i class="bi bi-x-circle me-1"></i>Batalkan Booking
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ===== KANAN: Pembayaran ===== -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-credit-card me-2 text-warning"></i>Pembayaran
                </h6>
            </div>
            <div class="card-body">
                <?php
                $hasPayment   = !empty($booking['payment_method']);
                $payStatus    = $booking['payment_status'] ?? '';
                $isVerified   = ($payStatus === 'verified');
                $isActive     = in_array($booking['status'], ['pending', 'confirmed']);
                // Tampilkan info rekening jika: booking aktif DAN (belum upload atau payment ditolak)
                $needTransfer = $isActive
                    && in_array($booking['payment_method'] ?? '', ['transfer', 'qris'])
                    && $payStatus !== 'verified';
                ?>

                <?php if (!$hasPayment): ?>
                    <div class="text-muted small text-center py-3">
                        <i class="bi bi-info-circle fs-2 d-block mb-2"></i>
                        Tidak ada data pembayaran.
                    </div>

                <?php elseif ($isVerified): ?>
                    <div class="text-center py-3">
                        <i class="bi bi-check-circle-fill text-success" style="font-size:3rem"></i>
                        <div class="fw-semibold text-success mt-2">Pembayaran Terverifikasi</div>
                        <small class="text-muted">Metode: <?= ucfirst($booking['payment_method']) ?></small>
                    </div>

                <?php else: ?>
                    <div class="mb-3">
                        <small class="text-muted d-block">Metode</small>
                        <span class="fw-semibold"><?= ucfirst($booking['payment_method']) ?></span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Status Pembayaran</small>
                        <span class="badge fs-6 <?= $payStatus === 'rejected' ? 'bg-danger' : 'bg-warning text-dark' ?>">
                            <?= ucfirst($payStatus ?: 'Pending') ?>
                        </span>
                    </div>

                    <?php if ($payStatus === 'rejected'): ?>
                        <div class="alert alert-danger small py-2 mb-3">
                            <i class="bi bi-x-circle me-1"></i>
                            Pembayaran ditolak. Upload ulang bukti bayar yang valid.
                        </div>
                    <?php endif; ?>

                    <?php if ($needTransfer): ?>
                        <?php if ($booking['payment_method'] === 'transfer'): ?>
                            <div class="bg-light rounded p-3 mb-3">
                                <div class="small fw-semibold mb-2">Transfer ke:</div>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-muted">Bank</span>
                                    <strong><?= esc($settings['bank_name'] ?? '-') ?></strong>
                                </div>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-muted">No. Rek</span>
                                    <strong><?= esc($settings['bank_account'] ?? '-') ?></strong>
                                </div>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-muted">Atas Nama</span>
                                    <strong><?= esc($settings['bank_holder'] ?? '-') ?></strong>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between small">
                                    <span class="text-muted">Jumlah Transfer</span>
                                    <strong class="text-success">
                                        Rp <?= number_format($booking['total_price'], 0, ',', '.') ?>
                                    </strong>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-center mb-3">
                                <?php if (!empty($settings['qris_image'])): ?>
                                    <img src="/uploads/<?= esc($settings['qris_image']) ?>"
                                        class="img-fluid rounded" style="max-height:180px">
                                <?php else: ?>
                                    <p class="text-muted small">QRIS belum dikonfigurasi. Hubungi admin.</p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if ($payStatus !== 'verified'): ?>
                        <div class="border rounded p-3">
                            <small class="fw-semibold d-block mb-2">
                                <i class="bi bi-upload me-1"></i>Bukti Pembayaran
                            </small>

                            <?php if (!empty($booking['proof_image'])): ?>
                                <div class="mb-2 text-center">
                                    <a href="/uploads/payment_proofs/<?= esc($booking['proof_image']) ?>" target="_blank">
                                        <img src="/uploads/payment_proofs/<?= esc($booking['proof_image']) ?>"
                                            class="img-thumbnail" style="max-height:120px">
                                    </a>
                                </div>
                            <?php endif; ?>

                            <?php
                            $payStatus  = strtolower($booking['payment_status'] ?? '');
                            $proofImage = $booking['proof_image'] ?? '';
                            ?>

                            <div class="card mt-3">
                                <div class="card-body">

                                    <h6 class="mb-3">
                                        <i class="fas fa-upload"></i> Bukti Pembayaran
                                    </h6>

                                    <?php if ($payStatus === 'pending' && !empty($proofImage)): ?>

                                        <div class="alert alert-warning">
                                            Bukti pembayaran sudah diupload dan sedang menunggu verifikasi admin.
                                        </div>

                                        <div class="text-center">
                                            <img src="<?= base_url('uploads/payments/' . $proofImage) ?>"
                                                class="img-fluid rounded border"
                                                style="max-height:300px;">
                                        </div>

                                    <?php elseif ($payStatus === 'approved'): ?>

                                        <div class="alert alert-success">
                                            Pembayaran telah diverifikasi.
                                        </div>

                                        <?php if (!empty($proofImage)): ?>
                                            <div class="text-center">
                                                <img src="<?= base_url('uploads/payments/' . $proofImage) ?>"
                                                    class="img-fluid rounded border"
                                                    style="max-height:300px;">
                                            </div>
                                        <?php endif; ?>

                                    <?php elseif ($payStatus === 'rejected'): ?>

                                        <div class="alert alert-danger">
                                            Bukti pembayaran ditolak. Silakan upload ulang.
                                        </div>

                                        <form action="<?= site_url('customer/payment/upload/' . $booking['id']) ?>"
                                            method="post"
                                            enctype="multipart/form-data">

                                            <?= csrf_field() ?>

                                            <div class="mb-3">
                                                <input type="file"
                                                    name="proof_image"
                                                    class="form-control"
                                                    accept=".jpg,.jpeg,.png,.gif,.webp"
                                                    required>
                                            </div>

                                            <button type="submit" class="btn btn-primary">
                                                Upload Bukti Pembayaran
                                            </button>
                                        </form>

                                    <?php else: ?>

                                        <!-- STATUS KOSONG ATAU PENDING TANPA FILE -->
                                        <form action="<?= site_url('customer/payment/upload/' . $booking['id']) ?>"
                                            method="post"
                                            enctype="multipart/form-data">

                                            <?= csrf_field() ?>

                                            <div class="mb-3">
                                                <label class="form-label">
                                                    Upload Bukti Transfer
                                                </label>

                                                <input type="file"
                                                    name="proof_image"
                                                    class="form-control"
                                                    accept=".jpg,.jpeg,.png,.gif,.webp"
                                                    required>
                                            </div>

                                            <button type="submit" class="btn btn-success">
                                                Upload Bukti Pembayaran
                                            </button>
                                        </form>

                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>
            </div>
        </div>

        <!-- WhatsApp Admin -->
        <?php if (!empty($settings['app_phone'])): ?>
            <div class="card mt-3">
                <div class="card-body py-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-whatsapp text-success fs-4"></i>
                        <div class="flex-fill">
                            <div class="small fw-semibold">Butuh bantuan?</div>
                            <div class="text-muted" style="font-size:.8rem">Hubungi admin via WhatsApp</div>
                        </div>
                        <a href="https://wa.me/<?= esc($settings['app_phone']) ?>?text=<?= urlencode('Halo admin, saya butuh bantuan terkait booking ' . $booking['booking_code']) ?>"
                            target="_blank" class="btn btn-success btn-sm">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    (function() {
        'use strict';

        window.addEventListener('load', function() {

            /* ---- Countdown kadaluarsa realtime ---- */
            <?php if (!empty($booking['expired_at']) && $booking['status'] === 'pending' && time() < strtotime($booking['expired_at'])): ?>
                    (function() {
                        /* Sisa detik di server saat halaman dimuat */
                        var remaining = <?= max(0, strtotime($booking['expired_at']) - time()) ?>;
                        var display = document.getElementById('countdownDisplay');
                        var alert = document.getElementById('expiredAlert');

                        function tick() {
                            if (remaining <= 0) {
                                /* Kadaluarsa! */
                                if (display) display.textContent = '00:00:00';
                                if (alert) {
                                    alert.className = 'alert alert-danger py-2 mb-0';
                                    alert.querySelector('.fw-semibold').textContent = 'Booking Kadaluarsa!';
                                }
                                /* Reload setelah 3 detik agar status terupdate */
                                setTimeout(function() {
                                    location.reload();
                                }, 3000);
                                clearInterval(timer);
                                return;
                            }

                            remaining--;
                            var h = Math.floor(remaining / 3600);
                            var m = Math.floor((remaining % 3600) / 60);
                            var s = remaining % 60;

                            var str = (h < 10 ? '0' + h : h) + ':' +
                                (m < 10 ? '0' + m : m) + ':' +
                                (s < 10 ? '0' + s : s);

                            if (display) display.textContent = str;

                            /* Ubah warna jika < 30 menit */
                            if (remaining < 1800 && alert) {
                                alert.className = 'alert alert-danger py-2 mb-0';
                            }
                        }

                        tick();
                        var timer = setInterval(tick, 1000);
                    }());
            <?php endif; ?>

            /* ---- Tombol batalkan booking ---- */
            var btnCancel = document.getElementById('btnCancel');
            if (btnCancel) {
                btnCancel.addEventListener('click', function() {
                    var bookingId = <?= (int)$booking['id'] ?>;
                    Swal.fire({
                        title: 'Batalkan Booking?',
                        text: 'Booking yang sudah dibatalkan tidak dapat dikembalikan.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        confirmButtonText: 'Ya, Batalkan',
                        cancelButtonText: 'Tidak',
                    }).then(function(r) {
                        if (!r.isConfirmed) return;
                        var data = {};
                        data[CSRF_NAME] = CSRF_TOKEN;
                        $.post('/customer/booking/cancel/' + bookingId, data, function(res) {
                            if (res.success) {
                                Swal.fire('Dibatalkan!', res.message, 'success')
                                    .then(function() {
                                        window.location.href = '/customer/booking/history';
                                    });
                            } else {
                                Swal.fire('Gagal', res.message || 'Terjadi kesalahan.', 'error');
                            }
                        }).fail(function() {
                            Swal.fire('Error', 'Koneksi gagal. Coba lagi.', 'error');
                        });
                    });
                });
            }

        }); // end window.load
    }());
</script>

<?= $this->endSection() ?>