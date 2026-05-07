<?php /* views/studies/index.php */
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
  <title>Studies – MyPorto</title>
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

      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="page-title mb-0"><i class="bi bi-mortarboard-fill me-2"></i>Data Studies</h2>
        <a href="<?= $base ?>/controller/StudiesController.php?action=create" class="btn btn-gold btn-sm">
          <i class="bi bi-plus-lg me-1"></i> Tambah Studies
        </a>
      </div>

      <?php if (isset($_GET['msg'])): ?>
      <div class="alert alert-success alert-dismissible fade show py-2" style="font-size:0.85rem">
        <i class="bi bi-check-circle me-1"></i>
        <?= $_GET['msg'] === 'created' ? 'Data berhasil ditambahkan!' : ($_GET['msg'] === 'updated' ? 'Data berhasil diperbarui!' : 'Data berhasil dihapus!') ?>
        <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
      </div>
      <?php endif; ?>

      <div class="card card-custom">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-custom table-hover mb-0 align-middle">
              <thead>
                <tr>
                  <th width="50" class="ps-3">No</th>
                  <th>Nama Sekolah</th>
                  <th width="120">Level</th>
                  <th width="110">Tahun Lulus</th>
                  <th width="80" class="text-center">Foto</th>
                  <th width="180" class="text-center pe-3">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($data)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">
                  <i class="bi bi-inbox" style="font-size:1.5rem; display:block; margin-bottom:0.3rem"></i>
                  Belum ada data studies
                </td></tr>
                <?php else: ?>
                <?php foreach ($data as $i => $row): ?>
                <tr>
                  <td class="ps-3"><?= $i + 1 ?></td>
                  <td>
                    <strong><?= htmlspecialchars($row['nama']) ?></strong>
                    <?php if ($row['keterangan']): ?>
                    <br><small class="text-muted"><?= htmlspecialchars(mb_substr($row['keterangan'], 0, 50)) ?>...</small>
                    <?php endif; ?>
                  </td>
<td>
  <div class="small text-muted mb-1" style="font-size: 0.7rem; font-weight: bold; text-transform: uppercase;">
    Level Pendidikan:
  </div>
  <span class="badge badge-gold">
    <?= !empty($row['nama_level']) ? htmlspecialchars($row['nama_level']) : 'Tanpa Kategori' ?>
  </span>
</td>
                  <td>
  <div class="small text-muted mb-1" style="font-size: 0.7rem; font-weight: bold; text-transform: uppercase;">
    Tahun Lulus:
  </div>
  <span class="fw-bold"><?= $row['tahun_lulus'] ?? '—' ?></span>
</td>
                  <td class="text-center">
                    <?php if ($row['foto_sekolah']): ?>
                    <img src="<?= $base ?>/img/<?= htmlspecialchars($row['foto_sekolah']) ?>"
                         width="52" height="42"
                         style="object-fit:cover; border-radius:5px; border:2px solid #ddd">
                    <?php else: ?>
                    <span class="text-muted"><i class="bi bi-image" style="font-size:1.2rem"></i></span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center pe-3">
                    <a href="<?= $base ?>/controller/StudiesController.php?action=detail&id=<?= $row['id'] ?>"
                       class="btn btn-sm btn-outline-info me-1" title="Lihat Detail">
                      <i class="bi bi-eye-fill"></i>
                    </a>
                    <a href="<?= $base ?>/controller/StudiesController.php?action=edit&id=<?= $row['id'] ?>"
                       class="btn btn-navy btn-sm me-1" title="Edit">
                      <i class="bi bi-pencil-fill"></i>
                    </a>
                    <a href="<?= $base ?>/controller/StudiesController.php?action=delete&id=<?= $row['id'] ?>"
                       class="btn btn-danger btn-sm" title="Hapus"
                       onclick="return confirm('Yakin hapus data \'<?= htmlspecialchars($row['nama']) ?>\'?')">
                      <i class="bi bi-trash-fill"></i>
                    </a>
                  </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="card-footer bg-transparent" style="font-size:0.8rem; color:var(--gray)">
          Total: <strong><?= count($data) ?></strong> data studies
        </div>
      </div>

    </div>
  </div>
</div>

<?php include $ROOT . 'views/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>