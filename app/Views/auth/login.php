<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FutsalGo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%); min-height: 100vh; display: flex; align-items: center; }
        .card { border: none; border-radius: 1.5rem; box-shadow: 0 20px 60px rgba(0,0,0,.3); }
        .brand-logo { width: 60px; height: 60px; background: linear-gradient(135deg, #2563eb, #10b981); border-radius: 1rem; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.75rem; margin: 0 auto 1rem; }
        .form-control { border-radius: .75rem; border: 1.5px solid #e5e7eb; padding: .75rem 1rem; }
        .form-control:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.15); }
        .btn-primary { background: linear-gradient(135deg, #2563eb, #1d4ed8); border: none; border-radius: .75rem; padding: .75rem; font-weight: 600; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="brand-logo"><i class="bi bi-dribbble"></i></div>
                    <h4 class="fw-bold">FutsalGo</h4>
                    <p class="text-muted small">Sistem Booking Lapangan Futsal</p>
                </div>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger small"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success small"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-warning small">
                        <?php foreach (session()->getFlashdata('errors') as $e): ?>
                            <div><?= esc($e) ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/auth/login">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-start-0" value="<?= old('email') ?>" placeholder="email@example.com" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="pwdInput" class="form-control border-start-0" placeholder="••••••••" required>
                            <button class="btn btn-light border" type="button" onclick="togglePwd()"><i class="bi bi-eye" id="eyeIcon"></i></button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted">Belum punya akun? <a href="/auth/register" class="fw-semibold">Daftar</a></small>
                </div>

                <hr class="my-3">
                <div class="text-center">
                    <!-- <small class="text-muted d-block mb-1 fw-semibold">Demo Akun</small>
                    <small class="text-muted d-block">Admin: admin@futsal.com / admin123</small>
                    <small class="text-muted d-block">Customer: customer@futsal.com / customer123</small> -->
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePwd() {
        const input = document.getElementById('pwdInput');
        const icon  = document.getElementById('eyeIcon');
        if (input.type === 'password') { input.type = 'text'; icon.className = 'bi bi-eye-slash'; }
        else { input.type = 'password'; icon.className = 'bi bi-eye'; }
    }
</script>
</body>
</html>
