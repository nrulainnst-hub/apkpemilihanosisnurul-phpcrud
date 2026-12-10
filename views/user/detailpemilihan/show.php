<?php
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}

if (!isset($koneksi) || !$koneksi) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}

$role = strtolower($_SESSION['role'] ?? '');

if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    exit('403 - Anda tidak memiliki hak akses ke halaman ini.');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: index.php?halaman=detailpemilihan');
    exit;
}

$stmt = mysqli_prepare($koneksi, "
    SELECT
        dp.iddetailpemilihan,
        dp.idpemilihan,
        dp.idkandidat,
        p.tanggalpemilihan,
        k.nama AS namakandidat,
        k.nomorurut,
        CASE
            WHEN k.idkategori = 1 THEN 'Ketua'
            WHEN k.idkategori = 2 THEN 'Wakil Ketua'
            ELSE 'Tidak diketahui'
        END AS namakategori
    FROM detailpemilihan dp
    LEFT JOIN pemilihan p ON dp.idpemilihan = p.idpemilihan
    LEFT JOIN kandidat k ON dp.idkandidat = k.idkandidat
    WHERE dp.iddetailpemilihan = ?
    LIMIT 1
");

if (!$stmt) {
    exit('Gagal menyiapkan query detail pemilihan.');
}

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    header('Location: index.php?halaman=detailpemilihan');
    exit;
}

$kategori = $row['namakategori'] ?? 'Tidak diketahui';
$badge = $kategori === 'Wakil Ketua' ? 'show-badge-wakil' : 'show-badge-ketua';
$nama = $row['namakandidat'] ?? 'Kandidat tidak ditemukan';
$waktu = $row['tanggalpemilihan'] ?? '';
?>

<style>
.detail-show-page{padding:20px 24px 28px;color:#343a40;font-family:Arial,Helvetica,sans-serif}
.detail-show-heading{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;margin-bottom:22px}
.detail-show-heading h4{margin:0;color:#000;font-size:23px;font-weight:600}
.detail-show-heading p{margin:7px 0 0;color:#718096;font-size:13px;line-height:1.7}
.detail-show-back{display:inline-block;padding:9px 15px;border:1px solid #d0d5dd;border-radius:6px;color:#475467!important;text-decoration:none!important;font-size:13px;font-weight:600;background:#fff}
.detail-show-back:hover{background:#f8fafc}
.detail-show-card{border:1px solid #e3eaf2;border-radius:10px;background:#fff;box-shadow:0 2px 8px #1e375a08;overflow:hidden}
.detail-show-card-header{padding:16px 20px;border-bottom:1px solid #e9eef5}
.detail-show-card-header h5{margin:0;color:#222;font-size:16px;font-weight:600}
.detail-show-body{padding:24px}
.detail-show-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 24px}
.detail-show-item{min-width:0;padding:16px 0;border-bottom:1px solid #edf1f6}
.detail-show-label{margin-bottom:8px;color:#718096;font-size:12px;font-weight:600}
.detail-show-value{color:#344054;font-size:14px;font-weight:600;line-height:1.7;overflow-wrap:anywhere}
.show-badge{display:inline-block;padding:5px 10px;border-radius:6px;font-size:12px;font-weight:600}
.show-badge-ketua{background:#eff8ff;color:#175cd3}
.show-badge-wakil{background:#ecfdf3;color:#027a48}
@media(max-width:768px){.detail-show-page{padding:16px 12px 24px}.detail-show-heading h4{font-size:20px}.detail-show-body{padding:16px}.detail-show-grid{grid-template-columns:1fr}.detail-show-item{padding:13px 0}}
@media print{.detail-show-page{padding:0}.detail-show-back{display:none}.detail-show-card{box-shadow:none}}
</style>

<div class="detail-show-page">
    <div class="detail-show-heading">
        <div>
            <h4>Detail Transaksi Pemilihan</h4>
            <p>Informasi kandidat pada transaksi voting.</p>
        </div>

        <a href="index.php?halaman=detailpemilihan" class="detail-show-back">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <div class="detail-show-card">
        <div class="detail-show-card-header">
            <h5><i class="fas fa-clipboard-list mr-2" style="color:#2878f0"></i>Informasi Detail Pemilihan</h5>
        </div>

        <div class="detail-show-body">
            <div class="detail-show-grid">
                <div class="detail-show-item">
                    <div class="detail-show-label">ID Detail</div>
                    <div class="detail-show-value">#<?= (int)$row['iddetailpemilihan']; ?></div>
                </div>

                <div class="detail-show-item">
                    <div class="detail-show-label">ID Pemilihan</div>
                    <div class="detail-show-value">#<?= (int)$row['idpemilihan']; ?></div>
                </div>

                <div class="detail-show-item">
                    <div class="detail-show-label">Kategori</div>
                    <div class="detail-show-value">
                        <span class="show-badge <?= $badge; ?>">
                            <?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </div>
                </div>

                <div class="detail-show-item">
                    <div class="detail-show-label">Nomor Urut</div>
                    <div class="detail-show-value">
                        <?= $row['nomorurut'] !== null ? (int)$row['nomorurut'] : '-'; ?>
                    </div>
                </div>

                <div class="detail-show-item">
                    <div class="detail-show-label">Nama Kandidat</div>
                    <div class="detail-show-value">
                        <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                </div>

                <div class="detail-show-item">
                    <div class="detail-show-label">Waktu Voting</div>
                    <div class="detail-show-value">
                        <?= $waktu !== ''
                            ? htmlspecialchars(date('d-m-Y H:i', strtotime($waktu)), ENT_QUOTES, 'UTF-8')
                            : '-'; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
