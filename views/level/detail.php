<?php /* views/level/detail.php */
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../../controller/AuthController.php?action=login");
    exit;
}
$ROOT = __DIR__ . '/../../';
require_once $ROOT . 'config.php';
$base = BASE_URL;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Level – MyPorto</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= $base ?>/css/style.css">
</head>
<body>
<?php include $ROOT . 'views/menu.php'; ?>

<div class="container-fluid mt-3 mb-3">
  <div class="row g-3">
    <div class="col-md-3"><?php include $ROOT . 'views/sidebar.php'; ?></div>
    <div class="col-md-9">

      <nav aria-label="breadcrumb" class="mb-2">
        <ol class="breadcrumb" style="font-size:0.83rem">
          <li class="breadcrumb-item">
            <a href="<?= $base ?>/controller/LevelController.php?action=index" style="color:var(--gold)">Data Level</a>
          </li>
          <li class="breadcrumb-item active">Detail</li>
        </ol>
      </nav>

      <h2 class="page-title"><i class="bi bi-eye-fill me-2"></i>Detail Level</h2>

      <div class="card card-custom" style="max-width:480px">
        <div class="card-header-custom"><i class="bi bi-layers me-2"></i>Informasi Level</div>
        <div class="card-body p-4">
          <table class="table mb-0" style="font-size:0.9rem">
            <tr>
              <td width="120" class="text-muted fw-semibold">ID</td>
              <td>: <span class="badge badge-gold">#<?= $row['id'] ?></span></td>
            </tr>
            <tr>
              <td class="text-muted fw-semibold">Nama Level</td>
              <td>: <strong><?= htmlspecialchars($row['nama']) ?></strong></td>
            </tr>
          </table>
          <hr style="border-color:rgba(201,168,76,0.3)">
          <div class="d-flex gap-2">
            <a href="<?= $base ?>/controller/LevelController.php?action=edit&id=<?= $row['id'] ?>"
               class="btn btn-gold btn-sm">
              <i class="bi bi-pencil-fill me-1"></i>Edit
            </a>
            <a href="<?= $base ?>/controller/LevelController.php?action=index"
               class="btn btn-navy btn-sm">
              <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php include $ROOT . 'views/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>