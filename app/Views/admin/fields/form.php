<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><?= $field ? 'Edit Lapangan' : 'Tambah Lapangan' ?></h5>
    <a href="/admin/fields" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST"
                      action="<?= $field ? '/admin/fields/update/'.$field['id'] : '/admin/fields/store' ?>"
                      enctype="multipart/form-data"
                      id="fieldForm">
                    <?= csrf_field() ?>
                    <div class="row g-3">

                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">
                                Nama Lapangan <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= old('name', $field['name'] ?? '') ?>"
                                   placeholder="Lapangan A" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">
                                Tipe <span class="text-danger">*</span>
                            </label>
                            <select name="type" class="form-select" required>
                                <option value="indoor"  <?= (old('type', $field['type'] ?? '') === 'indoor')  ? 'selected' : '' ?>>Indoor</option>
                                <option value="outdoor" <?= (old('type', $field['type'] ?? '') === 'outdoor') ? 'selected' : '' ?>>Outdoor</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">
                                Harga/Jam (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="price_per_hour" class="form-control"
                                   value="<?= old('price_per_hour', $field['price_per_hour'] ?? '') ?>"
                                   placeholder="80000" min="1" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">
                                Jam Buka <span class="text-danger">*</span>
                            </label>
                            <input type="time" name="open_time" class="form-control"
                                   value="<?= old('open_time', $field['open_time'] ?? '08:00') ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">
                                Jam Tutup <span class="text-danger">*</span>
                            </label>
                            <input type="time" name="close_time" class="form-control"
                                   value="<?= old('close_time', $field['close_time'] ?? '22:00') ?>" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Fasilitas dan keterangan lapangan..."><?= old('description', $field['description'] ?? '') ?></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small">Foto Lapangan</label>
                            <?php if (!empty($field['image'])): ?>
                            <div class="mb-2">
                                <img src="/uploads/fields/<?= esc($field['image']) ?>"
                                     class="img-thumbnail" style="max-height:150px"
                                     alt="Foto Lapangan">
                                <div class="text-muted small mt-1">
                                    Upload foto baru untuk mengganti.
                                </div>
                            </div>
                            <?php endif; ?>
                            <input type="file" name="image" class="form-control"
                                   accept="image/*" id="imageInput">
                            <div id="imagePreview" class="mt-2" style="display:none">
                                <img id="previewImg" class="img-thumbnail" style="max-height:150px"
                                     alt="Preview">
                            </div>
                        </div>

                    </div>
                    <hr>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-2"></i>
                            <?= $field ? 'Simpan Perubahan' : 'Tambah Lapangan' ?>
                        </button>
                        <a href="/admin/fields" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    window.addEventListener('load', function () {
        var imageInput   = document.getElementById('imageInput');
        var imagePreview = document.getElementById('imagePreview');
        var previewImg   = document.getElementById('previewImg');

        if (imageInput) {
            imageInput.addEventListener('change', function () {
                var file = this.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        previewImg.src = e.target.result;
                        imagePreview.style.display = '';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    }); // end window.load
}());
</script>

<?= $this->endSection() ?>
