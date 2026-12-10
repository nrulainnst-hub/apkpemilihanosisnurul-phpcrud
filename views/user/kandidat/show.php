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
    echo '<div class="alert alert-danger m-3">Akses ditolak. Silakan login sebagai admin atau petugas.</div>';
    return;
}

require_once __DIR__ . '/../../../proses/prosesvisimisi.php';

if (!function_exists('showKandidatEscape')) {
    function showKandidatEscape($nilai) {
        return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    echo '<div class="alert alert-warning m-3">ID kandidat tidak valid. <a href="index.php?halaman=kandidatadmin">Kembali</a></div>';
    return;
}

/* Ambil identitas kandidat dari database, tanpa visi dan misi */
$sql = "SELECT k.idkandidat, k.nomorurut, k.nama, k.foto, ka.namakategori
        FROM kandidat k
        LEFT JOIN kategori ka ON k.idkategori = ka.idkategori
        WHERE k.idkandidat = ?
        LIMIT 1";

$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    echo '<div class="alert alert-danger m-3">Data kandidat gagal diproses.</div>';
    return;
}

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$kandidat = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$kandidat) {
    echo '<div class="alert alert-warning m-3">Data kandidat tidak ditemukan. <a href="index.php?halaman=kandidatadmin">Kembali</a></div>';
    return;
}

/* Cocokkan ID kandidat dengan data visi dan misi */
$visi = $dataVisiMisi[$id]['visi'] ?? 'Visi belum tersedia.';
$misi = $dataVisiMisi[$id]['misi'] ?? [];

$namaFoto = basename((string)($kandidat['foto'] ?? ''));
$pathFoto = __DIR__ . '/../../../assets/images/kandidat/' . $namaFoto;
$urlFoto = 'assets/images/kandidat/' . rawurlencode($namaFoto);
$nama = showKandidatEscape($kandidat['nama']);
$kategori = showKandidatEscape($kandidat['namakategori'] ?? 'Tidak ada kategori');
?>

<style>
.detail-kandidat-page,.detail-kandidat-page *{box-sizing:border-box}
.detail-kandidat-page{width:100%;padding:24px;font:14px Arial,Helvetica,sans-serif;color:#334155}
.detail-kandidat-card{width:100%;max-width:800px;margin:0 auto;overflow:hidden;border:1px solid #e2e8f0;border-radius:8px;background:#fff;box-shadow:0 3px 12px #0f172a08}
.detail-kandidat-header{padding:22px 20px;text-align:center;color:#fff;background:linear-gradient(120deg,#0284c7,#06b6d4)}
.detail-kandidat-icon{display:flex;align-items:center;justify-content:center;width:48px;height:48px;margin:0 auto 10px;border:1px solid #ffffff40;border-radius:6px;background:#ffffff20;font-size:21px}
.detail-kandidat-header h4{margin:0 0 7px;font-size:21px;font-weight:700}
.detail-kandidat-header p{margin:0;color:#e0f2fe;font-size:13px;line-height:1.6}
.detail-kandidat-body{padding:25px 28px}
.detail-kandidat-profil{margin-bottom:23px;text-align:center}
.detail-kandidat-foto,.detail-kandidat-no-foto{display:flex;align-items:center;justify-content:center;width:125px;height:150px;margin:0 auto 13px;border:1px solid #e2e8f0;border-radius:6px;background:#f8fafc}
.detail-kandidat-foto{object-fit:cover;object-position:center top}
.detail-kandidat-no-foto{color:#94a3b8;font-size:35px}
.detail-kandidat-nama{margin:0 0 10px;color:#1e293b;font-size:20px;font-weight:700;overflow-wrap:anywhere}
.detail-kandidat-badge{display:inline-block;padding:6px 11px;border:1px solid #bae6fd;border-radius:5px;background:#e0f2fe;color:#0369a1;font-size:12px;font-weight:700}
.detail-kandidat-table{width:100%;border-collapse:collapse;table-layout:fixed;border:1px solid #e2e8f0;font:14px Arial,Helvetica,sans-serif;color:#334155}
.detail-kandidat-table th,.detail-kandidat-table td{padding:12px 14px;border:1px solid #e2e8f0;font:14px/1.7 Arial,Helvetica,sans-serif;text-align:left;vertical-align:top;overflow-wrap:anywhere}
.detail-kandidat-table th{width:160px;background:#f4f7fb;color:#334155;font-weight:700}
.detail-kandidat-table td{background:#fff;color:#475569;white-space:normal}
.detail-kandidat-table tr:nth-child(even) td{background:#fbfdff}
.detail-kandidat-misi{margin:0;padding-left:22px}
.detail-kandidat-misi li{margin-bottom:8px;padding-left:3px;line-height:1.7}
.detail-kandidat-misi li:last-child{margin-bottom:0}
.detail-kandidat-back-cell{padding:12px 14px!important;background:#f8fafc!important;text-align:right!important}
.detail-kandidat-back{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:125px;min-height:38px;padding:9px 16px;border:1px solid #cbd5e1;border-radius:5px;background:#fff;color:#475569!important;font:600 13px Arial,Helvetica,sans-serif;text-decoration:none!important;white-space:nowrap}
.detail-kandidat-back:hover{border-color:#94a3b8;background:#eef2f7;color:#334155!important}
@media(max-width:600px){.detail-kandidat-page{padding:12px}.detail-kandidat-body{padding:18px 12px}.detail-kandidat-table th,.detail-kandidat-table td{padding:9px;font-size:13px}.detail-kandidat-table th{width:105px}.detail-kandidat-back{width:100%}.detail-kandidat-back-cell{padding:10px!important}}
</style>

<div class="detail-kandidat-page">
    <div class="detail-kandidat-card">
        <div class="detail-kandidat-header">
            <div class="detail-kandidat-icon"><i class="fas fa-id-card"></i></div>
            <h4>Detail Kandidat</h4>
            <p>Informasi lengkap kandidat E-Voting OSIS Nurul.</p>
        </div>

        <div class="detail-kandidat-body">
            <div class="detail-kandidat-profil">
                <?php if ($namaFoto !== '' && is_file($pathFoto)): ?>
                    <img src="<?= showKandidatEscape($urlFoto); ?>" alt="Foto <?= $nama; ?>" class="detail-kandidat-foto">
                <?php else: ?>
                    <div class="detail-kandidat-no-foto"><i class="fas fa-user"></i></div>
                <?php endif; ?>

                <h4 class="detail-kandidat-nama"><?= $nama; ?></h4>
                <span class="detail-kandidat-badge"><?= $kategori; ?></span>
            </div>

            <div class="table-responsive">
                <table class="detail-kandidat-table">
                    <tbody>
                        <tr>
                            <th>Nomor Urut</th>
                            <td><?= (int)$kandidat['nomorurut']; ?></td>
                        </tr>
                        <tr>
                            <th>Nama Kandidat</th>
                            <td><?= $nama; ?></td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td><?= $kategori; ?></td>
                        </tr>
                        <tr>
                            <th>Visi</th>
                            <td><?= nl2br(showKandidatEscape($visi)); ?></td>
                        </tr>
                        <tr>
                            <th>Misi</th>
                            <td>
                                <?php if (is_array($misi) && count($misi) > 0): ?>
                                    <ol class="detail-kandidat-misi">
                                        <?php foreach ($misi as $isiMisi): ?>
                                            <li><?= showKandidatEscape($isiMisi); ?></li>
                                        <?php endforeach; ?>
                                    </ol>
                                <?php else: ?>
                                    Misi belum tersedia.
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="detail-kandidat-back-cell">
                                <a href="index.php?halaman=kandidatadmin" class="detail-kandidat-back"><i class="fas fa-arrow-left"></i> Kembali</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
