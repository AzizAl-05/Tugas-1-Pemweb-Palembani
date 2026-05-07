<?php /* views/menu.php */
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config.php';
}
$base = BASE_URL;

// Deteksi halaman aktif
$currentPage = $_GET['page'] ?? 'home';
$currentFile = basename($_SERVER['SCRIPT_NAME']); // LevelController.php, dll

// Cek apakah sedang di My Studies
$isStudies = in_array($currentFile, ['LevelController.php', 'StudiesController.php']);

// Helper function active class
function navActive($page, $current, $isStudies = false) {
    if ($isStudies) return '';
    return $page === $current ? 'active' : '';
}
?>
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container-fluid px-3">
    <a class="navbar-brand" href="<?= $base ?>/index.php">⬡ MyPorto</a>

    <button class="navbar-toggler border-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMain"
            style="box-shadow:none">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto gap-1">

        <!-- HOME -->
        <li class="nav-item">
          <a class="nav-link <?= navActive('home', $currentPage, $isStudies) ?>"
             href="<?= $base ?>/index.php?page=home">
            <i class="bi bi-house-fill me-1"></i>Home
          </a>
        </li>

        <!-- ABOUT ME -->
        <li class="nav-item">
          <a class="nav-link <?= navActive('about', $currentPage, $isStudies) ?>"
             href="<?= $base ?>/index.php?page=about">
            <i class="bi bi-person-fill me-1"></i>About Me
          </a>
        </li>

        <!-- CONTACT ME -->
        <li class="nav-item">
          <a class="nav-link <?= navActive('contact', $currentPage, $isStudies) ?>"
             href="<?= $base ?>/index.php?page=contact">
            <i class="bi bi-envelope-fill me-1"></i>Contact Me
          </a>
        </li>

        <!-- MY STUDIES DROPDOWN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= $isStudies ? 'active' : '' ?>"
             href="#" id="dropStudies" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-book-fill me-1"></i>My Studies
          </a>
          <ul class="dropdown-menu" aria-labelledby="dropStudies">
            <li>
              <a class="dropdown-item <?= $currentFile === 'LevelController.php' ? 'active' : '' ?>"
                 href="<?= $base ?>/controller/LevelController.php?action=index">
                <i class="bi bi-layers me-2"></i>Level
              </a>
            </li>
            <li>
              <a class="dropdown-item <?= $currentFile === 'StudiesController.php' ? 'active' : '' ?>"
                 href="<?= $base ?>/controller/StudiesController.php?action=index">
                <i class="bi bi-mortarboard me-2"></i>Studies
              </a>
            </li>
          </ul>
        </li>

      </ul>

      <!-- AUTH -->
      <ul class="navbar-nav ms-auto align-items-center">
        <?php if (isset($_SESSION['user'])): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
               href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle" style="font-size:1.1rem"></i>
              <span><?= htmlspecialchars($_SESSION['user']) ?></span>
              <span class="badge" style="background:var(--amber);color:var(--white);font-size:0.68rem;border-radius:8px;padding:0.18rem 0.45rem">
                <?= htmlspecialchars($_SESSION['role']) ?>
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item text-danger fw-semibold"
                   href="<?= $base ?>/controller/AuthController.php?action=logout">
                  <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
              </li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link btn-login-nav ms-2"
               href="<?= $base ?>/controller/AuthController.php?action=login">
              <i class="bi bi-lock-fill me-1"></i>Login
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>