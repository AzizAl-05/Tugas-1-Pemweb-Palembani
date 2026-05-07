<?php /* views/studies/detail.php */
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
  <title>Detail Studies – MyPorto</title>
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
          <li class="breadcrumb-item active">Detail</li>
        </ol>
      </nav>

      <h2 class="page-title"><i class="bi bi-eye-fill me-2"></i>Detail Studies</h2>

      <div class="card card-custom" style="max-width:580px">
        <div class="card-header-custom">
          <i class="bi bi-mortarboard me-2"></i><?= htmlspecialchars($row['nama']) ?>
        </div>
        <div class="card-body p-0">
          <?php if ($row['foto_sekolah']): ?>
          <img src="<?= $base ?>/img/<?= htmlspecialchars($row['foto_sekolah']) ?>"
               class="w-100" style="max-height:220px; object-fit:cover"
               alt="<?= htmlspecialchars($row['nama']) ?>">
          <?php else: ?>
          <div class="text-center py-4 text-muted" style="background:#f8f4ec">
            <i class="bi bi-image" style="font-size:2.5rem"></i>
            <p style="font-size:0.82rem; margin-top:0.3rem">Tidak ada foto</p>
          </div>
          <?php endif; ?>

          <div class="p-4">
            <table class="table mb-3" style="font-size:0.9rem">
              <tr>
                <td width="130" class="text-muted fw-semibold border-0">ID</td>
                <td class="border-0">: <span class="badge badge-gold">#<?= $row['id'] ?></span></td>
              </tr>
              <tr>
                <td class="text-muted fw-semibold">Nama Sekolah</td>
                <td>: <strong><?= htmlspecialchars($row['nama']) ?></strong></td>
              </tr>
              <tr>
                <td class="text-muted fw-semibold">Level</td>
                <td>: <span class="badge badge-gold"><?= htmlspecialchars($row['nama_level']) ?></span></td>
              </tr>
              <tr>
                <td class="text-muted fw-semibold">Tahun Lulus</td>
                <td>: <?= $row['tahun_lulus'] ?? '—' ?></td>
              </tr>
              <tr>
                <td class="text-muted fw-semibold">Keterangan</td>
                <td>: <?= $row['keterangan'] ? nl2br(htmlspecialchars($row['keterangan'])) : '<em class="text-muted">—</em>' ?></td>
              </tr>
            </table>

            <div class="d-flex gap-2">
              <a href="<?= $base ?>/controller/StudiesController.php?action=edit&id=<?= $row['id'] ?>"
                 class="btn btn-gold btn-sm">
                <i class="bi bi-pencil-fill me-1"></i>Edit
              </a>
              <a href="<?= $base ?>/controller/StudiesController.php?action=delete&id=<?= $row['id'] ?>"
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Yakin hapus data ini?')">
                <i class="bi bi-trash-fill me-1"></i>Hapus
              </a>
              <a href="<?= $base ?>/controller/StudiesController.php?action=index"
                 class="btn btn-navy btn-sm ms-auto">
                <i class="bi bi-arrow-left me-1"></i>Kembali
              </a>
            </div>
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