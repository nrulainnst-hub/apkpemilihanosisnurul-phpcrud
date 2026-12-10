<?php
if (!isset($koneksi) || !$koneksi) require_once __DIR__ . '/../../../proses/koneksi.php';
if (session_status() === PHP_SESSION_NONE) require_once __DIR__ . '/../../../proses/session.php';

$role = strtolower($_SESSION['role'] ?? '');
if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    echo '<div class="alert alert-danger m-3">Akses ditolak.</div>';
    return;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    echo '<div class="alert alert-warning m-3">ID kategori tidak valid. <a href="index.php?halaman=kategoriadmin">Kembali</a></div>';
    return;
}

$stmt = mysqli_prepare($koneksi, "SELECT idkategori, namakategori FROM kategori WHERE idkategori=? LIMIT 1");
if (!$stmt) {
    echo '<div class="alert alert-danger m-3">Data kategori gagal diproses.</div>';
    return;
}

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$kat = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if (!$kat) {
    echo '<div class="alert alert-warning m-3">Kategori tidak ditemukan. <a href="index.php?halaman=kategoriadmin">Kembali</a></div>';
    return;
}
?>

<style>
.kat-detail-page,.kat-detail-page *{box-sizing:border-box}
.kat-detail-page{width:100%;padding:22px 24px;color:#334155;font:14px Arial,Helvetica,sans-serif}
.kat-detail-card{width:100%;max-width:700px;margin:0 auto;overflow:hidden;border:1px solid #e2e8f0;border-radius:8px;background:#fff;box-shadow:0 3px 12px #0f172a08}
.kat-detail-head{padding:17px 20px;border-bottom:1px solid #e5eaf0;background:#f8fafc}
.kat-detail-head h4{margin:0;color:#334155;font-size:20px;font-weight:700}
.kat-detail-head i{margin-right:8px;color:#0789c9}
.kat-detail-body{padding:22px}
.kat-detail-info{width:100%;margin:0;border:1px solid #e2e8f0;border-radius:6px;border-spacing:0;overflow:hidden;font:14px Arial,Helvetica,sans-serif}
.kat-detail-info th,.kat-detail-info td{padding:13px 15px;border-bottom:1px solid #e8edf3;text-align:left;vertical-align:middle}
.kat-detail-info tr:last-child th,.kat-detail-info tr:last-child td{border-bottom:0}
.kat-detail-info th{width:38%;background:#f8fafc;color:#64748b;font-weight:600}
.kat-detail-info td{color:#334155;font-weight:600;overflow-wrap:anywhere}
.kat-detail-id{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:28px;padding:0 8px;border:1px solid #bae6fd;border-radius:5px;background:#e0f2fe;color:#0369a1}
.kat-detail-name{display:inline-block;padding:5px 9px;border:1px solid #bae6fd;border-radius:5px;background:#f0f9ff;color:#0369a1}
.kat-detail-actions{display:flex;justify-content:flex-end;align-items:center;flex-wrap:wrap;gap:8px;margin-top:20px;padding-top:16px;border-top:1px solid #edf2f7}
.kat-detail-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:35px;padding:8px 12px;border:1px solid transparent;border-radius:5px;font:600 12px Arial,Helvetica,sans-serif;text-decoration:none!important;white-space:nowrap;cursor:pointer}
.kat-detail-back{background:#f1f5f9;border-color:#cbd5e1;color:#475569!important}
.kat-detail-edit{background:#0789c9;border-color:#0789c9;color:#fff!important}
.kat-detail-back:hover{background:#e2e8f0}
.kat-detail-edit:hover{background:#0675ad}
@media(max-width:600px){.kat-detail-page{padding:12px}.kat-detail-body{padding:15px}.kat-detail-info th,.kat-detail-info td{padding:11px 10px}.kat-detail-info th{width:40%}.kat-detail-actions{justify-content:stretch}.kat-detail-btn{flex:1}}
</style>

<div class="kat-detail-page">
    <div class="kat-detail-card">
        <div class="kat-detail-head">
            <h4><i class="fas fa-info-circle"></i>Detail Kategori</h4>
        </div>

        <div class="kat-detail-body">
            <table class="kat-detail-info">
                <tbody>
                    <tr>
                        <th>ID Kategori</th>
                        <td><span class="kat-detail-id"><?= (int)$kat['idkategori']; ?></span></td>
                    </tr>
                    <tr>
                        <th>Nama Kategori</th>
                        <td><span class="kat-detail-name"><?= htmlspecialchars((string)$kat['namakategori'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                    </tr>
                </tbody>
            </table>

            <div class="kat-detail-actions">
                <a href="index.php?halaman=kategoriadmin" class="kat-detail-btn kat-detail-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="index.php?halaman=editkategori&id=<?= (int)$kat['idkategori']; ?>" class="kat-detail-btn kat-detail-edit">
                    <i class="fas fa-edit"></i> Edit Kategori
                </a>
            </div>
        </div>
    </div>
</div>
