<?php /* views/studies/form.php */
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
  <title><?= $isEdit ? 'Edit':'Tambah' ?> Studies – MyPorto</title>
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
            <a href="<?= $base ?>/controller/StudiesController.php?action=index" style="color:var(--gold)">Data Studies</a>
          </li>
          <li class="breadcrumb-item active"><?= $isEdit ? 'Edit':'Tambah' ?></li>
        </ol>
      </nav>

      <h2 class="page-title">
        <i class="bi bi-<?= $isEdit ? 'pencil':'plus-circle' ?>-fill me-2"></i>
        <?= $isEdit ? 'Edit':'Tambah' ?> Studies
      </h2>

      <div class="card card-custom" style="max-width:600px">
        <div class="card-header-custom"><i class="bi bi-mortarboard me-2"></i>Form Studies</div>
        <div class="card-body p-4">
          <form method="POST"
                action="<?= $base ?>/controller/StudiesController.php?action=<?= $isEdit ? 'edit&id='.$row['id'] : 'create' ?>"
                enctype="multipart/form-data">
            <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="hidden" name="old_foto" value="<?= $row['foto_sekolah'] ?>">
            <?php endif; ?>

            <div class="mb-3">
              <label class="form-label fw-semibold" style="font-size:0.85rem">
                Nama Sekolah / Institusi <span class="text-danger">*</span>
              </label>
              <input type="text" name="nama" class="form-control"
                     placeholder="Contoh: SMA Negeri 1 Jakarta"
                     value="<?= $isEdit ? htmlspecialchars($row['nama']) : '' ?>" required autofocus>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" style="font-size:0.85rem">
                Level Pendidikan <span class="text-danger">*</span>
              </label>
              <select name="idlevel" class="form-select" required>
                <option value="">-- Pilih Level --</option>
                <?php foreach ($levels as $l): ?>
                <option value="<?= $l['id'] ?>"
                  <?= ($isEdit && $row['idlevel'] == $l['id']) ? 'selected':'' ?>>
                  <?= htmlspecialchars($l['nama']) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" style="font-size:0.85rem">Keterangan</label>
              <textarea name="keterangan" class="form-control" rows="3"
                        placeholder="Jurusan, prestasi, atau catatan lain..."><?= $isEdit ? htmlspecialchars($row['keterangan']) : '' ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" style="font-size:0.85rem">Tahun Lulus</label>
              <input type="number" name="tahun_lulus" class="form-control"
                     placeholder="Contoh: 2020" min="1990" max="2099"
                     value="<?= $isEdit ? $row['tahun_lulus'] : '' ?>">
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold" style="font-size:0.85rem">Foto Sekolah</label>
              <?php if ($isEdit && $row['foto_sekolah']): ?>
              <div class="mb-2">
                <img src="<?= $base ?>/img/<?= htmlspecialchars($row['foto_sekolah']) ?>"
                     height="80" style="border-radius:6px; border:2px solid #ddd; object-fit:cover">
                <small class="text-muted d-block mt-1">Foto saat ini — upload baru untuk mengganti</small>
              </div>
              <?php endif; ?>
              <input type="file" name="foto_sekolah" class="form-control" accept="image/jpeg,image/png,image/webp">
              <small class="text-muted">Format: JPG, PNG, WEBP — Maks 2MB</small>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-gold px-4">
                <i class="bi bi-check-lg me-1"></i>Simpan
              </button>
              <a href="<?= $base ?>/controller/StudiesController.php?action=index" class="btn btn-navy px-3">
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