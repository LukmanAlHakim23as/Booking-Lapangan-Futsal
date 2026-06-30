<?php date_default_timezone_set('Asia/Jakarta'); ?>
<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">
        <i class="bi bi-pencil-square me-2 text-primary"></i>Ubah Booking
    </h5>
    <a href="/customer/booking/detail/<?= $booking['id'] ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<!-- Info Booking -->
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="fw-bold"><?= esc($booking['booking_code']) ?></span>
            <span class="badge bg-warning text-dark">Pending</span>
        </div>
        <div class="alert alert-info small py-2 mb-0">
            <i class="bi bi-info-circle me-1"></i>
            Kamu dapat mengubah <strong>lapangan, tanggal, jam, durasi</strong>, dan <strong>metode pembayaran</strong>.
            Perubahan hanya bisa dilakukan <strong>min. 30 menit sebelum bermain</strong>.
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="/customer/booking/editstore/<?= $booking['id'] ?>">
            <?= csrf_field() ?>

            <!-- Jadwal Bermain -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Jadwal Bermain</label>
                <div class="row g-2">
                    <div class="col-12 col-md-4">
                        <label class="form-label small text-muted mb-1">Tanggal</label>
                        <input type="date" name="booking_date" id="booking_date"
                               class="form-control"
                               value="<?= esc($booking['booking_date']) ?>"
                               min="<?= date('Y-m-d') ?>"
                               required>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label small text-muted mb-1">Jam Mulai</label>
                        <select name="start_time" id="start_time" class="form-select" required>
                            <option value="">-- Pilih lapangan dulu --</option>
                        </select>
                        <div class="form-text text-muted" id="realtimeNote" style="display:none">
                            <i class="bi bi-clock me-1"></i>Menampilkan jam yang tersedia hari ini
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label small text-muted mb-1">Durasi</label>
                        <select name="duration" id="duration" class="form-select" required>
                            <?php for ($h = 1; $h <= 6; $h++): ?>
                            <option value="<?= $h ?>" <?= $h == $booking['duration'] ? 'selected' : '' ?>>
                                <?= $h ?> Jam
                            </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <div id="schedulePreview" class="small text-muted mt-1" style="display:none">
                            <i class="bi bi-clock me-1"></i><span id="previewText"></span>
                        </div>
                        <div id="availMsg" class="mt-1 small" style="display:none"></div>
                    </div>
                </div>
            </div>

            <!-- Pilih Lapangan -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Pilih Lapangan</label>
                <div class="row g-2">
                    <?php foreach ($fields as $field): ?>
                    <div class="col-12">
                        <label class="d-block border rounded p-3
                                      <?= $field['id'] == $booking['field_id'] ? 'border-primary bg-primary bg-opacity-5' : '' ?>"
                               style="cursor:pointer" id="label-field-<?= $field['id'] ?>">
                            <input type="radio" name="field_id" value="<?= $field['id'] ?>"
                                   class="d-none field-radio"
                                   data-price="<?= (int)$field['price_per_hour'] ?>"
                                   data-open="<?= (int)date('G', strtotime($field['open_time'])) ?>"
                                   data-close="<?= (int)date('G', strtotime($field['close_time'])) ?>"
                                   data-open-label="<?= date('H:i', strtotime($field['open_time'])) ?>"
                                   data-close-label="<?= date('H:i', strtotime($field['close_time'])) ?>"
                                   <?= $field['id'] == $booking['field_id'] ? 'checked' : '' ?>>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-semibold"><?= esc($field['name']) ?></span>
                                    <span class="badge ms-1 <?= $field['type'] === 'indoor' ? 'bg-primary' : 'bg-success' ?>">
                                        <?= ucfirst($field['type']) ?>
                                    </span>
                                    <?php if ($field['id'] == $booking['field_id']): ?>
                                    <span class="badge bg-warning text-dark ms-1">Saat ini</span>
                                    <?php endif; ?>
                                </div>
                                <span class="fw-bold text-success">
                                    Rp <?= number_format($field['price_per_hour'], 0, ',', '.') ?>/jam
                                </span>
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                <?= date('H:i', strtotime($field['open_time'])) ?>–<?= date('H:i', strtotime($field['close_time'])) ?>
                            </small>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Metode Pembayaran -->
            <div class="mb-4">
                <label class="form-label fw-semibold">Metode Pembayaran</label>
                <?php
                $currentMethod = $booking['payment_method'] ?? 'transfer';
                $methods = [
                    'transfer' => ['icon' => 'bi-bank',       'label' => 'Transfer Bank', 'desc' => 'BCA · 1234567890'],
                    'qris'     => ['icon' => 'bi-qr-code',    'label' => 'QRIS',          'desc' => 'Scan QR untuk bayar'],
                    
                ];
                ?>
                <div class="row g-2">
                    <?php foreach ($methods as $val => $m): ?>
                    <div class="col-md-4">
                        <label class="d-block border rounded p-3 text-center
                                      <?= $val === $currentMethod ? 'border-primary bg-primary bg-opacity-5' : '' ?>"
                               style="cursor:pointer" id="label-pay-<?= $val ?>">
                            <input type="radio" name="payment_method" value="<?= $val ?>"
                                   class="d-none pay-radio"
                                   <?= $val === $currentMethod ? 'checked' : '' ?>>
                            <i class="bi <?= $m['icon'] ?> fs-3 d-block mb-1 text-primary"></i>
                            <div class="fw-semibold small"><?= $m['label'] ?></div>
                            <div class="text-muted" style="font-size:.75rem"><?= $m['desc'] ?></div>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Total -->
            <div class="border rounded p-3 mb-4 bg-light">
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span>Durasi</span>
                    <span id="totalDurasiLabel"><?= $booking['duration'] ?> jam</span>
                </div>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total Bayar</span>
                    <span class="text-success fs-5" id="totalDisplay">
                        Rp <?= number_format($booking['total_price'], 0, ',', '.') ?>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100" id="submitBtn" disabled>
                <i class="bi bi-save me-2"></i>Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<script>
(function () {
    'use strict';

    /* Jam server PHP untuk filter jam lewat */
    var SERVER_TIME_STR = '<?= date('H:i') ?>';
    var SERVER_DATE_STR = '<?= date('Y-m-d') ?>';
    var _parts   = SERVER_TIME_STR.split(':');
    var _srvH    = parseInt(_parts[0], 10);
    var _srvM    = parseInt(_parts[1], 10);
    var _loadedAt = Date.now();

    function currentServerHour() {
        var elapsed  = (Date.now() - _loadedAt) / 1000;
        var totalMin = _srvH * 60 + _srvM + Math.floor(elapsed / 60);
        return Math.floor(totalMin / 60);
    }

    /* Data booking saat ini — untuk pre-fill jam */
    var CURRENT_FIELD_ID  = <?= (int)$booking['field_id'] ?>;
    var CURRENT_START     = '<?= date('H:i:s', strtotime($booking['start_time'])) ?>';
    var CURRENT_DURATION  = <?= (int)$booking['duration'] ?>;
    var BOOKING_ID        = <?= (int)$booking['id'] ?>;

    var selectedPrice = 0;
    var selectedOpen  = 0;
    var selectedClose = 24;
    var bookedSlots   = [];

    /* ---- Build <option> jam ---- */
    function buildTimeSlots(openH, closeH, forDate, preselectVal) {
        var sel = document.getElementById('start_time');
        sel.innerHTML = '';

        var ph = document.createElement('option');
        ph.value = '';
        ph.textContent = '-- Pilih Jam --';
        sel.appendChild(ph);

        var startFrom = openH;
        var isToday   = (forDate === SERVER_DATE_STR);
        if (isToday) {
            startFrom = Math.max(openH, currentServerHour() + 1);
        }

        var note = document.getElementById('realtimeNote');
        if (note) note.style.display = isToday ? '' : 'none';

        var maxStart = closeH - 1;
        var added = 0;
        for (var h = startFrom; h <= maxStart; h++) {
            var pad = h < 10 ? '0' + h : '' + h;
            var opt = document.createElement('option');
            opt.value       = pad + ':00:00';
            opt.textContent = pad + ':00';
            if (preselectVal && pad + ':00:00' === preselectVal) opt.selected = true;
            sel.appendChild(opt);
            added++;
        }

        if (added === 0) {
            var no = document.createElement('option');
            no.value = ''; no.disabled = true;
            no.textContent = '-- Tidak ada slot tersedia --';
            sel.appendChild(no);
        }
    }

    /* ---- Update durasi options ---- */
    function updateDurationOptions(startH, closeH) {
        var sel    = document.getElementById('duration');
        var cur    = parseInt(sel.value, 10) || 1;
        var maxDur = 6;
        if (startH !== null && closeH !== null) {
            maxDur = Math.min(6, closeH - startH);
        }
        if (maxDur < 1) maxDur = 1;
        sel.innerHTML = '';
        for (var i = 1; i <= maxDur; i++) {
            var opt = document.createElement('option');
            opt.value = i;
            opt.textContent = i + ' Jam';
            if (i === Math.min(cur, maxDur)) opt.selected = true;
            sel.appendChild(opt);
        }
    }

    /* ---- Update preview & total ---- */
    function recalc() {
        var start = document.getElementById('start_time').value;
        var dur   = parseInt(document.getElementById('duration').value, 10) || 1;
        var date  = document.getElementById('booking_date').value;

        document.getElementById('totalDurasiLabel').textContent = dur + ' jam';
        document.getElementById('totalDisplay').textContent =
            'Rp ' + (selectedPrice * dur).toLocaleString('id-ID');

        var preview = document.getElementById('schedulePreview');
        if (start && date) {
            var sh  = parseInt(start.split(':')[0], 10);
            updateDurationOptions(sh, selectedClose);
            dur = parseInt(document.getElementById('duration').value, 10) || 1;
            var eh  = sh + dur;
            var pad = eh < 10 ? '0' + eh : '' + eh;
            var days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            var months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            var d = new Date(date + 'T00:00:00');
            document.getElementById('previewText').textContent =
                days[d.getDay()] + ', ' + d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear() +
                ' · ' + start.slice(0,5) + ' – ' + pad + ':00 (' + dur + ' jam)';
            preview.style.display = '';
        } else {
            preview.style.display = 'none';
        }

        checkConflict();
    }

    /* ---- Cek konflik ---- */
    function checkConflict() {
        var start   = document.getElementById('start_time').value;
        var dur     = parseInt(document.getElementById('duration').value, 10) || 1;
        var forDate = document.getElementById('booking_date').value;
        var msgEl   = document.getElementById('availMsg');
        var btn     = document.getElementById('submitBtn');

        if (!start) {
            msgEl.style.display = 'none';
            btn.disabled = true;
            return;
        }

        var sh   = parseInt(start.split(':')[0], 10);
        var endH = sh + dur;

        /* Jam lampau */
        if (forDate === SERVER_DATE_STR && sh <= currentServerHour()) {
            msgEl.style.display = '';
            msgEl.className = 'mt-1 small text-danger';
            msgEl.innerHTML = '<i class="bi bi-x-circle me-1"></i>Jam sudah lewat! Pilih jam yang belum terjadi.';
            btn.disabled = true;
            return;
        }

        /* Jam operasional */
        if (sh < selectedOpen || sh >= selectedClose) {
            msgEl.style.display = '';
            msgEl.className = 'mt-1 small text-danger';
            msgEl.innerHTML = '<i class="bi bi-x-circle me-1"></i>Jam di luar operasional lapangan.';
            btn.disabled = true;
            return;
        }
        if (endH > selectedClose) {
            msgEl.style.display = '';
            msgEl.className = 'mt-1 small text-danger';
            msgEl.innerHTML = '<i class="bi bi-x-circle me-1"></i>Jam selesai melebihi jam tutup lapangan.';
            btn.disabled = true;
            return;
        }

        /* Konflik slot terpesan */
        var endStr   = (endH < 10 ? '0' + endH : '' + endH) + ':00:00';
        var conflict = false;
        for (var i = 0; i < bookedSlots.length; i++) {
            var s = bookedSlots[i];
            if (start < s.end && endStr > s.start) { conflict = true; break; }
        }

        msgEl.style.display = '';
        if (conflict) {
            msgEl.className = 'mt-1 small text-danger';
            msgEl.innerHTML = '<i class="bi bi-x-circle me-1"></i>Lapangan sudah dipesan pada jam ini. Pilih jam lain.';
            btn.disabled = true;
        } else {
            msgEl.className = 'mt-1 small text-success';
            msgEl.innerHTML = '<i class="bi bi-check-circle me-1"></i>Lapangan tersedia!';
            btn.disabled = false;
        }
    }

    /* ---- Load slot terpesan dari API (exclude booking ini sendiri) ---- */
    function loadSlots(fieldId, date, cb) {
        fetch('/api/check-availability?field_id=' + fieldId + '&date=' + date + '&exclude_id=' + BOOKING_ID)
            .then(function(r){ return r.json(); })
            .then(function(res){
                bookedSlots = res.booked_slots || [];
                if (cb) cb();
            })
            .catch(function(){ if (cb) cb(); });
    }

    /* ---- Inisialisasi lapangan yang dipilih ---- */
    function initField(radio, preselectTime) {
        selectedPrice = parseFloat(radio.dataset.price) || 0;
        selectedOpen  = parseInt(radio.dataset.open)    || 0;
        selectedClose = parseInt(radio.dataset.close)   || 24;

        /* Highlight */
        document.querySelectorAll('[id^="label-field-"]').forEach(function(l){
            l.classList.remove('border-primary','bg-primary','bg-opacity-5');
        });
        var lbl = document.getElementById('label-field-' + radio.value);
        if (lbl) lbl.classList.add('border-primary','bg-primary','bg-opacity-5');

        var date = document.getElementById('booking_date').value;
        loadSlots(radio.value, date, function(){
            buildTimeSlots(selectedOpen, selectedClose, date, preselectTime);
            updateDurationOptions(null, null);
            /* Restore durasi setelah build */
            var durSel = document.getElementById('duration');
            durSel.value = CURRENT_DURATION;
            recalc();
        });
    }

    /* ============================================================
       INIT
       ============================================================ */
    window.addEventListener('load', function(){

        /* Lapangan berubah */
        document.querySelectorAll('.field-radio').forEach(function(r){
            r.addEventListener('change', function(){
                CURRENT_DURATION = parseInt(document.getElementById('duration').value,10) || 1;
                initField(this, null);
            });
        });

        /* Metode bayar */
        document.querySelectorAll('.pay-radio').forEach(function(r){
            r.addEventListener('change', function(){
                document.querySelectorAll('[id^="label-pay-"]').forEach(function(l){
                    l.classList.remove('border-primary','bg-primary','bg-opacity-5');
                });
                var lbl = document.getElementById('label-pay-' + this.value);
                if (lbl) lbl.classList.add('border-primary','bg-primary','bg-opacity-5');
            });
        });

        /* Tanggal berubah */
        document.getElementById('booking_date').addEventListener('change', function(){
            var checked = document.querySelector('.field-radio:checked');
            if (checked) {
                var date = this.value;
                loadSlots(checked.value, date, function(){
                    buildTimeSlots(selectedOpen, selectedClose, date, null);
                    recalc();
                });
            }
        });

        /* Jam berubah */
        document.getElementById('start_time').addEventListener('change', recalc);

        /* Durasi berubah */
        document.getElementById('duration').addEventListener('change', recalc);

        /* Pre-fill lapangan & jam dari data booking yang ada */
        var checkedField = document.querySelector('.field-radio:checked');
        if (checkedField) {
            initField(checkedField, CURRENT_START);
        }

        /* Auto-refresh slot tiap menit */
        setInterval(function(){
            var checked = document.querySelector('.field-radio:checked');
            if (checked) {
                var date = document.getElementById('booking_date').value;
                loadSlots(checked.value, date, function(){ checkConflict(); });
            }
        }, 60000);
    });

}());
</script>

<?= $this->endSection() ?>
