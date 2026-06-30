<?php date_default_timezone_set('Asia/Jakarta'); ?>
<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
  <div class="col-lg-10">
    <h5 class="fw-bold mb-4">
      <i class="bi bi-calendar-plus me-2 text-primary"></i>Booking Lapangan
    </h5>

    <div class="row g-4">

      <!-- ===== KIRI: Form ===== -->
      <div class="col-md-7">
        <div class="card">
          <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
              <i class="bi bi-1-circle-fill me-2 text-primary"></i>Pilih Lapangan &amp; Jadwal
            </h6>
          </div>
          <div class="card-body">
            <form method="POST" action="/customer/booking/store" id="formBooking">
              <?= csrf_field() ?>

              <!-- PILIH LAPANGAN -->
              <div class="mb-4">
                <label class="form-label fw-semibold small">
                  Pilih Lapangan <span class="text-danger">*</span>
                </label>
                <div id="fieldCards" style="max-height:280px;overflow-y:auto;padding-right:4px;">
                  <?php foreach ($fields as $f): ?>
                  <div class="mb-2">
                    <div class="field-card border rounded-3 p-3"
                         data-id="<?= (int)$f['id'] ?>"
                         data-price="<?= (int)$f['price_per_hour'] ?>"
                         data-open="<?= (int)date('G', strtotime($f['open_time'])) ?>"
                         data-close="<?= (int)date('G', strtotime($f['close_time'])) ?>"
                         data-name="<?= esc($f['name']) ?>">
                      <div class="d-flex justify-content-between align-items-center">
                        <div>
                          <span class="fw-semibold"><?= esc($f['name']) ?></span>
                          <span class="badge bg-<?= $f['type']==='indoor'?'primary':'success' ?> ms-2">
                            <?= ucfirst($f['type']) ?>
                          </span>
                        </div>
                        <span class="fw-bold text-success">
                          Rp <?= number_format($f['price_per_hour'],0,',','.') ?>/jam
                        </span>
                      </div>
                      <div class="small text-muted mt-1">
                        <i class="bi bi-clock me-1"></i>
                        <?= date('H:i',strtotime($f['open_time'])) ?> – <?= date('H:i',strtotime($f['close_time'])) ?>
                      </div>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
                <input type="hidden" name="field_id" id="fieldId" value="">
                <div id="fieldError" class="text-danger small mt-1" style="display:none">
                  <i class="bi bi-exclamation-circle me-1"></i>Pilih lapangan terlebih dahulu.
                </div>
              </div>

              <!-- TANGGAL & JAM -->
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">
                    Tanggal <span class="text-danger">*</span>
                  </label>
                  <input type="date" name="booking_date" id="bookingDate"
                         class="form-control"
                         min="<?= date('Y-m-d') ?>"
                         value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">
                    Jam Mulai <span class="text-danger">*</span>
                  </label>
                  <select name="start_time" id="startTime" class="form-select" required>
                    <option value="">-- Pilih lapangan dulu --</option>
                  </select>
                  <div class="form-text text-muted" id="realtimeNote" style="display:none">
                    <i class="bi bi-clock me-1"></i>Menampilkan jam yang tersedia saat ini
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">
                    Durasi <span class="text-danger">*</span>
                  </label>
                  <select name="duration" id="duration" class="form-select" required>
                    <?php for ($i=1;$i<=6;$i++): ?>
                    <option value="<?= $i ?>"><?= $i ?> Jam</option>
                    <?php endfor; ?>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">Jam Selesai</label>
                  <input type="text" id="endTimeDisplay"
                         class="form-control bg-light" readonly placeholder="--:--">
                </div>
              </div>

              <div id="availabilityResult" class="mt-3" style="display:none"></div>

              <hr>
              <h6 class="fw-bold mb-3">
                <i class="bi bi-2-circle-fill me-2 text-primary"></i>Data Pemesan
              </h6>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">
                    No. HP / WA <span class="text-danger">*</span>
                  </label>
                  <input type="text" name="phone" class="form-control"
                         value="<?= old('phone') ?>" placeholder="08xxxxxxxxxx" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold small">
                    Metode Pembayaran <span class="text-danger">*</span>
                  </label>
                  <select name="payment_method" id="paymentMethod" class="form-select" required>
                    <option value="transfer">Transfer Bank</option>
                    <option value="qris">QRIS</option>
                  </select>
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold small">Catatan (Opsional)</label>
                  <textarea name="notes" class="form-control" rows="2"
                            placeholder="Permintaan khusus..."><?= old('notes') ?></textarea>
                </div>
              </div>

              <button type="submit" id="btnSubmit"
                      class="btn btn-primary w-100 mt-3 py-2 fw-semibold" disabled>
                <i class="bi bi-check-circle me-2"></i>Konfirmasi Booking
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- ===== KANAN: Sidebar ===== -->
      <div class="col-md-5">

        <!-- Ringkasan -->
        <div class="card mb-3">
          <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
              <i class="bi bi-receipt me-2 text-success"></i>Ringkasan
            </h6>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between mb-2 small">
              <span class="text-muted">Lapangan</span>
              <span id="sumField" class="fw-semibold">–</span>
            </div>
            <div class="d-flex justify-content-between mb-2 small">
              <span class="text-muted">Tanggal</span>
              <span id="sumDate" class="fw-semibold">–</span>
            </div>
            <div class="d-flex justify-content-between mb-2 small">
              <span class="text-muted">Waktu</span>
              <span id="sumTime" class="fw-semibold">–</span>
            </div>
            <div class="d-flex justify-content-between mb-2 small">
              <span class="text-muted">Durasi</span>
              <span id="sumDuration" class="fw-semibold">–</span>
            </div>
            <hr class="my-2">
            <div class="d-flex justify-content-between">
              <span class="fw-bold">Total</span>
              <span class="fw-bold text-success fs-5" id="sumTotal">Rp 0</span>
            </div>
          </div>
        </div>

        <!-- Info Pembayaran -->
        <div class="card mb-3">
          <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
              <i class="bi bi-bank me-2 text-warning"></i>Info Pembayaran
            </h6>
          </div>
          <div class="card-body">
            <div id="transferInfo">
              <div class="alert alert-info small p-2 mb-2">
                <i class="bi bi-info-circle me-1"></i>Transfer setelah booking dikonfirmasi:
              </div>
              <div class="d-flex justify-content-between small mb-1">
                <span class="text-muted">Bank</span>
                <strong><?= esc($settings['bank_name'] ?? '-') ?></strong>
              </div>
              <div class="d-flex justify-content-between small mb-1">
                <span class="text-muted">No. Rekening</span>
                <strong><?= esc($settings['bank_account'] ?? '-') ?></strong>
              </div>
              <div class="d-flex justify-content-between small">
                <span class="text-muted">Atas Nama</span>
                <strong><?= esc($settings['bank_holder'] ?? '-') ?></strong>
              </div>
            </div>
            <div id="qrisInfo" style="display:none" class="text-center">
              <div class="alert alert-info small p-2 mb-2">
                <i class="bi bi-qr-code me-1"></i>Scan QRIS:
              </div>
              <?php if (!empty($settings['qris_image'])): ?>
              <img src="/uploads/<?= esc($settings['qris_image']) ?>"
                   class="img-fluid" style="max-height:180px">
              <?php else: ?>
              <p class="text-muted small">QRIS belum dikonfigurasi admin.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- Slot Terpesan -->
        <div class="card">
          <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
              <i class="bi bi-clock-history me-2 text-danger"></i>Slot Terpesan
            </h6>
          </div>
          <div class="card-body py-2" id="bookedSlots">
            <small class="text-muted">Pilih lapangan &amp; tanggal untuk cek ketersediaan.</small>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
(function () {
    'use strict';

    /* ============================================================
       Jam server PHP — validasi realtime
       ============================================================ */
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

    var selected    = null;
    var bookedSlots = [];

    /* ---- Build <option> jam yang belum lewat ---- */
    function buildTimeSlots(openH, closeH, forDate) {
        var sel = document.getElementById('startTime');
        sel.innerHTML = '';

        var ph = document.createElement('option');
        ph.value = '';
        ph.textContent = '-- Pilih Jam --';
        sel.appendChild(ph);

        /* Untuk hari ini: mulai dari jam berikutnya setelah sekarang */
        var startFrom = openH;
        var isToday   = (forDate === SERVER_DATE_STR);
        if (isToday) {
            startFrom = Math.max(openH, currentServerHour() + 1);
        }

        var note = document.getElementById('realtimeNote');
        if (note) note.style.display = isToday ? '' : 'none';

        /* Jam mulai maksimal = closeH - 1 (harus ada minimal 1 jam sisa) */
        var maxStart = closeH - 1;
        var added = 0;
        for (var h = startFrom; h <= maxStart; h++) {
            var pad = h < 10 ? '0' + h : '' + h;
            var opt = document.createElement('option');
            opt.value       = pad + ':00:00';
            opt.textContent = pad + ':00';
            sel.appendChild(opt);
            added++;
        }

        if (added === 0) {
            var no = document.createElement('option');
            no.value = ''; no.disabled = true;
            no.textContent = '-- Tidak ada slot tersedia hari ini --';
            sel.appendChild(no);
        }

        document.getElementById('endTimeDisplay').value = '';
        var res = document.getElementById('availabilityResult');
        res.style.display = 'none';
        document.getElementById('btnSubmit').disabled = true;
    }

    /* ---- Hitung jam selesai & update ringkasan ---- */
    function recalc() {
        if (!selected) return;
        var start = document.getElementById('startTime').value;
        var dur   = parseInt(document.getElementById('duration').value, 10) || 1;
        var date  = document.getElementById('bookingDate').value;

        if (start) {
            var sh  = parseInt(start.split(':')[0], 10);
            /* Batasi durasi agar end tidak melebihi close_time */
            var maxDur = selected.closeH - sh;
            if (maxDur < 1) maxDur = 1;
            if (dur > maxDur) {
                dur = maxDur;
                document.getElementById('duration').value = dur;
            }
            /* Juga update opsi durasi agar tidak ada pilihan yang overflow */
            updateDurationOptions(sh, selected.closeH);

            var eh  = sh + dur;
            var pad = eh < 10 ? '0' + eh : '' + eh;
            document.getElementById('endTimeDisplay').value = pad + ':00';
            document.getElementById('sumTime').textContent  = start.slice(0,5) + ' – ' + pad + ':00';
        } else {
            document.getElementById('endTimeDisplay').value = '';
            document.getElementById('sumTime').textContent  = '–';
            /* Reset durasi ke max 6 */
            updateDurationOptions(null, null);
        }

        document.getElementById('sumDuration').textContent = dur + ' Jam';
        document.getElementById('sumTotal').textContent =
            'Rp ' + (selected.price * dur).toLocaleString('id-ID');

        if (date) {
            var d = new Date(date + 'T00:00:00');
            document.getElementById('sumDate').textContent =
                d.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'});
        }
        checkConflict();
    }

    /* ---- Update pilihan durasi sesuai jam mulai ---- */
    function updateDurationOptions(startH, closeH) {
        var sel = document.getElementById('duration');
        var cur = parseInt(sel.value, 10) || 1;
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
            sel.appendChild(opt);
        }
        sel.value = Math.min(cur, maxDur);
    }

    /* ---- Cek konflik & jam lampau ---- */
    function checkConflict() {
        var start   = document.getElementById('startTime').value;
        var dur     = parseInt(document.getElementById('duration').value, 10) || 1;
        var forDate = document.getElementById('bookingDate').value;
        var box     = document.getElementById('availabilityResult');
        var btn     = document.getElementById('btnSubmit');

        if (!selected || !start) {
            box.style.display = 'none';
            btn.disabled = true;
            return;
        }

        /* Jam lampau (hari ini) */
        var sh = parseInt(start.split(':')[0], 10);
        if (forDate === SERVER_DATE_STR && sh <= currentServerHour()) {
            box.style.display = '';
            box.className = 'mt-3 alert alert-danger';
            box.innerHTML = '<i class="bi bi-clock me-1"></i>Jam sudah lewat! Pilih jam yang belum terjadi.';
            btn.disabled  = true;
            return;
        }

        /* Cek end time tidak melebihi close time */
        var dur    = parseInt(document.getElementById('duration').value, 10) || 1;
        var endH   = sh + dur;
        if (selected && endH > selected.closeH) {
            box.style.display = '';
            box.className = 'mt-3 alert alert-danger';
            box.innerHTML = '<i class="bi bi-clock me-2"></i>Jam selesai (' + (endH < 10 ? '0' + endH : endH) + ':00) melebihi jam tutup lapangan (' + (selected.closeH < 10 ? '0' + selected.closeH : selected.closeH) + ':00). Kurangi durasi.';
            btn.disabled = true;
            return;
        }

        /* Konflik slot terpesan */
        var endStr = (endH < 10 ? '0' + endH : '' + endH) + ':00:00';
        var conflict = false;
        for (var i = 0; i < bookedSlots.length; i++) {
            var s = bookedSlots[i];
            if (start < s.end && endStr > s.start) { conflict = true; break; }
        }

        box.style.display = '';
        if (conflict) {
            box.className = 'mt-3 alert alert-danger';
            box.innerHTML = '<i class="bi bi-x-circle me-2"></i>Lapangan sudah dipesan pada jam ini. Pilih jam lain.';
            btn.disabled  = true;
        } else {
            box.className = 'mt-3 alert alert-success';
            box.innerHTML = '<i class="bi bi-check-circle me-2"></i>Lapangan tersedia!';
            btn.disabled  = false;
        }
    }

    /* ---- Load slot terpesan ---- */
    function loadSlots() {
        if (!selected) return;
        var date = document.getElementById('bookingDate').value;
        if (!date) return;

        fetch('/api/check-availability?field_id=' + selected.id + '&date=' + date)
            .then(function (r) { return r.json(); })
            .then(function (res) {
                bookedSlots = res.booked_slots || [];
                var c = document.getElementById('bookedSlots');
                if (!bookedSlots.length) {
                    c.innerHTML = '<small class="text-success"><i class="bi bi-check-circle me-1"></i>Semua slot tersedia</small>';
                } else {
                    var h = '<div class="list-group list-group-flush">';
                    bookedSlots.forEach(function (s) {
                        h += '<div class="list-group-item px-0 py-1 border-0 small">'
                           + '<i class="bi bi-x-circle-fill text-danger me-1"></i>'
                           + s.start.slice(0,5) + ' – ' + s.end.slice(0,5) + '</div>';
                    });
                    c.innerHTML = h + '</div>';
                }
                checkConflict();
            })
            .catch(function () {});
    }

    /* ---- Aktifkan card lapangan ---- */
    function activateCard(card) {
        document.querySelectorAll('.field-card').forEach(function (c) {
            c.style.borderColor     = '';
            c.style.backgroundColor = '';
            c.style.boxShadow       = '';
        });
        card.style.borderColor     = '#2563eb';
        card.style.backgroundColor = 'rgba(37,99,235,.07)';
        card.style.boxShadow       = '0 0 0 3px rgba(37,99,235,.2)';

        selected = {
            id    : parseInt(card.dataset.id,    10),
            price : parseInt(card.dataset.price, 10),
            openH : parseInt(card.dataset.open,  10),
            closeH: parseInt(card.dataset.close, 10),
            name  : card.dataset.name
        };

        document.getElementById('fieldId').value        = selected.id;
        document.getElementById('fieldError').style.display = 'none';
        document.getElementById('sumField').textContent = selected.name;

        var forDate = document.getElementById('bookingDate').value;
        buildTimeSlots(selected.openH, selected.closeH, forDate);
        loadSlots();
        recalc();
    }

    /* ============================================================
       INIT — window.load
       ============================================================ */
    window.addEventListener('load', function () {

        /* Klik lapangan */
        document.querySelectorAll('.field-card').forEach(function (card) {
            card.style.cursor = 'pointer';
            card.addEventListener('click', function () { activateCard(this); });
        });

        /* Tanggal berubah */
        document.getElementById('bookingDate').addEventListener('change', function () {
            if (selected) {
                buildTimeSlots(selected.openH, selected.closeH, this.value);
                loadSlots();
            }
            recalc();
        });

        /* Jam mulai berubah */
        document.getElementById('startTime').addEventListener('change', recalc);

        /* Durasi berubah */
        document.getElementById('duration').addEventListener('change', recalc);

        /* Metode pembayaran */
        document.getElementById('paymentMethod').addEventListener('change', function () {
            document.getElementById('transferInfo').style.display = this.value === 'transfer' ? '' : 'none';
            document.getElementById('qrisInfo').style.display     = this.value === 'qris'     ? '' : 'none';
        });

        /* Submit validasi */
        document.getElementById('formBooking').addEventListener('submit', function (e) {
            if (!selected) {
                e.preventDefault();
                document.getElementById('fieldError').style.display = '';
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });

        /* Update slot tiap menit agar filter jam ikut realtime */
        setInterval(function () {
            if (selected) {
                var forDate = document.getElementById('bookingDate').value;
                buildTimeSlots(selected.openH, selected.closeH, forDate);
                checkConflict();
            }
        }, 60000);

    });

}());
</script>

<?= $this->endSection() ?>
