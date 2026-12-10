<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($koneksi)) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}
require_once __DIR__ . '/../../../proses/session.php';

$role = strtolower($_SESSION['role'] ?? '');
if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    exit('403 - Anda tidak memiliki hak akses ke halaman ini.');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php?halaman=pemilihan&pesan=id_tidak_valid');
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT idpemilihan FROM pemilihan WHERE idpemilihan = ? LIMIT 1");

if (!$stmt) {
    header('Location: index.php?halaman=pemilihan&pesan=gagal');
    exit;
}

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pemilihan = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$pemilihan) {
    header('Location: index.php?halaman=pemilihan&pesan=data_tidak_ditemukan');
    exit;
}

header('Location: index.php?halaman=showpemilihan&id=' . (int)$id);
exit;
