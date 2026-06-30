<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">
        <i class="bi bi-calendar3 me-2 text-primary"></i>Scheduler Timeline
    </h5>
    <a href="/admin/bookings/create" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Booking Baru
    </a>
</div>

<!-- Legend -->
<div class="card mb-3">
    <div class="card-body py-2">
        <div class="d-flex flex-wrap gap-3 align-items-center small">
            <span class="fw-semibold text-muted">Keterangan:</span>
            <span><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#f0ad4e"></span> Pending</span>
            <span><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#5bc0de"></span> Confirmed</span>
            <span><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#5cb85c"></span> Check-In</span>
            <span><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#777"></span> Check-Out</span>
            <span><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#d9534f"></span> No-Show</span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0">
        <div id="scheduler" style="min-height:620px"></div>
    </div>
</div>

<!-- Modal detail -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h6 class="modal-title fw-bold" id="modalTitle">Detail Booking</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody"></div>
            <div class="modal-footer border-0">
                <a href="#" id="modalDetailLink" class="btn btn-primary btn-sm">
                    <i class="bi bi-eye me-1"></i>Detail
                </a>
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php
$fieldResources = json_encode(array_values(array_map(function($f) {
    return ['id' => 'field_' . $f['id'], 'title' => $f['name']];
}, $fields)));
?>

<style>
/* Override agar FullCalendar tidak konflik dengan Bootstrap */
#scheduler .fc { font-family: 'Segoe UI', sans-serif; }
#scheduler .fc .fc-button {
    background: #2563eb !important; border-color: #2563eb !important;
    border-radius: .4rem !important; font-size: .8rem !important;
}
#scheduler .fc .fc-button:hover { background: #1d4ed8 !important; }
#scheduler .fc .fc-button-active { background: #1e40af !important; border-color: #1e40af !important; }
#scheduler .fc-event { border-radius: .3rem !important; border: none !important; cursor: pointer; }
#scheduler .fc-timegrid-slot { height: 40px !important; }
#scheduler .fc-resource-header { font-size: .82rem; font-weight: 700; }
#scheduler .fc-toolbar-title { font-size: 1rem !important; font-weight: 700; }
</style>

<!-- FullCalendar Scheduler (includes resourceTimeGrid) - load AFTER layout scripts -->
<script>
(function() {
    'use strict';

    // Tunggu semua script layout selesai, baru load FullCalendar
    function loadFC() {
        var link = document.createElement('link');
        link.rel  = 'stylesheet';
        link.href = 'https://cdn.jsdelivr.net/npm/fullcalendar-scheduler@6.1.11/index.global.min.css';
        document.head.appendChild(link);

        var script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/fullcalendar-scheduler@6.1.11/index.global.min.js';
        script.onload = function() { initCalendar(); };
        script.onerror = function() {
            document.getElementById('scheduler').innerHTML =
                '<div class="alert alert-danger m-3">Gagal memuat FullCalendar. Periksa koneksi internet.</div>';
        };
        document.head.appendChild(script);
    }

    function initCalendar() {
        var RESOURCES = <?= $fieldResources ?>;

        var STATUS_COLOR = {
            'pending'   : '#f0ad4e',
            'confirmed' : '#5bc0de',
            'checkin'   : '#5cb85c',
            'checkout'  : '#777777',
            'noshow'    : '#d9534f',
            'cancelled' : '#adb5bd',
            'expired'   : '#ced4da',
        };

        var el  = document.getElementById('scheduler');
        var cal = new FullCalendar.Calendar(el, {
            schedulerLicenseKey : 'CC-Attribution-NonCommercial-NoDerivatives',
            initialView         : 'resourceTimeGridDay',
            resources           : RESOURCES,
            headerToolbar: {
                left  : 'prev,next today',
                center: 'title',
                right : 'resourceTimeGridDay,resourceTimeGridWeek,listWeek'
            },
            // Timezone WIB
            timeZone     : 'Asia/Jakarta',
            locale       : 'id',
            nowIndicator : true,
            allDaySlot   : false,
            slotMinTime  : '07:00:00',
            slotMaxTime  : '23:00:00',
            slotDuration : '00:30:00',
            slotLabelInterval : '01:00',
            height       : 620,
            expandRows   : true,
            businessHours: {
                daysOfWeek: [0,1,2,3,4,5,6],
                startTime : '08:00',
                endTime   : '22:00'
            },
            eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
            // Load events dari server
            events: function(info, successCallback, failureCallback) {
                var start = info.startStr.slice(0, 10);
                var end   = info.endStr.slice(0, 10);
                fetch('/admin/scheduler/events?start=' + start + '&end=' + end + '&_=' + Date.now())
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        // Tambahkan warna dari status
                        var events = data.map(function(e) {
                            e.backgroundColor = STATUS_COLOR[e.extendedProps && e.extendedProps.status] || '#337ab7';
                            e.borderColor     = 'transparent';
                            e.textColor       = '#fff';
                            return e;
                        });
                        successCallback(events);
                    })
                    .catch(function(err) {
                        console.error('FC events error:', err);
                        failureCallback(err);
                    });
            },
            eventClick: function(info) {
                var e = info.event;
                var p = e.extendedProps || {};

                document.getElementById('modalTitle').textContent =
                    (p.booking_code || e.title);

                document.getElementById('modalBody').innerHTML =
                    '<div class="row g-3">'
                    + '<div class="col-6"><small class="text-muted">Lapangan</small>'
                    +   '<div class="fw-semibold">' + (p.field_name || '-') + '</div></div>'
                    + '<div class="col-6"><small class="text-muted">Status</small>'
                    +   '<div><span class="badge" style="background:'
                    +   (STATUS_COLOR[p.status] || '#6c757d') + '">'
                    +   (p.status || '-') + '</span></div></div>'
                    + '<div class="col-6"><small class="text-muted">Customer</small>'
                    +   '<div>' + (p.customer_name || '-') + '</div></div>'
                    + '<div class="col-6"><small class="text-muted">Total</small>'
                    +   '<div class="fw-bold text-success">Rp '
                    +   parseFloat(p.price || 0).toLocaleString('id-ID') + '</div></div>'
                    + '<div class="col-6"><small class="text-muted">Mulai</small>'
                    +   '<div>' + e.start.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'}) + '</div></div>'
                    + '<div class="col-6"><small class="text-muted">Selesai</small>'
                    +   '<div>' + (e.end ? e.end.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'}) : '-') + '</div></div>'
                    + '</div>';

                document.getElementById('modalDetailLink').href =
                    '/admin/bookings/detail/' + e.id;

                new bootstrap.Modal(document.getElementById('eventModal')).show();
            }
        });

        cal.render();
    }

    // Load setelah halaman siap
    if (document.readyState === 'complete') {
        loadFC();
    } else {
        window.addEventListener('load', loadFC);
    }
}());
</script>

<?= $this->endSection() ?>
