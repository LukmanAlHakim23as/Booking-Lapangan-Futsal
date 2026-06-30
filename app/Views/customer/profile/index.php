<?= $this->extend('layouts/customer') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <h5 class="fw-bold mb-4"><i class="bi bi-person-circle me-2 text-primary"></i>Profil Saya</h5>

        <div class="card">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center gap-3">
                    <?php if (! empty($user['avatar'])): ?>
                    <img src="/uploads/avatars/<?= esc($user['avatar']) ?>"
                         class="rounded-circle object-fit-cover"
                         style="width:56px;height:56px;" alt="Avatar">
                    <?php else: ?>
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold"
                         style="width:56px;height:56px;font-size:1.5rem">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>
                    <?php endif; ?>
                    <div>
                        <div class="fw-bold"><?= esc($user['name']) ?></div>
                        <div class="text-muted small"><?= esc($user['email']) ?></div>
                        <span class="badge bg-primary"><?= ucfirst($user['role']) ?></span>
                    </div>
                </div>
            </div>
            <!-- Upload Avatar -->
            <div class="card-body border-bottom pb-3">
                <h6 class="fw-semibold mb-2"><i class="bi bi-camera me-2"></i>Foto Profil</h6>
                <form method="POST" action="/customer/profile/avatar" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <input type="file" name="avatar" class="form-control form-control-sm"
                               accept="image/jpeg,image/png,image/gif,image/webp"
                               id="avatarInput" style="max-width:240px">
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-upload me-1"></i>Upload
                        </button>
                    </div>
                    <div class="form-text">Maks 2MB · JPG/PNG/WEBP</div>
                    <div id="avatarPreview" class="mt-2" style="display:none">
                        <img id="previewAvatarImg" class="img-thumbnail rounded-circle"
                             style="width:70px;height:70px;object-fit:cover" alt="Preview">
                    </div>
                </form>
            </div>
            <div class="card-body">
                <form method="POST" action="/customer/profile/update">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="<?= esc($user['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email</label>
                        <input type="email" class="form-control bg-light" value="<?= esc($user['email']) ?>" readonly>
                        <div class="form-text">Email tidak dapat diubah.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">No. HP / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" value="<?= esc($user['phone']) ?>" required>
                    </div>

                    <hr>
                    <h6 class="fw-bold mb-3"><i class="bi bi-lock me-2"></i>Ganti Password</h6>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password Lama</label>
                        <input type="password" name="current_password" class="form-control" placeholder="Kosongkan jika tidak ingin ganti password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password Baru</label>
                        <input type="password" name="new_password" class="form-control"
                               placeholder="Min. 6 karakter" id="newPw">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" class="form-control"
                               placeholder="Ulangi password baru" id="confirmPw">
                        <div id="pwMismatch" class="text-danger small mt-1" style="display:none">
                            Password tidak cocok.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="btnSave">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    document.getElementById('avatarInput').addEventListener('change', function () {
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('previewAvatarImg').src = e.target.result;
                document.getElementById('avatarPreview').style.display = '';
            };
            reader.readAsDataURL(file);
        }
    });
    ['newPw','confirmPw'].forEach(function(id){
        document.getElementById(id).addEventListener('input', function(){
            var p1 = document.getElementById('newPw').value;
            var p2 = document.getElementById('confirmPw').value;
            var mismatch = p1 && p2 && p1 !== p2;
            document.getElementById('pwMismatch').style.display = mismatch ? '' : 'none';
            document.getElementById('btnSave').disabled = mismatch;
        });
    });
}());
</script>

<?= $this->endSection() ?>
