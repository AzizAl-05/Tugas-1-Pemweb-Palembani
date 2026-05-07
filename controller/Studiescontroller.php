<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: AuthController.php?action=login");
    exit;
}

require_once __DIR__ . '/../models/Studies.php';
require_once __DIR__ . '/../models/Level.php';

$studies = new Studies();
$levelM  = new Level();
$action  = $_GET['action'] ?? 'index';

switch ($action) {

    case 'index':
        $data = $studies->getAll();
        require_once __DIR__ . '/../views/studies/index.php';
        break;

    case 'detail':
        $row = $studies->getById($_GET['id'] ?? 0);
        if (!$row) { header("Location: StudiesController.php?action=index"); exit; }
        // Ambil nama level
        $lv = $levelM->getById($row['idlevel']);
        $row['nama_level'] = $lv ? $lv['nama'] : '—';
        require_once __DIR__ . '/../views/studies/detail.php';
        break;

    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $foto = '';
            if (!empty($_FILES['foto_sekolah']['name'])) {
                $allowed = ['jpg','jpeg','png','webp'];
                $ext     = strtolower(pathinfo($_FILES['foto_sekolah']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, $allowed) && $_FILES['foto_sekolah']['size'] <= 2 * 1024 * 1024) {
                    $foto = 'school_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], __DIR__ . '/../img/' . $foto);
                }
            }
            $studies->create(
                trim($_POST['nama']),
                (int)$_POST['idlevel'],
                trim($_POST['keterangan']),
                $_POST['tahun_lulus'],
                $foto
            );
            header("Location: StudiesController.php?action=index&msg=created");
            exit;
        } else {
            $levels = $levelM->getAll();
            require_once __DIR__ . '/../views/studies/form.php';
        }
        break;

    case 'edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $foto = $_POST['old_foto'] ?? '';
            if (!empty($_FILES['foto_sekolah']['name'])) {
                $allowed = ['jpg','jpeg','png','webp'];
                $ext     = strtolower(pathinfo($_FILES['foto_sekolah']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, $allowed) && $_FILES['foto_sekolah']['size'] <= 2 * 1024 * 1024) {
                    $newFoto = 'school_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], __DIR__ . '/../img/' . $newFoto);
                    // Hapus foto lama
                    if ($foto && file_exists(__DIR__ . '/../img/' . $foto)) {
                        unlink(__DIR__ . '/../img/' . $foto);
                    }
                    $foto = $newFoto;
                }
            }
            $studies->update(
                (int)$_POST['id'],
                trim($_POST['nama']),
                (int)$_POST['idlevel'],
                trim($_POST['keterangan']),
                $_POST['tahun_lulus'],
                $foto
            );
            header("Location: StudiesController.php?action=index&msg=updated");
            exit;
        } else {
            $row    = $studies->getById($_GET['id'] ?? 0);
            if (!$row) { header("Location: StudiesController.php?action=index"); exit; }
            $levels = $levelM->getAll();
            require_once __DIR__ . '/../views/studies/form.php';
        }
        break;

    case 'delete':
        $row = $studies->getById($_GET['id'] ?? 0);
        if ($row && $row['foto_sekolah'] && file_exists(__DIR__ . '/../img/' . $row['foto_sekolah'])) {
            unlink(__DIR__ . '/../img/' . $row['foto_sekolah']);
        }
        $studies->delete($_GET['id'] ?? 0);
        header("Location: StudiesController.php?action=index&msg=deleted");
        exit;

    default:
        header("Location: StudiesController.php?action=index");
        exit;
}
?>