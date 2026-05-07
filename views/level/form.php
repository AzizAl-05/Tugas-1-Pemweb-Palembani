<?php /* views/level/form.php */
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../../controller/AuthController.php?action=login");
    exit;
}
$ROOT   = __DIR__ . '/../../';
require_once $ROOT . 'config.php';
$base   = BASE_URL;
$isEdit = isset($row);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $isEdit ? 'Edit':'Tambah' ?> Level – MyPorto</title>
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
          <li class="breadcrumb-item active"><?= $isEdit ? 'Edit':'Tambah' ?></li>
        </ol>
      </nav>

      <h2 class="page-title">
        <i class="bi bi-<?= $isEdit ? 'pencil':'plus-circle' ?>-fill me-2"></i>
        <?= $isEdit ? 'Edit':'Tambah' ?> Level
      </h2>

      <div class="card card-custom" style="max-width:480px">
        <div class="card-header-custom"><i class="bi bi-layers me-2"></i>Form Level</div>
        <div class="card-body p-4">
          <form method="POST"
                action="<?= $base ?>/controller/LevelController.php?action=<?= $isEdit ? 'edit&id='.$row['id'] : 'create' ?>">
            <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <?php endif; ?>
            <div class="mb-4">
              <label class="form-label fw-semibold" style="font-size:0.85rem">
                Nama Level <span class="text-danger">*</span>
              </label>
              <input type="text" name="nama" class="form-control"
                     placeholder="Contoh: TK, SD, SMP, SMA, D3, S1..."
                     value="<?= $isEdit ? htmlspecialchars($row['nama']) : '' ?>"
                     required autofocus>
              <small class="text-muted">Isi nama jenjang pendidikan</small>
            </div>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-gold px-4">
                <i class="bi bi-check-lg me-1"></i>Simpan
              </button>
              <a href="<?= $base ?>/controller/LevelController.php?action=index" class="btn btn-navy px-3">
                <i class="bi bi-x-lg me-1"></i>Batal
              </a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<?php include $ROOT . 'views/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>