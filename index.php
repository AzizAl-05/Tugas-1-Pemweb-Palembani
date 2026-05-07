<?php
session_start();
$page = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MyPortfolio</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- 1. CAROUSEL — paling atas -->
<?php include 'views/header.php'; ?>

<!-- 2. NAVBAR — sticky setelah carousel -->
<?php include 'views/menu.php'; ?>

<!-- 3. MAIN CONTENT -->
<div class="container-fluid px-3 px-md-4 mt-3 mb-2">
  <div class="row g-3">

    <!-- SIDEBAR: tampil hanya di md ke atas (tablet/desktop) -->
    <div class="col-md-3 d-none d-md-block">
      <?php include 'views/sidebar.php'; ?>
    </div>

    <!-- MAIN: full di mobile, 9 grid di desktop -->
    <div class="col-12 col-md-9">
      <?php
        switch ($page) {
            case 'home':    include 'views/home.php';    break;
            case 'about':   include 'views/about.php';   break;
            case 'contact': include 'views/contact.php'; break;
            default:        include 'views/home.php';    break;
        }
      ?>
    </div>

  </div>
</div>

<!-- 4. FOOTER -->
<?php include 'views/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>