<?php
if (!isset($koneksi)) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}

$role = strtolower($_SESSION['role'] ?? '');
if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    echo '<div class="alert alert-danger m-3">Akses ditolak. Silakan login sebagai admin atau petugas.</div>';
    return;
}

$id = (int) ($_GET['id'] ?? $_GET['idguru'] ?? 0);
if ($id <= 0) {
    echo '<div class="alert alert-warning m-3">ID guru tidak valid. <a href="index.php?halaman=guru">Kembali ke Data Guru</a></div>';
    return;
}

$stmt = mysqli_prepare($koneksi, 'SELECT idguru, namaguru, nip, statuspemilih FROM guru WHERE idguru = ? LIMIT 1');
if (!$stmt) {
    echo '<div class="alert alert-danger m-3">Gagal menyiapkan data guru.</div>';
    return;
}
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$guru = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$guru) {
    echo '<div class="alert alert-warning m-3">Data guru tidak ditemukan. <a href="index.php?halaman=guru">Kembali ke Data Guru</a></div>';
    return;
}

$pesan = $_GET['pesan'] ?? '';
$namaGuru = htmlspecialchars((string) $guru['namaguru'], ENT_QUOTES, 'UTF-8');
$nipGuru = htmlspecialchars((string) $guru['nip'], ENT_QUOTES, 'UTF-8');
?>

<style>
.edit-guru-wrap,.edit-guru-wrap *{box-sizing:border-box}
.edit-guru-wrap{width:100%;padding:24px;font:14px Arial,Helvetica,sans-serif;color:#334155}
.edit-guru-card{width:100%;max-width:720px;margin:10px auto;overflow:hidden;background:#fff;border:1px solid #e2e8f0;border-radius:8px;box-shadow:0 3px 12px #0f172a0d}
.edit-guru-head{padding:24px 20px;text-align:center;color:#fff;background:linear-gradient(120deg,#0284c7,#06b6d4)}
.edit-guru-head h4{margin:0 0 8px;font-size:22px;font-weight:700}
.edit-guru-head p{margin:0;color:#e0f2fe;font-size:13px}
.edit-guru-body{padding:26px}
.edit-guru-field{margin-bottom:19px}
.edit-guru-field label{display:block;margin-bottom:8px;color:#334155;font-size:13px;font-weight:700}
.edit-guru-field input{display:block;width:100%;height:42px;padding:10px 12px;border:1px solid #cbd5e1;border-radius:5px;background:#fff;color:#1e293b;font:14px Arial,Helvetica,sans-serif;outline:none}
.edit-guru-field input:focus{border-color:#0284c7;box-shadow:0 0 0 3px #0284c71c}
.edit-guru-info{margin-bottom:20px;padding:12px 14px;border:1px solid #bae6fd;border-radius:5px;background:#f0f9ff;color:#0369a1;font-size:12px;line-height:1.7}
.edit-guru-alert{margin-bottom:18px;padding:12px 14px;border:1px solid transparent;border-radius:5px;font-size:13px;line-height:1.6}
.edit-guru-alert.warning{background:#fffbeb;border-color:#fde68a;color:#92400e}
.edit-guru-alert.danger{background:#fef2f2;border-color:#fecaca;color:#991b1b}
.edit-guru-actions{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:25px;padding-top:20px;border-top:1px solid #e2e8f0}
.edit-guru-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-width:130px;height:36px;padding:0 13px;border:1px solid transparent;border-radius:5px;font:600 12px Arial,Helvetica,sans-serif;text-decoration:none!important;white-space:nowrap;cursor:pointer;transition:background .2s,border-color .2s,color .2s}
.edit-guru-back{color:#475569!important;background:#fff;border-color:#cbd5e1}
.edit-guru-back:hover{color:#0369a1!important;background:#f0f9ff;border-color:#7dd3fc}
.edit-guru-save{color:#fff!important;background:#0284c7;border-color:#0284c7}
.edit-guru-save:hover{color:#fff!important;background:#0369a1;border-color:#0369a1;box-shadow:0 3px 8px #0284c72b}
.edit-guru-btn:active{transform:scale(.98)}
.edit-guru-btn:focus-visible{outline:3px solid #7dd3fc;outline-offset:2px}
@media(max-width:575px){.edit-guru-wrap{padding:12px}.edit-guru-body{padding:20px}.edit-guru-head{padding:22px 15px}.edit-guru-actions{flex-direction:row;justify-content:space-between;gap:8px}.edit-guru-btn{min-width:0;flex:1;padding:0 8px;font-size:11px}}
</style>

<div class="edit-guru-wrap">
    <div class="edit-guru-card">
        <div class="edit-guru-head">
            <h4><i class="fas fa-user-edit"></i> Edit Data Guru</h4>
            <p>Perbarui identitas guru pemilih</p>
        </div>
        <div class="edit-guru-body">
            <?php if ($pesan === 'nip sudah digunakan'): ?>
                <div class="edit-guru-alert warning"><i class="fas fa-exclamation-triangle"></i> NIP sudah digunakan oleh guru lain.</div>
            <?php elseif ($pesan === 'gagal'): ?>
                <div class="edit-guru-alert danger"><i class="fas fa-times-circle"></i> Data gagal diperbarui. Silakan periksa kembali.</div>
            <?php elseif ($pesan === 'data tidak valid'): ?>
                <div class="edit-guru-alert warning">Data tidak valid. Periksa kembali nama dan NIP.</div>
            <?php elseif ($pesan === 'data terlalu panjang'): ?>
                <div class="edit-guru-alert warning">Nama maksimal 50 karakter dan NIP maksimal 30 karakter.</div>
            <?php endif; ?>

            <div class="edit-guru-info"><i class="fas fa-info-circle"></i> Status pemilih dikelola oleh sistem voting dan tidak dapat diubah melalui formulir ini.</div>

            <form action="proses/prosesguru.php?aksi=edit" method="POST">
                <input type="hidden" name="idguru" value="<?= (int) $guru['idguru']; ?>">

                <div class="edit-guru-field">
                    <label for="namaguru">Nama Lengkap Guru</label>
                    <input id="namaguru" type="text" name="namaguru" maxlength="50" value="<?= $namaGuru; ?>" autocomplete="name" required>
                </div>

                <div class="edit-guru-field">
                    <label for="nip">NIP</label>
                    <input id="nip" type="text" name="nip" maxlength="30" value="<?= $nipGuru; ?>" required>
                </div>

                <div class="edit-guru-actions">
                    <a href="index.php?halaman=guru" class="edit-guru-btn edit-guru-back"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <button type="submit" name="update" value="1" class="edit-guru-btn edit-guru-save"><i class="fas fa-save"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
