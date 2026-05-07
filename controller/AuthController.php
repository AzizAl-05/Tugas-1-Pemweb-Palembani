<?php
session_start();

require_once '../models/User.php';

$action = $_GET['action'] ?? 'login';

switch ($action) {

    case 'login':
        // Kalau sudah login, langsung ke home
        if (isset($_SESSION['user'])) {
            header("Location: ../index.php");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new User();
            $data      = $userModel->login(
                trim($_POST['username']),
                $_POST['password']
            );

            if ($data) {
                $_SESSION['user'] = $data['nama'];
                $_SESSION['role'] = $data['role'];
                $_SESSION['id']   = $data['id'];
                header("Location: ../index.php");
                exit;
            } else {
                $error = "Username atau password salah!";
                require_once '../views/auth/login.php';
            }
        } else {
            require_once '../views/auth/login.php';
        }
        break;

    case 'logout':
        session_unset();
        session_destroy();
        header("Location: ../index.php");
        exit;

    default:
        header("Location: AuthController.php?action=login");
        exit;
}
?>