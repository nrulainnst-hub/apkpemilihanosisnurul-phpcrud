<?php
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}

$role = strtolower($_SESSION['role'] ?? '');

if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    exit('403 - Anda tidak memiliki hak akses ke halaman ini.');
}

header('Location: index.php?halaman=detailpemilihan');
exit;
?>
