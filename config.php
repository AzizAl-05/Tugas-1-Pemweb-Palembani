<?php
// ── Database ──────────────────────────────────────────
$host     = "localhost";
$user     = "root";
$password = "";
$database = "dbportofolio";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("<div style='font-family:sans-serif;padding:2rem;color:#c0392b'>
        <h3>⚠️ Koneksi Database Gagal</h3>
        <p>" . mysqli_connect_error() . "</p>
    </div>");
}
mysqli_set_charset($conn, "utf8mb4");

// ── BASE URL otomatis ─────────────────────────────────
// Deteksi subfolder project secara otomatis
// Contoh: localhost/PEMWEB2/portofolio → BASE_URL = /PEMWEB2/portofolio
$scriptDir  = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$docRoot    = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$scriptPath = str_replace('\\', '/', __FILE__);

// Cari path relatif dari document root ke folder project (tempat config.php berada)
$projectPath = str_replace($docRoot, '', dirname($scriptPath));
$projectPath = str_replace('\\', '/', $projectPath);

define('BASE_URL', rtrim($projectPath, '/'));
// Contoh hasil: /PEMWEB2/portofolio
?>