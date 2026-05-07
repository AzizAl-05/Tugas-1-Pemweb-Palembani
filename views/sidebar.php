<?php /* views/sidebar.php */
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config.php';
}
$base = BASE_URL;

$currentPage = $_GET['page'] ?? 'home';
$currentFile = basename($_SERVER['SCRIPT_NAME']);
?>
<div class="sidebar-custom">
  <div class="sidebar-title">Navigation</div>
  <div class="list-group list-group-flush">

    <a href="<?= $base ?>/index.php?page=home"
       class="list-group-item <?= ($currentPage === 'home' && $currentFile === 'index.php') ? 'active' : '' ?>">
      <i class="bi bi-house-door-fill"></i> Home
    </a>

    <a href="<?= $base ?>/index.php?page=about"
       class="list-group-item <?= ($currentPage === 'about' && $currentFile === 'index.php') ? 'active' : '' ?>">
      <i class="bi bi-person-vcard-fill"></i> About Me
    </a>

    <a href="<?= $base ?>/index.php?page=contact"
       class="list-group-item <?= ($currentPage === 'contact' && $currentFile === 'index.php') ? 'active' : '' ?>">
      <i class="bi bi-chat-dots-fill"></i> Contact Me
    </a>

  </div>

  <div class="sidebar-title mt-3" style="padding-top:0.8rem">My Studies</div>
  <div class="list-group list-group-flush">

    <a href="<?= $base ?>/controller/LevelController.php?action=index"
       class="list-group-item <?= $currentFile === 'LevelController.php' ? 'active' : '' ?>">
      <i class="bi bi-layers-fill"></i> Level Data
    </a>

    <a href="<?= $base ?>/controller/StudiesController.php?action=index"
       class="list-group-item <?= $currentFile === 'StudiesController.php' ? 'active' : '' ?>">
      <i class="bi bi-mortarboard-fill"></i> Studies Data
    </a>

  </div>
</div>