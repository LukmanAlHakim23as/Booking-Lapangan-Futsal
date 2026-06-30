<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Detail Booking</h5>
    <div class="d-flex gap-2">
        <a href="/admin/whatsapp/send/<?= $booking['id'] ?>" target="_blank" class="btn btn-success btn-sm">
            <i class="bi bi-alarm me-1"></i>⏰ Reminder WA
        </a>
        <a href="/admin/bookings/whatsapp/<?= $booking['id'] ?>" target="_blank" class="btn btn-outline-success btn-sm">
            <i class="bi bi-whatsapp me-1"></i>Konfirmasi WA
        </a>
        <a href="/admin/bookings" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row g-3">

    <!-- ===== KIRI: Info Booking ===== -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><?= esc($booking['booking_code']) ?></h6>
                    <span class="badge status-<?= $booking['status'] ?> fs-6">
                        <?= ucfirst($booking['status']) ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Lapangan</small>
                        <div class="fw-semibold">
                            <?= esc($booking['field_name']) ?>
                            <span class="badge bg-secondary"><?= $booking['field_type'] ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Tipe Booking</small>
                        <div class="fw-semibold"><?= ucfirst($booking['booking_type']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Tanggal</small>
                        <div class="fw-semibold">
                            <?= date('l, d F Y', strtotime($booking['booking_date'])) ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Waktu</small>
                        <div class="fw-semibold">
                            <?= date('H:i', strtotime($booking['start_time'])) ?>
                            –
                            <?= date('H:i', strtotime($booking['end_time'])) ?>
                            <span class="text-muted">(<?= $booking['duration'] ?> jam)</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Customer</small>
                        <div class="fw-semibold"><?= esc($booking['customer_name']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">No. HP</small>
                        <div class="fw-semibold"><?= esc($booking['customer_phone']) ?></div>
                    </div>
                    <?php if (!empty($booking['notes'])): ?>
                        <div class="col-12">
                            <small class="text-muted d-block">Catatan</small>
                            <div><?= esc($booking['notes']) ?></div>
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
                        <small class="text-muted">Total</small>
                        <div class="fs-4 fw-bold text-success">
                            Rp <?= number_format($booking['total_price'], 0, ',', '.') ?>
                        </div>
                    </div>
                </div>

                <?php if (!empty($booking['checkin_at'])): ?>
                    <hr>
                    <div class="row g-2">
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Check-In</small>
                            <div><?= date('d/m/Y H:i', strtotime($booking['checkin_at'])) ?></div>
                        </div>
                        <?php if (!empty($booking['checkout_at'])): ?>
                            <div class="col-sm-6">
                                <small class="text-muted d-block">Check-Out</small>
                                <div><?= date('d/m/Y H:i', strtotime($booking['checkout_at'])) ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Tombol Aksi — pakai data-action agar JS bisa handle -->
            <div class="card-footer bg-white">
                <div class="d-flex gap-2 flex-wrap">
                    <?php if ($booking['status'] === 'confirmed'):
                        $bEndTs   = strtotime($booking['booking_date'] . ' ' . $booking['end_time']);
                        $bStartTs = strtotime($booking['booking_date'] . ' ' . $booking['start_time']);
                        $isOver   = time() > $bEndTs;
                        $notYet   = time() < $bStartTs; // belum mencapai jam mulai
                    ?>
                    <?php if ($isOver): ?>
                        <div class="alert alert-warning py-2 small mb-0">
                            <i class="bi bi-clock me-1"></i>
                            Waktu bermain sudah berakhir pukul <strong><?= date('H:i', $bEndTs) ?></strong>.
                            Gunakan <strong>No-Show</strong> jika customer tidak datang.
                        </div>
                    <?php else: ?>
                        <?php if ($notYet): ?>
                        <!-- Belum waktunya: tombol disabled total, tidak bisa diklik -->
                        <button class="btn btn-success btn-sm" disabled
                                title="Check-in baru tersedia mulai pukul <?= date('H:i', $bStartTs) ?>">
                            <i class="bi bi-hourglass-split me-1"></i>Check-In
                            <span class="badge bg-light text-dark ms-1" style="font-size:.7rem">
                                Mulai <?= date('H:i', $bStartTs) ?>
                            </span>
                        </button>
                        <?php else: ?>
                        <!-- Sudah waktunya: tombol aktif -->
                        <button class="btn btn-success btn-sm btn-action"
                            data-action="checkin"
                            data-id="<?= $booking['id'] ?>">
                            <i class="bi bi-door-open me-1"></i>Check-In
                        </button>
                        <?php endif; ?>
                    <?php endif; ?>
                        <button class="btn btn-warning btn-sm btn-action"
                            data-action="noshow"
                            data-id="<?= $booking['id'] ?>">
                            <i class="bi bi-person-x me-1"></i>No-Show
                        </button>
                    <?php endif; ?>

                    <?php if ($booking['status'] === 'checkin'): ?>
                        <button class="btn btn-secondary btn-sm btn-action"
                            data-action="checkout"
                            data-id="<?= $booking['id'] ?>">
                            <i class="bi bi-door-closed me-1"></i>Check-Out
                        </button>
                    <?php endif; ?>

                    <?php if (!in_array($booking['status'], ['checkout', 'cancelled', 'expired', 'noshow'])): ?>
                        <?php if (($booking['payment_status'] ?? '') === 'verified'): ?>
                            <!-- <button class="btn btn-outline-danger btn-sm btn-action"
                                data-action="cancel"
                                data-id="<?= $booking['id'] ?>"
                                data-payment-verified="1"
                                title="⚠️ Pembayaran sudah terverifikasi — batalkan hanya jika ada kesepakatan refund">
                                <i class="bi bi-exclamation-triangle me-1"></i>Batalkan (Sudah Bayar)
                            </button> -->
                        <?php else: ?>
                            <button class="btn btn-danger btn-sm btn-action"
                                data-action="cancel"
                                data-id="<?= $booking['id'] ?>">
                                <i class="bi bi-x-circle me-1"></i>Batalkan
                            </button>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== KANAN: Pembayaran ===== -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-credit-card me-2"></i>Pembayaran
                </h6>
            </div>
            <div class="card-body">
                <?php if (!empty($booking['payment_id'])): ?>

                    <div class="mb-3">
                        <small class="text-muted d-block">Metode</small>
                        <div class="fw-semibold"><?= ucfirst($booking['payment_method']) ?></div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Status</small>
                        <span class="badge fs-6
                            <?= $booking['payment_status'] === 'verified'
                                ? 'bg-success'
                                : ($booking['payment_status'] === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                            <?= ucfirst($booking['payment_status'] ?? '') ?>
                        </span>
                    </div>

                    <?php if (!empty($booking['proof_image'])): ?>
                        <div class="mb-3">
                            <small class="text-muted d-block mb-2">Bukti Pembayaran</small>
                            <a href="/uploads/payment_proofs/<?= esc($booking['proof_image']) ?>"
                                target="_blank">
                                <img src="/uploads/payment_proofs/<?= esc($booking['proof_image']) ?>"
                                    class="img-thumbnail"
                                    style="max-height:200px;width:100%;object-fit:contain"
                                    alt="Bukti Bayar">
                            </a>
                        </div>

                        <?php if ($booking['payment_status'] === 'pending'): ?>
                            <div class="d-flex gap-2 mt-2">
                                <button class="btn btn-success btn-sm flex-fill btn-pay"
                                    data-action="verify"
                                    data-id="<?= $booking['payment_id'] ?>">
                                    <i class="bi bi-check-circle me-1"></i>Verifikasi
                                </button>
                                <button class="btn btn-danger btn-sm flex-fill btn-pay"
                                    data-action="reject"
                                    data-id="<?= $booking['payment_id'] ?>">
                                    <i class="bi bi-x-circle me-1"></i>Tolak
                                </button>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <div class="alert alert-warning small py-2">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Belum ada bukti pembayaran diupload.
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="text-muted text-center py-3">
                        <i class="bi bi-info-circle fs-2 d-block mb-2"></i>
                        Belum ada data pembayaran.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div><!-- /row -->

<!-- ============================================================
     SCRIPT — di dalam section(), SEBELUM endSection()
     Gunakan window.load agar jQuery pasti tersedia
     ============================================================ -->
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Cek dependency
        if (typeof Swal === 'undefined') {
            console.error('SweetAlert2 tidak ditemukan');
            return;
        }

        if (typeof $ === 'undefined') {
            console.error('jQuery tidak ditemukan');
            return;
        }

        /* ==========================================
           AKSI BOOKING
           ========================================== */
        document.querySelectorAll('.btn-action').forEach(function(btn) {

            btn.addEventListener('click', function() {

                let action = this.dataset.action;
                let id = this.dataset.id;

                let config = {
                    checkin: {
                        title: 'Check-In Booking',
                        text: 'Konfirmasi check-in untuk booking ini?',
                        url: '/admin/bookings/checkin/' + id,
                        color: '#198754'
                    },

                    checkout: {
                        title: 'Check-Out Booking',
                        text: 'Konfirmasi check-out untuk booking ini?',
                        url: '/admin/bookings/checkout/' + id,
                        color: '#6c757d'
                    },

                    noshow: {
                        title: 'No Show',
                        text: 'Customer tidak datang dan booking akan ditandai sebagai No-Show.',
                        url: '/admin/bookings/noshow/' + id,
                        color: '#ffc107'
                    },

                    cancel: {
                        title: 'Batalkan Booking',
                        text: 'Booking akan dibatalkan dan tidak dapat dikembalikan.',
                        url: '/admin/bookings/cancel/' + id,
                        color: '#dc3545'
                    }
                };

                if (!config[action]) {
                    console.error('Action tidak ditemukan:', action);
                    return;
                }

                let msg = config[action].text;

                if (
                    action === 'cancel' &&
                    this.dataset.paymentVerified === '1'
                ) {
                    msg = `⚠️ PERHATIAN

Pembayaran booking ini sudah TERVERIFIKASI.

Membatalkan booking berarti customer mungkin memerlukan proses REFUND.

Pastikan sudah ada kesepakatan dengan customer sebelum melanjutkan.`;
                }

                Swal.fire({
                    title: config[action].title,
                    text: msg,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: config[action].color
                }).then((result) => {

                    if (!result.isConfirmed) {
                        return;
                    }

                    let data = {};

                    if (
                        typeof CSRF_NAME !== 'undefined' &&
                        typeof CSRF_TOKEN !== 'undefined'
                    ) {
                        data[CSRF_NAME] = CSRF_TOKEN;
                    }

                    $.ajax({
                        url: config[action].url,
                        type: 'POST',
                        dataType: 'json',
                        data: data,

                        success: function(response) {

                            if (response.success) {

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });

                            } else {

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: response.message || 'Terjadi kesalahan'
                                });

                            }
                        },

                        error: function(xhr) {

                            console.error(xhr.responseText);

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Gagal menghubungi server'
                            });
                        }
                    });

                });

            });

        });

        /* ==========================================
           VERIFIKASI PEMBAYARAN
           ========================================== */
        document.querySelectorAll('.btn-pay').forEach(function(btn) {

            btn.addEventListener('click', function() {

                let action = this.dataset.action;
                let id = this.dataset.id;

                if (action === 'verify') {

                    Swal.fire({
                        title: 'Verifikasi Pembayaran?',
                        text: 'Pembayaran akan ditandai sebagai valid.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Verifikasi',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#198754'
                    }).then((result) => {

                        if (!result.isConfirmed) return;

                        let data = {};

                        if (
                            typeof CSRF_NAME !== 'undefined' &&
                            typeof CSRF_TOKEN !== 'undefined'
                        ) {
                            data[CSRF_NAME] = CSRF_TOKEN;
                        }

                        $.ajax({
                            url: '/admin/payments/verify/' + id,
                            type: 'POST',
                            dataType: 'json',
                            data: data,

                            success: function(response) {

                                if (response.success) {

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil',
                                        text: response.message,
                                        timer: 1500,
                                        showConfirmButton: false
                                    }).then(() => {
                                        location.reload();
                                    });

                                } else {

                                    Swal.fire(
                                        'Gagal',
                                        response.message,
                                        'error'
                                    );
                                }
                            }
                        });

                    });

                }

                if (action === 'reject') {

                    Swal.fire({
                        title: 'Tolak Pembayaran',
                        input: 'text',
                        inputPlaceholder: 'Masukkan alasan penolakan',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Tolak',
                        cancelButtonText: 'Batal',

                        preConfirm: (value) => {

                            if (!value) {
                                Swal.showValidationMessage(
                                    'Alasan wajib diisi'
                                );
                            }

                            return value;
                        }

                    }).then((result) => {

                        if (!result.isConfirmed) return;

                        let data = {
                            notes: result.value
                        };

                        if (
                            typeof CSRF_NAME !== 'undefined' &&
                            typeof CSRF_TOKEN !== 'undefined'
                        ) {
                            data[CSRF_NAME] = CSRF_TOKEN;
                        }

                        $.ajax({
                            url: '/admin/payments/reject/' + id,
                            type: 'POST',
                            dataType: 'json',
                            data: data,

                            success: function(response) {

                                if (response.success) {

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Ditolak',
                                        text: response.message,
                                        timer: 1500,
                                        showConfirmButton: false
                                    }).then(() => {
                                        location.reload();
                                    });

                                } else {

                                    Swal.fire(
                                        'Gagal',
                                        response.message,
                                        'error'
                                    );
                                }
                            }
                        });

                    });

                }

            });

        });

    });
</script>

<?= $this->endSection() ?>