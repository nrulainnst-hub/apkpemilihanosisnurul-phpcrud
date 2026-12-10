
<?php
/*
|--------------------------------------------------------------------------
| E-VOTING OSIS NURUL
| DASHBOARD PEMILIH GURU
|--------------------------------------------------------------------------
| Guru dan siswa menggunakan tampilan dashboard yang sama.
| Login dan identitas pemilih tetap mengikuti sesi masing-masing.
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Pastikan guru sudah login */
if (!isset($_SESSION['idguru']) || (int) $_SESSION['idguru'] < 1) {
    header('Location: index.php?halaman=loginguru');
    exit;
}

/* Sesuaikan sesi guru untuk dashboard bersama */
$_SESSION['role_pemilih'] = 'guru';
$_SESSION['idpemilih'] = (int) $_SESSION['idguru'];

if (empty($_SESSION['namapelanggan'])) {
    $_SESSION['namapelanggan'] = $_SESSION['namaguru'] ?? 'Guru';
}

/* Muat dashboard bersama milik siswa */
$fileDashboardBersama = __DIR__ . '/../siswa/dashboardpemilih.php';

if (is_file($fileDashboardBersama)) {
    require $fileDashboardBersama;
} else {
    http_response_code(500);
    exit('File dashboard bersama tidak ditemukan.');
}
?>
