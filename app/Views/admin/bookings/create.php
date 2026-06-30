<?php date_default_timezone_set('Asia/Jakarta'); ?>
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">
        <i class="bi bi-plus-circle me-2 text-primary"></i>Booking Walk-In
    </h5>
    <a href="/admin/bookings" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="/admin/bookings/store" id="formWalkin">
                    <?= csrf_field() ?>
                    <div class="row g-3">

                        <!-- LAPANGAN -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">
                                Lapangan <span class="text-danger">*</span>
                            </label>
                            <select name="field_id" id="fieldSelect" class="form-select" required>
                                <option value="">-- Pilih Lapangan --</option>
                                <?php foreach ($fields as $f): ?>
                                <option value="<?= (int)$f['id'] ?>"
                                        data-price="<?= (int)$f['price_per_hour'] ?>"
                                        data-open="<?= (int)date('G', strtotime($f['open_time'])) ?>"
                                        data-close="<?= (int)date('G', strtotime($f['close_time'])) ?>">
                                    <?= esc($f['name']) ?> (<?= ucfirst($f['type']) ?>)
                                    – Rp <?= number_format($f['price_per_hour'], 0, ',', '.') ?>/jam
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- TANGGAL -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">
                                Tanggal Booking <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="booking_date" id="bookingDate"
                                   class="form-control"
                                   min="<?= date('Y-m-d') ?>"
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <!-- JAM MULAI -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">
                                Jam Mulai <span class="text-danger">*</span>
                            </label>
                            <select name="start_time" id="startTime" class="form-select" required>
                                <option value="">-- Pilih Lapangan dulu --</option>
                            </select>
                            <div class="form-text text-warning" id="hintField" style="display:none">
                                ⬆ Pilih lapangan terlebih dahulu
                            </div>
                        </div>

                        <!-- DURASI -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">
                                Durasi (Jam) <span class="text-danger">*</span>
                            </label>
                            <select name="duration" id="duration" class="form-select" required>
                                <?php for ($i=1; $i<=6; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> Jam</option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <!-- JAM SELESAI -->
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Jam Selesai</label>
                            <input type="text" id="endTimeDisplay"
                                   class="form-control bg-light" readonly placeholder="--:--">
                        </div>

                        <!-- ALERT -->
                        <div class="col-12">
                            <div id="availabilityAlert" style="display:none"></div>
                        </div>

                        <!-- NAMA CUSTOMER -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">
                                Nama Customer <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="customer_name" class="form-control"
                                   placeholder="Nama lengkap"
                                   value="<?= old('customer_name') ?>" required>
                        </div>

                        <!-- NO HP -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">
                                No. HP / WA <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="customer_phone" class="form-control"
                                   placeholder="08xxxxxxxxxx"
                                   value="<?= old('customer_phone') ?>" required>
                        </div>

                        <!-- METODE BAYAR -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">
                                Metode Pembayaran <span class="text-danger">*</span>
                            </label>
                            <select name="payment_method" class="form-select" required>
                                <option value="cash">Tunai (Cash)</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>

                        <!-- CATATAN -->
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Catatan</label>
                            <textarea name="notes" class="form-control" rows="2"
                                      placeholder="Catatan tambahan..."><?= old('notes') ?></textarea>
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block">Total Pembayaran</small>
                            <div class="fs-3 fw-bold text-success" id="totalDisplay">Rp 0</div>
                        </div>
                        <button type="submit" id="btnSubmit"
                                class="btn btn-primary px-4" disabled>
                            <i class="bi bi-check-circle me-2"></i>Simpan Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- PANEL SLOT TERPESAN -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-clock me-2 text-warning"></i>Slot Terpesan Hari Ini
                </h6>
            </div>
            <div class="card-body" id="slotsPanel">
                <div class="text-muted small text-center py-3">
                    Pilih lapangan &amp; tanggal
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    /* ============================================================
       Jam server PHP (WIB) — untuk validasi realtime
       Format: "HH:MM" misal "14:35"
       ============================================================ */
    var SERVER_TIME_STR = '<?= date('H:i') ?>';
    var SERVER_DATE_STR = '<?= date('Y-m-d') ?>';

    /* Parse jam server → jam dan menit */
    var _serverParts  = SERVER_TIME_STR.split(':');
    var _serverH      = parseInt(_serverParts[0], 10);
    var _serverM      = parseInt(_serverParts[1], 10);
    /* Offset: selisih waktu client vs server saat halaman dimuat */
    var _loadedAt     = Date.now();

    /* Jam server "sekarang" yang terus bergerak */
    function currentServerHour() {
        var elapsed = (Date.now() - _loadedAt) / 1000; // detik sejak load
        var totalMin = _serverH * 60 + _serverM + Math.floor(elapsed / 60);
        return Math.floor(totalMin / 60); // jam utuh
    }

    var pricePerHour = 0;
    var bookedSlots  = [];
    var openH = 8, closeH = 22;

    /* ---- Bangun <option> jam yang BELUM lewat ---- */
    function buildTimeSlots(oh, ch, forDate) {
        var sel    = document.getElementById('startTime');
        sel.innerHTML = '';

        var ph = document.createElement('option');
        ph.value = '';
        ph.textContent = '-- Pilih Jam --';
        sel.appendChild(ph);

        /* Jika booking hari ini → mulai dari jam sekarang+1, else mulai dari open */
        var startFrom = oh;
        if (forDate === SERVER_DATE_STR) {
            startFrom = Math.max(oh, currentServerHour() + 1);
        }

        /* Jam mulai maksimal = closeH - 1 (harus ada minimal 1 jam sisa) */
        var maxStart = ch - 1;
        var added = 0;
        for (var h = startFrom; h <= maxStart; h++) {
            var pad = h < 10 ? '0' + h : '' + h;
            var opt = document.createElement('option');
            opt.value       = pad + ':00:00';
            opt.textContent = pad + ':00';
            sel.appendChild(opt);
            added++;
        }

        /* Tidak ada slot tersedia hari ini? */
        if (added === 0) {
            var noSlot = document.createElement('option');
            noSlot.value    = '';
            noSlot.disabled = true;
            noSlot.textContent = '-- Tidak ada slot tersedia hari ini --';
            sel.appendChild(noSlot);
        }

        document.getElementById('endTimeDisplay').value = '';
        document.getElementById('availabilityAlert').style.display = 'none';
        document.getElementById('btnSubmit').disabled = true;
    }

    function updateDurationOptions(startH, ch) {
        var sel = document.getElementById('duration');
        var cur = parseInt(sel.value, 10) || 1;
        var maxDur = 6;
        if (startH !== null && ch !== null) {
            maxDur = Math.min(6, ch - startH);
        }
        if (maxDur < 1) maxDur = 1;
        sel.innerHTML = '';
        for (var i = 1; i <= maxDur; i++) {
            var opt = document.createElement('option');
            opt.value = i;
            opt.textContent = i + ' Jam';
            sel.appendChild(opt);
        }
        sel.value = Math.min(cur, maxDur);
    }

    function recalc() {
        var start = document.getElementById('startTime').value;
        var dur   = parseInt(document.getElementById('duration').value, 10) || 1;

        if (start) {
            var sh  = parseInt(start.split(':')[0], 10);
            /* Batasi durasi agar end tidak melebihi close_time */
            var maxDur = closeH - sh;
            if (maxDur < 1) maxDur = 1;
            if (dur > maxDur) {
                dur = maxDur;
                document.getElementById('duration').value = dur;
            }
            updateDurationOptions(sh, closeH);

            var eh  = sh + dur;
            var pad = eh < 10 ? '0' + eh : '' + eh;
            document.getElementById('endTimeDisplay').value = pad + ':00';
        } else {
            document.getElementById('endTimeDisplay').value = '';
            updateDurationOptions(null, null);
        }
        document.getElementById('totalDisplay').textContent =
            'Rp ' + (pricePerHour * dur).toLocaleString('id-ID');
        checkConflict();
    }

    function checkConflict() {
        var start   = document.getElementById('startTime').value;
        var dur     = parseInt(document.getElementById('duration').value, 10) || 1;
        var fieldId = document.getElementById('fieldSelect').value;
        var box     = document.getElementById('availabilityAlert');
        var btn     = document.getElementById('btnSubmit');

        if (!fieldId || !start) {
            box.style.display = 'none';
            btn.disabled = true;
            return;
        }

        /* Cek jam sudah lewat (walk-in admin boleh booking jam lampau jika bukan hari ini) */
        var forDate = document.getElementById('bookingDate').value;
        if (forDate === SERVER_DATE_STR) {
            var sh = parseInt(start.split(':')[0], 10);
            if (sh <= currentServerHour()) {
                box.style.display = '';
                box.className = 'alert alert-danger';
                box.innerHTML = '<i class="bi bi-clock me-1"></i>Jam sudah lewat! Pilih jam yang akan datang.';
                btn.disabled = true;
                return;
            }
        }

        /* Cek end time tidak melebihi close time */
        var dur  = parseInt(document.getElementById('duration').value, 10) || 1;
        var endH = parseInt(start.split(':')[0], 10) + dur;
        if (endH > closeH) {
            box.style.display = '';
            box.className = 'alert alert-danger';
            box.innerHTML = '<i class="bi bi-clock me-1"></i>Jam selesai (' + (endH < 10 ? '0' + endH : endH) + ':00) melebihi jam tutup lapangan (' + (closeH < 10 ? '0' + closeH : closeH) + ':00). Kurangi durasi.';
            btn.disabled = true;
            return;
        }

        /* Cek conflict dengan slot terpesan */
        var endStr = (endH < 10 ? '0' + endH : '' + endH) + ':00:00';
        var conflict = false;
        for (var i = 0; i < bookedSlots.length; i++) {
            var s = bookedSlots[i];
            if (start < s.end && endStr > s.start) { conflict = true; break; }
        }

        box.style.display = '';
        if (conflict) {
            box.className = 'alert alert-danger';
            box.innerHTML = '<i class="bi bi-x-circle me-1"></i>Lapangan sudah dipesan pada jam ini!';
            btn.disabled  = true;
        } else {
            box.className = 'alert alert-success';
            box.innerHTML = '<i class="bi bi-check-circle me-1"></i>Lapangan tersedia!';
            btn.disabled  = false;
        }
    }

    function loadSlots() {
        var fieldId = document.getElementById('fieldSelect').value;
        var date    = document.getElementById('bookingDate').value;
        if (!fieldId || !date) return;

        fetch('/admin/bookings/check-availability?field_id=' + fieldId + '&date=' + date)
            .then(function (r) { return r.json(); })
            .then(function (res) {
                bookedSlots = res.booked_slots || [];
                var panel   = document.getElementById('slotsPanel');

                if (!bookedSlots.length) {
                    panel.innerHTML = '<div class="text-success small text-center py-2">'
                        + '<i class="bi bi-check-circle me-1"></i>Semua slot tersedia</div>';
                } else {
                    var h = '<div class="list-group list-group-flush">';
                    bookedSlots.forEach(function (s) {
                        h += '<div class="list-group-item px-2 py-1 small">'
                           + '<i class="bi bi-clock-fill text-danger me-2"></i>'
                           + s.start.slice(0,5) + ' – ' + s.end.slice(0,5)
                           + ' <span class="badge bg-danger ms-1">Terpesan</span></div>';
                    });
                    panel.innerHTML = h + '</div>';
                }
                checkConflict();
            })
            .catch(function () { /* silent */ });
    }

    function onFieldChange() {
        var sel = document.getElementById('fieldSelect');
        var opt = sel.options[sel.selectedIndex];

        if (!opt || !opt.value) { pricePerHour = 0; return; }

        pricePerHour = parseInt(opt.getAttribute('data-price'), 10) || 0;
        openH        = parseInt(opt.getAttribute('data-open'),  10) || 8;
        closeH       = parseInt(opt.getAttribute('data-close'), 10) || 22;

        var forDate = document.getElementById('bookingDate').value;
        buildTimeSlots(openH, closeH, forDate);
        loadSlots();
        recalc();
    }

    window.addEventListener('load', function () {

        document.getElementById('fieldSelect')
            .addEventListener('change', onFieldChange);

        document.getElementById('bookingDate')
            .addEventListener('change', function () {
                /* Rebuild slots sesuai tanggal baru */
                if (document.getElementById('fieldSelect').value) {
                    buildTimeSlots(openH, closeH, this.value);
                    loadSlots();
                }
            });

        document.getElementById('startTime')
            .addEventListener('change', recalc);

        document.getElementById('duration')
            .addEventListener('change', recalc);

        /* Restore old input jika ada */
        if (document.getElementById('fieldSelect').value) {
            onFieldChange();
        }

        /* Update slot list tiap menit agar ikut realtime */
        setInterval(function () {
            if (document.getElementById('fieldSelect').value) {
                var forDate = document.getElementById('bookingDate').value;
                buildTimeSlots(openH, closeH, forDate);
                checkConflict();
            }
        }, 60000);
    });

}());
</script>

<?= $this->endSection() ?>
