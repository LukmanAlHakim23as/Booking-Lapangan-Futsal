<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">
        <i class="bi bi-calendar3 me-2 text-primary"></i>Jadwal Lapangan
    </h5>
    <a href="/customer/booking" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Booking Sekarang
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <div class="d-flex flex-wrap gap-3 align-items-center small">
            <span class="fw-semibold text-muted">Keterangan:</span>
            <span><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#dc3545"></span> Terpesan</span>
            <span><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#adb5bd"></span> Tidak Tersedia</span>
            <span class="ms-auto text-muted small">
                <i class="bi bi-cursor me-1"></i>Klik slot kosong untuk booking
            </span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0">
        <div id="scheduler" style="min-height:580px"></div>
    </div>
</div>

<style>
#scheduler .fc { font-family: 'Segoe UI', sans-serif; }
#scheduler .fc .fc-button {
    background: #2563eb !important; border-color: #2563eb !important;
    border-radius: .4rem !important; font-size: .8rem !important;
}
#scheduler .fc .fc-button:hover  { background: #1d4ed8 !important; }
#scheduler .fc .fc-button-active  { background: #1e40af !important; }
#scheduler .fc-event   { border-radius: .3rem !important; border: none !important; }
#scheduler .fc-timegrid-slot { height: 40px !important; }
#scheduler .fc-resource-header { font-size: .82rem; font-weight: 700; }
#scheduler .fc-toolbar-title { font-size: 1rem !important; font-weight: 700; }
</style>

<?php
$fieldResources = json_encode(array_values(array_map(function($f) {
    return [
        'id'    => 'field_' . $f['id'],
        'title' => $f['name'] . ' (' . ucfirst($f['type']) . ')',
    ];
}, $fields)));
?>

<script>
(function() {
    'use strict';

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
                '<div class="alert alert-danger m-3">Gagal memuat kalender. Periksa koneksi internet.</div>';
        };
        document.head.appendChild(script);
    }

    function initCalendar() {
        var RESOURCES = <?= $fieldResources ?>;

        var cal = new FullCalendar.Calendar(document.getElementById('scheduler'), {
            schedulerLicenseKey : 'CC-Attribution-NonCommercial-NoDerivatives',
            initialView         : 'resourceTimeGridDay',
            resources           : RESOURCES,
            headerToolbar: {
                left  : 'prev,next today',
                center: 'title',
                right : 'resourceTimeGridDay,listWeek'
            },
            timeZone     : 'Asia/Jakarta',
            locale       : 'id',
            nowIndicator : true,
            allDaySlot   : false,
            selectable   : true,
            slotMinTime  : '07:00:00',
            slotMaxTime  : '23:00:00',
            slotDuration : '00:30:00',
            slotLabelInterval: '01:00',
            height       : 580,
            expandRows   : true,
            businessHours: {
                daysOfWeek: [0,1,2,3,4,5,6],
                startTime : '08:00',
                endTime   : '22:00'
            },
            eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
            events: function(info, successCallback, failureCallback) {
                var start = info.startStr.slice(0, 10);
                var end   = info.endStr.slice(0, 10);
                fetch('/customer/scheduler/events?start=' + start + '&end=' + end + '&_=' + Date.now())
                    .then(function(r) { return r.json(); })
                    .then(successCallback)
                    .catch(failureCallback);
            },
            eventClick: function() {
                Swal.fire({
                    icon: 'info',
                    title: '⛔ Lapangan Terpesan',
                    text: 'Waktu ini sudah dipesan. Silakan pilih waktu lain.',
                    confirmButtonText: 'Booking Waktu Lain',
                }).then(function(r) {
                    if (r.isConfirmed) window.location.href = '/customer/booking';
                });
            },
            select: function() {
                window.location.href = '/customer/booking';
            }
        });
        cal.render();
    }

    if (document.readyState === 'complete') {
        loadFC();
    } else {
        window.addEventListener('load', loadFC);
    }
}());
</script>

<?= $this->endSection() ?>
