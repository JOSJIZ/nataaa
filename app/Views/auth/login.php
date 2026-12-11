<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — SellerWMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body{font-family:"Plus Jakarta Sans",sans-serif;background:linear-gradient(135deg,#fff5f1 0%,#f4f6f9 100%);min-height:100vh;display:grid;place-items:center;padding:18px}
        .login-card{width:100%;max-width:420px;background:#fff;border-radius:20px;box-shadow:0 10px 30px rgba(238,77,45,.08);padding:32px}
        .login-icon{width:64px;height:64px;background:#fff5f1;color:#ee4d2d}
        .btn-orange{background:linear-gradient(135deg,#ee4d2d,#ff7337);color:#fff;border:0;border-radius:10px;padding:12px;font-weight:650;width:100%;box-shadow:0 4px 12px rgba(238,77,45,.22)}
        .btn-orange:hover{background:#d73211;color:white}
        .form-control:focus{border-color:#ee8a76;box-shadow:0 0 0 .2rem rgba(238,77,45,.12)}
    </style>
</head>
<body>
    <main class="login-card">
        <div class="text-center mb-4">
            <div class="login-icon d-inline-flex align-items-center justify-content-center rounded-circle mb-3"><i class="bi bi-box-seam-fill fs-2"></i></div>
            <h4 class="fw-bold mb-1">SellerWMS Login</h4>
            <p class="text-muted small mb-0">Masuk untuk mengelola inventaris gudang.</p>
        </div>
        <?php if ($error = session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2 small text-center"><?= esc($error) ?></div>
        <?php endif ?>
        <form action="<?= site_url('login') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="username" class="form-label small fw-bold text-secondary">Username</label>
                <div class="input-group"><span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span><input id="username" type="text" name="username" class="form-control bg-light border-start-0" placeholder="Masukkan username" value="<?= esc(old('username', '')) ?>" required autofocus autocomplete="username"></div>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label small fw-bold text-secondary">Password</label>
                <div class="input-group"><span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span><input id="password" type="password" name="password" class="form-control bg-light border-start-0" placeholder="Masukkan password" required autocomplete="current-password"></div>
            </div>
            <button type="submit" class="btn btn-orange">Masuk ke Sistem</button>
        </form>
        <div class="text-center text-muted small mt-4">Akun awal tersedia setelah migrasi database.<br>Username: <b class="text-dark">admin</b> · Password: <b class="text-dark">password123</b></div>
    </main>
</body>
</html>
