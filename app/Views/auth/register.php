<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - FutsalGo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%); min-height: 100vh; display: flex; align-items: center; padding: 2rem 0; }
        .card { border: none; border-radius: 1.5rem; box-shadow: 0 20px 60px rgba(0,0,0,.3); }
        .form-control, .input-group-text { border-radius: .75rem !important; }
        .form-control { border: 1.5px solid #e5e7eb; padding: .65rem 1rem; }
        .form-control:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.15); }
        .btn-success { background: linear-gradient(135deg, #10b981, #059669); border: none; border-radius: .75rem; padding: .75rem; font-weight: 600; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card p-4 p-md-5">
                <div class="text-center mb-4">
                    <h4 class="fw-bold"><i class="bi bi-person-plus text-primary me-2"></i>Buat Akun</h4>
                    <p class="text-muted small">Daftar untuk mulai booking lapangan</p>
                </div>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-warning small">
                        <?php foreach (session()->getFlashdata('errors') as $e): ?><div><?= esc($e) ?></div><?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/auth/register">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="<?= old('name') ?>" placeholder="Nama lengkap Anda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="email@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">No. HP / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" value="<?= old('phone') ?>" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Konfirmasi Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-person-check me-2"></i>Daftar Sekarang
                    </button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted">Sudah punya akun? <a href="/auth/login" class="fw-semibold">Login</a></small>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
