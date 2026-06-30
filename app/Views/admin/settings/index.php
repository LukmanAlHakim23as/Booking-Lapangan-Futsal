<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">
        <i class="bi bi-gear me-2 text-primary"></i>Pengaturan Sistem
    </h5>
</div>

<form method="POST" action="/admin/settings/update" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-3">

        <!-- Info Aplikasi -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-info-circle me-2 text-primary"></i>Informasi Aplikasi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Aplikasi</label>
                        <input type="text" name="app_name" class="form-control"
                               value="<?= esc($settings['app_name'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">No. Telepon / WA Admin</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input type="text" name="app_phone" class="form-control"
                                   value="<?= esc($settings['app_phone'] ?? '') ?>"
                                   placeholder="628xxxxxxxxxx">
                        </div>
                        <div class="form-text">Format: 628xxx (digunakan untuk link WA)</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Alamat</label>
                        <textarea name="app_address" class="form-control" rows="2"><?= esc($settings['app_address'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Auto-Expired Booking (Jam)</label>
                        <input type="number" name="booking_expired_hours" class="form-control"
                               value="<?= esc($settings['booking_expired_hours'] ?? '24') ?>"
                               min="1" max="72">
                        <div class="form-text">Booking pending kadaluarsa setelah X jam.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Pembayaran -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-bank me-2 text-success"></i>Informasi Pembayaran
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Bank</label>
                        <input type="text" name="bank_name" class="form-control"
                               value="<?= esc($settings['bank_name'] ?? '') ?>"
                               placeholder="BCA / BNI / Mandiri">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nomor Rekening</label>
                        <input type="text" name="bank_account" class="form-control"
                               value="<?= esc($settings['bank_account'] ?? '') ?>"
                               placeholder="1234567890">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Pemilik Rekening</label>
                        <input type="text" name="bank_holder" class="form-control"
                               value="<?= esc($settings['bank_holder'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Gambar QRIS</label>
                        <?php if (!empty($settings['qris_image'])): ?>
                        <div class="mb-2">
                            <img src="/uploads/<?= esc($settings['qris_image']) ?>"
                                 class="img-thumbnail" style="max-height:120px" alt="QRIS">
                            <div class="text-muted small mt-1">Upload baru untuk mengganti.</div>
                        </div>
                        <?php endif; ?>
                        <input type="file" name="qris_image" class="form-control" accept="image/*">
                        <div class="form-text">Format: JPG/PNG. QRIS statis dari bank/dompet digital.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Template WhatsApp -->
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-whatsapp me-2 text-success"></i>Template WhatsApp Semi-Otomatis
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Template Pesan</label>
                            <textarea name="whatsapp_template" id="waTpl"
                                      class="form-control" rows="4"><?= esc($settings['whatsapp_template'] ?? '') ?></textarea>
                            <div class="form-text mt-1">
                                Variabel:
                                <span class="badge bg-light text-dark border me-1">{nama}</span>
                                <span class="badge bg-light text-dark border me-1">{kode}</span>
                                <span class="badge bg-light text-dark border me-1">{lapangan}</span>
                                <span class="badge bg-light text-dark border me-1">{tanggal}</span>
                                <span class="badge bg-light text-dark border me-1">{jam}</span>
                                <span class="badge bg-light text-dark border me-1">{total}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Preview</label>
                            <div class="bg-success bg-opacity-10 border border-success rounded p-3"
                                 style="font-size:.85rem">
                                <strong class="text-success">
                                    <i class="bi bi-whatsapp me-1"></i>Contoh Pesan
                                </strong>
                                <div class="mt-2 text-dark" id="waPreview">–</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="mt-3">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-save me-2"></i>Simpan Pengaturan
        </button>
    </div>
</form>

<script>
(function () {
    'use strict';

    function updatePreview() {
        var tpl = document.getElementById('waTpl').value;
        var out = tpl
            .replace('{nama}',     'John Doe')
            .replace('{kode}',     'FS-ABC123-260605')
            .replace('{lapangan}', 'Lapangan A')
            .replace('{tanggal}',  '05/06/2026')
            .replace('{jam}',      '08:00 - 10:00')
            .replace('{total}',    '160.000');
        document.getElementById('waPreview').textContent = out;
    }

    window.addEventListener('load', function () {
        updatePreview();
        document.getElementById('waTpl').addEventListener('input', updatePreview);
    });
}());
</script>

<?= $this->endSection() ?>
