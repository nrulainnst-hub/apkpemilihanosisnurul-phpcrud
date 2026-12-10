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
    echo '<div class="alert alert-warning m-3">ID guru tidak valid. <a href="index.php?halaman=guru">Kembali ke daftar guru</a></div>';
    return;
}

$stmt = mysqli_prepare($koneksi, 'SELECT idguru, namaguru, nip, statuspemilih FROM guru WHERE idguru = ? LIMIT 1');
if (!$stmt) {
    echo '<div class="alert alert-danger m-3">Data guru gagal diproses. Periksa koneksi database.</div>';
    return;
}
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$guru = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$guru) {
    echo '<div class="alert alert-warning m-3">Data guru tidak ditemukan. <a href="index.php?halaman=guru">Kembali ke daftar guru</a></div>';
    return;
}

$nama = htmlspecialchars((string) $guru['namaguru'], ENT_QUOTES, 'UTF-8');
$nip = htmlspecialchars((string) $guru['nip'], ENT_QUOTES, 'UTF-8');
$sudahMemilih = strtolower(trim((string) $guru['statuspemilih'])) === 'sudah';
?>

<style>
.detail-guru-page,.detail-guru-page *{box-sizing:border-box}
.detail-guru-page{width:100%;padding:24px;font:14px Arial,Helvetica,sans-serif;color:#334155}
.detail-guru-card{width:100%;max-width:720px;margin:10px auto;overflow:hidden;background:#fff;border:1px solid #e2e8f0;border-radius:8px;box-shadow:0 3px 12px #0f172a0d}
.detail-guru-header{padding:25px 20px;text-align:center;color:#fff;background:linear-gradient(120deg,#0284c7,#06b6d4)}
.detail-guru-icon{display:flex;align-items:center;justify-content:center;width:54px;height:54px;margin:0 auto 12px;border-radius:8px;background:#ffffff30;font-size:23px}
.detail-guru-header h4{margin:0 0 7px;font-size:22px;font-weight:700}
.detail-guru-header p{margin:0;color:#e0f2fe;font-size:13px}
.detail-guru-body{padding:24px 28px 28px}
.detail-guru-row{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:16px 4px;border-bottom:1px solid #edf2f7}
.detail-guru-label{color:#64748b;font-size:13px}
.detail-guru-value{color:#1e293b;font-size:13px;font-weight:700;text-align:right;overflow-wrap:anywhere}
.detail-guru-badge{display:inline-flex;align-items:center;justify-content:center;padding:7px 11px;border:1px solid transparent;border-radius:5px;font-size:12px;font-weight:700;white-space:nowrap}
.detail-guru-badge.sudah{background:#dcfce7;border-color:#bbf7d0;color:#166534}
.detail-guru-badge.belum{background:#fef3c7;border-color:#fde68a;color:#92400e}
.detail-guru-actions{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:24px;padding-top:20px;border-top:1px solid #e2e8f0}
.detail-guru-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-width:130px;height:36px;padding:0 13px;border:1px solid transparent;border-radius:5px;font:600 12px Arial,Helvetica,sans-serif;text-decoration:none!important;white-space:nowrap;cursor:pointer;transition:background .2s,border-color .2s,color .2s}
.detail-guru-back{color:#475569!important;background:#fff;border-color:#cbd5e1}
.detail-guru-back:hover{color:#0369a1!important;background:#f0f9ff;border-color:#7dd3fc}
.detail-guru-edit{color:#fff!important;background:#0284c7;border-color:#0284c7}
.detail-guru-edit:hover{color:#fff!important;background:#0369a1;border-color:#0369a1;box-shadow:0 3px 8px #0284c72b}
.detail-guru-btn:active{transform:scale(.98)}
.detail-guru-btn:focus-visible{outline:3px solid #7dd3fc;outline-offset:2px}
@media(max-width:575px){.detail-guru-page{padding:12px}.detail-guru-body{padding:18px 16px}.detail-guru-header{padding:22px 15px}.detail-guru-header h4{font-size:20px}.detail-guru-row{gap:10px}.detail-guru-label,.detail-guru-value{font-size:12px}.detail-guru-actions{flex-direction:row;justify-content:space-between;gap:8px}.detail-guru-btn{min-width:0;flex:1;padding:0 8px;font-size:11px}}
</style>

<div class="detail-guru-page">
    <div class="detail-guru-card">
        <div class="detail-guru-header">
            <div class="detail-guru-icon"><i class="fas fa-chalkboard-teacher"></i></div>
            <h4>Detail Guru Pemilih</h4>
            <p>Informasi lengkap guru E-Voting OSIS Nurul</p>
        </div>

        <div class="detail-guru-body">
            <div class="detail-guru-row">
                <span class="detail-guru-label">ID Guru</span>
                <span class="detail-guru-value">#<?= (int) $guru['idguru']; ?></span>
            </div>
            <div class="detail-guru-row">
                <span class="detail-guru-label">Nama Lengkap</span>
                <span class="detail-guru-value"><?= $nama; ?></span>
            </div>
            <div class="detail-guru-row">
                <span class="detail-guru-label">NIP</span>
                <span class="detail-guru-value"><?= $nip; ?></span>
            </div>
            <div class="detail-guru-row">
                <span class="detail-guru-label">Status Memilih</span>
                <span class="detail-guru-value">
                    <span class="detail-guru-badge <?= $sudahMemilih ? 'sudah' : 'belum'; ?>">
                        <?= $sudahMemilih ? 'Sudah Memilih' : 'Belum Memilih'; ?>
                    </span>
                </span>
            </div>

            <div class="detail-guru-actions">
                <a href="index.php?halaman=guru" class="detail-guru-btn detail-guru-back"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>
                <a href="index.php?halaman=editguru&id=<?= (int) $guru['idguru']; ?>" class="detail-guru-btn detail-guru-edit"><i class="fas fa-edit"></i> Edit Data Guru</a>
            </div>
        </div>
    </div>
</div>
