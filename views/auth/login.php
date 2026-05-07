<?php /* views/auth/login.php */
if (session_status() === PHP_SESSION_NONE) session_start();
$ROOT = __DIR__ . '/../../';
require_once $ROOT . 'config.php';
$base = BASE_URL;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login – MyPorto</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= $base ?>/css/style.css">
</head>
<body>
<div class="login-wrapper">
  <div class="login-card">
    <h2>MyPortfolio</h2>
    <div class="gold-line"></div>

    <?php if (isset($error)): ?>
    <div class="alert alert-danger py-2 mb-3" style="font-size:0.85rem">
      <i class="bi bi-exclamation-triangle me-1"></i> <?= $error ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?= $base ?>/controller/AuthController.php?action=login">
      <div class="mb-3">
        <label class="form-label fw-semibold" style="font-size:0.85rem; color:var(--navy)">
          <i class="bi bi-person me-1"></i> Username
        </label>
        <input type="text" name="username" class="form-control"
               placeholder="Masukkan username" required autofocus>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold" style="font-size:0.85rem; color:var(--navy)">
          <i class="bi bi-lock me-1"></i> Password
        </label>
        <input type="password" name="password" class="form-control"
               placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-gold w-100 py-2">
        <i class="bi bi-box-arrow-in-right me-2"></i>Login
      </button>
    </form>

    <div class="text-center mt-3">
      <a href="<?= $base ?>/index.php" style="color:var(--gray); font-size:0.82rem; text-decoration:none">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
      </a>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>