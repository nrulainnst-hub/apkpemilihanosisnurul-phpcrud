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
    echo '<div class="alert alert-warning m-3">ID siswa tidak valid. <a href="index.php?halaman=siswa">Kembali</a></div>';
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
    echo '<div class="alert alert-warning m-3">Data siswa tidak ditemukan. <a href="index.php?halaman=siswa">Kembali</a></div>';
    return;
}

if (!function_exists('siswaEditEscape')) {
    function siswaEditEscape($value) {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}
?>

<style>
.siswa-edit-page,.siswa-edit-page *{box-sizing:border-box}.siswa-edit-page{width:100%;padding:22px;font:14px Arial,Helvetica,sans-serif;color:#334155}.siswa-edit-card{width:100%;max-width:650px;margin:0 auto;overflow:hidden;background:#fff;border:1px solid #e2e8f0;border-radius:10px;box-shadow:0 3px 12px #0f172a0a}.siswa-edit-head{padding:19px 22px;border-bottom:1px solid #e2e8f0;background:#f8fbff}.siswa-edit-head h4{margin:0 0 5px;font-size:20px;font-weight:600;color:#1e293b}.siswa-edit-head p{margin:0;color:#64748b;font-size:13px}.siswa-edit-body{padding:22px}.siswa-edit-info{margin-bottom:18px;padding:10px 12px;border:1px solid #bae6fd;border-radius:5px;background:#f0f9ff;color:#0369a1;font-size:12px;line-height:1.6}.siswa-edit-field{margin-bottom:16px}.siswa-edit-field label{display:block;margin-bottom:7px;color:#334155;font-size:13px;font-weight:600}.siswa-edit-field input{width:100%;height:41px;padding:9px 11px;border:1px solid #cbd5e1;border-radius:5px;background:#fff;color:#334155;font:14px Arial,sans-serif;outline:none}.siswa-edit-field input:focus{border-color:#0284c7;box-shadow:0 0 0 2px #0284c71c}.siswa-edit-actions{display:flex;justify-content:flex-end;flex-wrap:wrap;gap:8px;margin-top:21px;padding-top:16px;border-top:1px solid #e2e8f0}.siswa-edit-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:9px 13px;border:1px solid transparent;border-radius:5px;font:600 13px Arial,sans-serif;text-decoration:none!important;cursor:pointer}.siswa-edit-back{border-color:#cbd5e1;background:#fff;color:#475569!important}.siswa-edit-save{border-color:#0284c7;background:#0284c7;color:#fff!important}.siswa-edit-back:hover{background:#f1f5f9}.siswa-edit-save:hover{background:#0369a1}
@media(max-width:575px){.siswa-edit-page{padding:12px}.siswa-edit-body{padding:16px}.siswa-edit-head{padding:16px}.siswa-edit-actions{flex-direction:column-reverse}.siswa-edit-btn{width:100%}}
</style>

<div class="siswa-edit-page">
    <div class="siswa-edit-card">
        <div class="siswa-edit-head">
            <h4><i class="fas fa-user-edit mr-2" style="color:#0284c7"></i>Edit Data Siswa</h4>
            <p>Perbarui identitas siswa pemilih.</p>
        </div>
        <div class="siswa-edit-body">
            <div class="siswa-edit-info"><i class="fas fa-info-circle mr-1"></i>Status memilih dikelola oleh sistem voting dan tidak dapat diubah melalui formulir ini.</div>
            <form action="proses/prosessiswa.php?aksi=edit" method="POST">
                <input type="hidden" name="idsiswa" value="<?= (int)$siswa['idsiswa']; ?>">
                <div class="siswa-edit-field">
                    <label for="namasiswa">Nama Lengkap Siswa</label>
                    <input id="namasiswa" type="text" name="namasiswa" maxlength="50" value="<?= siswaEditEscape($siswa['namasiswa']); ?>" required>
                </div>
                <div class="siswa-edit-field">
                    <label for="nisn">NISN</label>
                    <input id="nisn" type="text" name="nisn" maxlength="14" inputmode="numeric" value="<?= siswaEditEscape($siswa['nisn']); ?>" required>
                </div>
                <div class="siswa-edit-field">
                    <label for="kelas">Kelas</label>
                    <input id="kelas" type="text" name="kelas" maxlength="30" value="<?= siswaEditEscape($siswa['kelas']); ?>" required>
                </div>
                <div class="siswa-edit-actions">
                    <a href="index.php?halaman=siswa" class="siswa-edit-btn siswa-edit-back"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <button type="submit" class="siswa-edit-btn siswa-edit-save"><i class="fas fa-save"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>