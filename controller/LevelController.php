<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: AuthController.php?action=login");
    exit;
}

require_once __DIR__ . '/../models/Level.php';

$level  = new Level();
$action = $_GET['action'] ?? 'index';

switch ($action) {

    case 'index':
        $data = $level->getAll();
        require_once __DIR__ . '/../views/level/index.php';
        break;

    case 'detail':
        $row = $level->getById($_GET['id'] ?? 0);
        if (!$row) { header("Location: LevelController.php?action=index"); exit; }
        require_once __DIR__ . '/../views/level/detail.php';
        break;

    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!empty(trim($_POST['nama']))) {
                $level->create(trim($_POST['nama']));
            }
            header("Location: LevelController.php?action=index&msg=created");
            exit;
        } else {
            require_once __DIR__ . '/../views/level/form.php';
        }
        break;

    case 'edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!empty(trim($_POST['nama']))) {
                $level->update($_POST['id'], trim($_POST['nama']));
            }
            header("Location: LevelController.php?action=index&msg=updated");
            exit;
        } else {
            $row = $level->getById($_GET['id'] ?? 0);
            if (!$row) { header("Location: LevelController.php?action=index"); exit; }
            require_once __DIR__ . '/../views/level/form.php';
        }
        break;

    case 'delete':
        $level->delete($_GET['id'] ?? 0);
        header("Location: LevelController.php?action=index&msg=deleted");
        exit;

    default:
        header("Location: LevelController.php?action=index");
        exit;
}
?>