<?php
if (!isset($koneksi) || !$koneksi) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}

$role = strtolower($_SESSION['role'] ?? '');
if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    echo '<div class="alert alert-danger m-3">Akses ditolak.</div>';
    return;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    echo '<div class="alert alert-warning m-3">ID siswa tidak valid. <a href="index.php?halaman=siswa">Kembali ke daftar siswa</a></div>';
    return;
}

$stmt = mysqli_prepare($koneksi, "SELECT idsiswa, namasiswa, nisn, kelas, statuspemilih FROM siswa WHERE idsiswa = ? LIMIT 1");
if (!$stmt) {
    echo '<div class="alert alert-danger m-3">Data siswa gagal diproses.</div>';
    return;
}

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$siswa = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$siswa) {
    echo '<div class="alert alert-warning m-3">Data siswa tidak ditemukan. <a href="index.php?halaman=siswa">Kembali ke daftar siswa</a></div>';
    return;
}

if (!function_exists('siswaShowEscape')) {
    function siswaShowEscape($value) {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$sudah = strtolower(trim((string)$siswa['statuspemilih'])) === 'sudah';
?>

<style>
.show-siswa-page,.show-siswa-page *{box-sizing:border-box}.show-siswa-page{width:100%;padding:22px;font:14px Arial,Helvetica,sans-serif;color:#334155}.show-siswa-card{width:100%;max-width:650px;margin:0 auto;overflow:hidden;background:#fff;border:1px solid #e2e8f0;border-radius:10px;box-shadow:0 3px 12px #0f172a0a}.show-siswa-head{padding:19px 22px;border-bottom:1px solid #e2e8f0;background:#f8fbff}.show-siswa-head h4{margin:0 0 5px;color:#1e293b;font-size:20px;font-weight:600}.show-siswa-head p{margin:0;color:#64748b;font-size:13px;line-height:1.5}.show-siswa-body{padding:20px 22px}.show-siswa-table{width:100%;margin:0;border-collapse:collapse}.show-siswa-table th,.show-siswa-table td{padding:13px 10px;border-bottom:1px solid #edf2f7;text-align:left;vertical-align:middle;font-size:13px}.show-siswa-table th{width:38%;color:#64748b;font-weight:500}.show-siswa-table td{color:#334155;font-weight:600;overflow-wrap:anywhere}.show-siswa-status{display:inline-block;padding:5px 9px;border-radius:4px;font-size:12px;font-weight:600;white-space:nowrap}.show-siswa-status.sudah{background:#dcfce7;color:#166534}.show-siswa-status.belum{background:#fef3c7;color:#92400e}.show-siswa-actions{display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-top:20px;padding-top:16px;border-top:1px solid #e2e8f0}.show-siswa-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:9px 13px;border:1px solid transparent;border-radius:5px;font:600 13px Arial,sans-serif;text-decoration:none!important}.show-siswa-back{border-color:#cbd5e1;background:#fff;color:#475569!important}.show-siswa-edit{border-color:#0284c7;background:#0284c7;color:#fff!important}.show-siswa-back:hover{background:#f1f5f9}.show-siswa-edit:hover{background:#0369a1}
@media(max-width:575px){.show-siswa-page{padding:12px}.show-siswa-head{padding:16px}.show-siswa-body{padding:12px}.show-siswa-table th,.show-siswa-table td{padding:11px 8px}.show-siswa-actions{flex-direction:column-reverse}.show-siswa-btn{width:100%}}
</style>

<div class="show-siswa-page">
    <div class="show-siswa-card">
        <div class="show-siswa-head">
            <h4><i class="fas fa-user-graduate mr-2" style="color:#0284c7"></i>Detail Siswa</h4>
            <p>Informasi data siswa pemilih E-Voting OSIS Nurul.</p>
        </div>
        <div class="show-siswa-body">
            <table class="show-siswa-table">
                <tbody>
                    <tr><th>ID Siswa</th><td>#<?= (int)$siswa['idsiswa']; ?></td></tr>
                    <tr><th>Nama Lengkap</th><td><?= siswaShowEscape($siswa['namasiswa']); ?></td></tr>
                    <tr><th>NISN</th><td><?= siswaShowEscape($siswa['nisn']); ?></td></tr>
                    <tr><th>Kelas</th><td><?= siswaShowEscape($siswa['kelas']); ?></td></tr>
                    <tr><th>Status Memilih</th><td><span class="show-siswa-status <?= $sudah ? 'sudah' : 'belum'; ?>"><?= $sudah ? 'Sudah Memilih' : 'Belum Memilih'; ?></span></td></tr>
                </tbody>
            </table>
            <div class="show-siswa-actions">
                <a href="index.php?halaman=siswa" class="show-siswa-btn show-siswa-back"><i class="fas fa-arrow-left"></i> Kembali</a>
                <a href="index.php?halaman=editsiswa&id=<?= (int)$siswa['idsiswa']; ?>" class="show-siswa-btn show-siswa-edit"><i class="fas fa-edit"></i> Edit Data</a>
            </div>
        </div>
    </div>
</div>