/**
 * FutsalGo - Global JavaScript Helpers
 * public/assets/js/app.js
 *
 * Di-load setelah jQuery & Bootstrap di semua halaman.
 */

/* ============================================================
   Format angka ke Rupiah
   ============================================================ */
function formatRupiah(angka) {
    return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
}

/* ============================================================
   AJAX POST helper dengan CSRF otomatis & SweetAlert
   Digunakan oleh semua tombol aksi (checkin, delete, dll.)
   ============================================================ */
function ajaxPost(url, data, callback) {
    if (typeof CSRF_NAME !== 'undefined' && typeof CSRF_TOKEN !== 'undefined') {
        data[CSRF_NAME] = CSRF_TOKEN;
    }
    $.ajax({
        url     : url,
        method  : 'POST',
        data    : data,
        success : function (res) {
            if (res.success) {
                Swal.fire({
                    icon : 'success',
                    title: 'Berhasil!',
                    text : res.message || 'Operasi berhasil.',
                    timer: 1500,
                    showConfirmButton: false,
                }).then(function () {
                    if (typeof callback === 'function') callback(res);
                    else location.reload();
                });
            } else {
                Swal.fire('Gagal', res.message || 'Terjadi kesalahan.', 'error');
            }
        },
        error: function (xhr) {
            console.error('ajaxPost error:', xhr.status, xhr.responseText);
            Swal.fire('Error', 'Koneksi gagal (' + xhr.status + '). Coba lagi.', 'error');
        }
    });
}

/* ============================================================
   Konfirmasi sebelum AJAX POST
   ============================================================ */
function confirmAction(message, url, data, callback) {
    data = data || {};
    Swal.fire({
        title            : 'Konfirmasi',
        text             : message,
        icon             : 'question',
        showCancelButton : true,
        confirmButtonText: 'Ya, Lanjutkan',
        cancelButtonText : 'Batal',
        confirmButtonColor: '#2563eb',
    }).then(function (result) {
        if (result.isConfirmed) ajaxPost(url, data, callback);
    });
}

/* ============================================================
   Auto-dismiss alert setelah 4 detik
   ============================================================ */
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        document.querySelectorAll('.alert.alert-success, .alert.alert-danger').forEach(function (el) {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(el);
            if (bsAlert) bsAlert.close();
        });
    }, 4000);
});

/* ============================================================
   Tooltip Bootstrap - aktifkan semua elemen [data-bs-toggle="tooltip"]
   ============================================================ */
document.addEventListener('DOMContentLoaded', function () {
    var tooltipEls = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipEls.forEach(function (el) {
        new bootstrap.Tooltip(el);
    });
});

/* ============================================================
   Konfirmasi hapus dengan data-confirm attribute
   Cara pakai: <button data-confirm="Yakin hapus?" data-url="/admin/..." class="btn-confirm">
   ============================================================ */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            var msg = this.dataset.confirm || 'Yakin melanjutkan?';
            var url = this.dataset.url;
            confirmAction(msg, url, {});
        });
    });
});
