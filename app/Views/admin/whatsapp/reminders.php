<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">
            <i class="bi bi-whatsapp me-2 text-success"></i>WhatsApp Reminder
        </h5>
        <small class="text-muted">Semua booking hari ini — kirim reminder ke customer</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <div class="form-check form-switch mb-0 me-2" title="Auto-kirim WA 30 menit sebelum main">
            <input class="form-check-input" type="checkbox" id="autoSendToggle" checked>
            <label class="form-check-label small fw-semibold" for="autoSendToggle">
                Auto-Kirim 30 Menit
            </label>
        </div>
        <button class="btn btn-outline-success btn-sm" id="btnRefresh">
            <i class="bi bi-arrow-clockwise me-1"></i>Refresh
        </button>
    </div>
</div>

<!-- INFO: Syarat tampil reminder -->
<div class="alert alert-info py-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-8">
            <strong><i class="bi bi-info-circle me-1"></i>Syarat booking muncul di sini:</strong>
            <div class="mt-1 small">
                <span class="badge bg-primary me-1">1</span> Status booking = <strong>Confirmed</strong> atau <strong>Check-In</strong>
                &nbsp;|&nbsp;
                <span class="badge bg-primary me-1">2</span> Tanggal = <strong>Hari ini</strong>
                &nbsp;|&nbsp;
                <span class="badge bg-primary me-1">3</span> Pembayaran sudah <strong>Verified</strong>
            </div>
            <div class="small mt-1 text-muted">
                Auto-kirim WA akan otomatis buka WhatsApp <strong>30 menit sebelum</strong> booking dimulai.
            </div>
        </div>
        <div class="col-md-4 text-end">
            <div class="text-muted small">
                <i class="bi bi-clock me-1"></i>Waktu server: <strong id="serverClock"><?= date('H:i:s') ?></strong>
                <br>Auto-refresh: <span id="countNum">60</span>s
            </div>
        </div>
    </div>
</div>

<!-- Status auto-reminder notifikasi -->
<div id="autoReminderStatus" class="alert alert-success small py-2 mb-3" style="display:none">
    <i class="bi bi-check-circle me-1"></i>
    <span id="autoReminderMsg"></span>
</div>

<?php if (empty($all_today)): ?>
<!-- Tidak ada booking hari ini -->
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-calendar-x text-muted" style="font-size:3rem"></i>
        <h5 class="mt-3 text-muted">Tidak Ada Booking Hari Ini</h5>
        <p class="text-muted small mb-3">
            Belum ada booking berstatus <strong>Confirmed</strong> untuk hari ini.<br>
            Pastikan pembayaran sudah diverifikasi agar status menjadi Confirmed.
        </p>
        <a href="/admin/bookings" class="btn btn-primary btn-sm">
            <i class="bi bi-journal-text me-1"></i>Lihat Semua Booking
        </a>
    </div>
</div>

<?php else: ?>

<!-- Tabel semua booking hari ini -->
<div class="card mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-list-ul me-2 text-primary"></i>
            Semua Booking Hari Ini (<?= count($all_today) ?> booking)
        </h6>
        <small class="text-muted">Kirim reminder ke customer sebelum bermain</small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:.875rem">
                <thead class="table-light">
                    <tr>
                        <th>Booking</th>
                        <th>Customer</th>
                        <th>Lapangan</th>
                        <th>Jam Main</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Aksi WA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_today as $b): ?>
                    <tr id="row-<?= $b['id'] ?>">
                        <td class="fw-semibold">
                            <a href="/admin/bookings/detail/<?= $b['id'] ?>"
                               class="text-decoration-none">
                                <?= esc($b['booking_code']) ?>
                            </a>
                        </td>
                        <td>
                            <div><?= esc($b['customer_name']) ?></div>
                            <small class="text-muted"><?= esc($b['customer_phone']) ?></small>
                        </td>
                        <td><?= esc($b['field_name']) ?></td>
                        <td class="fw-semibold">
                            <?= date('H:i', strtotime($b['start_time'])) ?>
                            –
                            <?= date('H:i', strtotime($b['end_time'])) ?>
                        </td>
                        <td>
                            <span class="badge bg-<?= $b['time_color'] ?>">
                                <?= esc($b['time_label']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge status-<?= $b['status'] ?>">
                                <?= ucfirst($b['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?= esc($b['wa_url_reminder']) ?>"
                                   target="_blank"
                                   class="btn btn-success btn-sm btn-wa-send"
                                   data-id="<?= $b['id'] ?>"
                                   data-name="<?= esc($b['customer_name']) ?>"
                                   title="Kirim Reminder">
                                    <i class="bi bi-whatsapp me-1"></i>Reminder
                                </a>
                                <a href="<?= esc($b['wa_url_confirm']) ?>"
                                   target="_blank"
                                   class="btn btn-outline-success btn-sm"
                                   title="Kirim Konfirmasi">
                                    <i class="bi bi-whatsapp me-1"></i>Konfirmasi
                                </a>
                            </div>
                            <!-- Status apakah sudah dikirim -->
                            <div class="sent-status-<?= $b['id'] ?> mt-1" style="font-size:.75rem"></div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Kartu yang < 60 menit (highlight) -->
<?php if (!empty($upcoming)): ?>
<div class="mb-3">
    <h6 class="fw-bold text-danger">
        <i class="bi bi-alarm me-2"></i>Segera Dimulai (dalam 60 menit)
    </h6>
</div>
<div class="row g-3 mb-4">
    <?php foreach ($upcoming as $b):
        $min = (int)$b['minutes_left'];
        $urg = $b['time_color'];
        $urgLabel = $b['time_label'];
    ?>
    <div class="col-md-6">
        <div class="card border-<?= $urg ?> border-2" id="card-<?= $b['id'] ?>">
            <div class="card-header bg-<?= $urg ?> bg-opacity-10 py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><?= esc($b['booking_code']) ?></span>
                    <span class="badge bg-<?= $urg ?>">
                        <i class="bi bi-alarm me-1"></i><?= $urgLabel ?>
                    </span>
                </div>
            </div>
            <div class="card-body py-2">
                <div class="row g-1 mb-2 small">
                    <div class="col-6">
                        <span class="text-muted">Customer:</span>
                        <strong><?= esc($b['customer_name']) ?></strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted">No. HP:</span>
                        <span><?= esc($b['customer_phone']) ?></span>
                    </div>
                    <div class="col-6">
                        <span class="text-muted">Lapangan:</span>
                        <strong><?= esc($b['field_name']) ?></strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted">Jam:</span>
                        <strong class="text-<?= $urg ?>">
                            <?= date('H:i', strtotime($b['start_time'])) ?>–<?= date('H:i', strtotime($b['end_time'])) ?>
                        </strong>
                    </div>
                </div>
                <div class="sent-status-<?= $b['id'] ?> small mb-2"></div>
                <div class="d-flex gap-2">
                    <a href="<?= esc($b['wa_url_reminder']) ?>"
                       target="_blank"
                       class="btn btn-success btn-sm flex-fill btn-wa-send"
                       data-id="<?= $b['id'] ?>"
                       data-name="<?= esc($b['customer_name']) ?>">
                        <i class="bi bi-whatsapp me-1"></i>⏰ Kirim Reminder
                    </a>
                    <a href="/admin/bookings/detail/<?= $b['id'] ?>"
                       class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php endif; ?>

<script>
(function () {
    'use strict';

    var AUTO_SEND_KEY = 'futsalgo_autosend';
    var SENT_KEY      = 'futsalgo_wa_sent';

    function getSentSet() {
        try { return new Set(JSON.parse(localStorage.getItem(SENT_KEY) || '[]')); }
        catch(e) { return new Set(); }
    }
    function markSent(id) {
        var s = getSentSet(); s.add(String(id));
        var a = Array.from(s); if (a.length > 200) a = a.slice(-200);
        localStorage.setItem(SENT_KEY, JSON.stringify(a));
    }
    function alreadySent(id) { return getSentSet().has(String(id)); }
    function isAutoOn()      { return localStorage.getItem(AUTO_SEND_KEY) !== 'off'; }
    function setAuto(on)     {
        localStorage.setItem(AUTO_SEND_KEY, on ? 'on' : 'off');
        updateAutoUI(on);
    }
    function updateAutoUI(on) {
        var lbl = document.getElementById('autoSendStatus');
        var tog = document.getElementById('autoSendToggle');
        if (tog) tog.checked = on;
    }

    function showSentStatus(id, msg) {
        document.querySelectorAll('.sent-status-' + id).forEach(function (el) {
            el.innerHTML = '<span class="text-success"><i class="bi bi-check-circle me-1"></i>' + msg + '</span>';
        });
    }

    function showNotif(msg) {
        var el  = document.getElementById('autoReminderStatus');
        var txt = document.getElementById('autoReminderMsg');
        if (!el || !txt) return;
        txt.textContent  = msg;
        el.style.display = '';
        setTimeout(function () { el.style.display = 'none'; }, 8000);
    }

    function tryAutoSend(bookings) {
        if (!isAutoOn()) return;
        bookings.forEach(function (b) {
            var min = parseInt(b.minutes_left, 10);
            // Auto kirim di window 25-35 menit sebelum main
            if (min >= 25 && min <= 35 && !alreadySent(b.id)) {
                markSent(b.id);
                setTimeout(function () { window.open(b.wa_url, '_blank'); }, 1200);
                showNotif('✅ Auto-reminder dikirim ke ' + b.customer_name
                    + ' (' + b.field_name + ' — ' + min + ' menit lagi)');
                showSentStatus(b.id, 'Auto-reminder terkirim ' + new Date().toLocaleTimeString('id-ID'));
            }
        });
    }

    function pollReminders() {
        fetch('/admin/whatsapp/check-reminders')
            .then(function (r) { return r.json(); })
            .then(function (res) {
                var badge = document.getElementById('waBadge');
                if (badge) {
                    badge.textContent   = res.count;
                    badge.style.display = res.count > 0 ? 'inline-block' : 'none';
                }
                if (res.bookings) tryAutoSend(res.bookings);
            })
            .catch(function () {});
    }

    // Clock
    function startClock() {
        var el = document.getElementById('serverClock');
        if (!el) return;
        // Ambil jam server saat load, lalu update tiap detik
        var parts = el.textContent.split(':');
        var h = parseInt(parts[0], 10);
        var m = parseInt(parts[1], 10);
        var s = parseInt(parts[2], 10);
        setInterval(function () {
            s++;
            if (s >= 60) { s = 0; m++; }
            if (m >= 60) { m = 0; h++; }
            if (h >= 24) h = 0;
            el.textContent = (h<10?'0'+h:h)+':'+(m<10?'0'+m:m)+':'+(s<10?'0'+s:s);
        }, 1000);
    }

    // Countdown refresh
    function startCountdown() {
        var cnt = 60;
        var el  = document.getElementById('countNum');
        setInterval(function () {
            cnt--;
            if (el) el.textContent = cnt;
            if (cnt <= 0) location.reload();
        }, 1000);
    }

    window.addEventListener('load', function () {

        // Init toggle state
        updateAutoUI(isAutoOn());

        var tog = document.getElementById('autoSendToggle');
        if (tog) {
            tog.addEventListener('change', function () {
                setAuto(this.checked);
                Swal.fire({
                    icon : this.checked ? 'success' : 'info',
                    title: this.checked ? 'Auto-Kirim ON' : 'Auto-Kirim OFF',
                    text : this.checked
                        ? 'WA reminder otomatis dikirim 30 menit sebelum main.'
                        : 'Kirim WA secara manual dengan tombol di tabel.',
                    timer: 2000, showConfirmButton: false,
                });
            });
        }

        document.getElementById('btnRefresh').addEventListener('click', function () {
            location.reload();
        });

        // Catat tombol WA yang diklik manual
        document.querySelectorAll('.btn-wa-send').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id   = this.getAttribute('data-id');
                var name = this.getAttribute('data-name');
                markSent(id);
                showSentStatus(id, 'Reminder dikirim manual ' + new Date().toLocaleTimeString('id-ID'));
            });
        });

        // Tandai yang sudah dikirim
        getSentSet().forEach(function (id) {
            showSentStatus(id, 'Sudah dikirim sebelumnya');
        });

        startClock();
        startCountdown();
        pollReminders();
        setInterval(pollReminders, 60000);
    });
}());
</script>

<?= $this->endSection() ?>
