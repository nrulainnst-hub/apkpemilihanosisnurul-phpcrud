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

if (!function_exists('escapeDetailPemilihan')) {
    function escapeDetailPemilihan($nilai) {
        return htmlspecialchars((string) ($nilai ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('formatDetailPemilihan')) {
    function formatDetailPemilihan($waktu) {
        if (empty($waktu) || $waktu === '0000-00-00 00:00:00') {
            return '-';
        }

        try {
            return (new DateTimeImmutable($waktu, new DateTimeZone('Asia/Jakarta')))
                ->format('d-m-Y H:i:s');
        } catch (Exception $e) {
            return $waktu;
        }
    }
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    echo '<div class="alert alert-warning m-3">ID pemilihan tidak valid. <a href="index.php?halaman=pemilihan">Kembali</a></div>';
    return;
}

/* Ambil data pemilihan berdasarkan ID pemilihan */
$sql = "
    SELECT
        p.idpemilihan,
        p.iduser,
        p.idsiswa,
        p.idguru,
        p.tanggalpemilihan,
        u.namauser,
        s.namasiswa,
        g.namaguru
    FROM pemilihan p
    LEFT JOIN user u ON p.iduser = u.iduser
    LEFT JOIN siswa s ON p.idsiswa = s.idsiswa
    LEFT JOIN guru g ON p.idguru = g.idguru
    WHERE p.idpemilihan = ?
    LIMIT 1
";

$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    echo '<div class="alert alert-danger m-3">Data pemilihan gagal diproses.</div>';
    return;
}

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pemilihan = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$pemilihan) {
    echo '<div class="alert alert-warning m-3">Data pemilihan tidak ditemukan. <a href="index.php?halaman=pemilihan">Kembali</a></div>';
    return;
}

/* Tentukan identitas pemilih */
if (!empty($pemilihan['idsiswa'])) {
    $namaPemilih = $pemilihan['namasiswa'] ?: 'Nama siswa tidak ditemukan';
    $jenisPemilih = 'Siswa';
} elseif (!empty($pemilihan['idguru'])) {
    $namaPemilih = $pemilihan['namaguru'] ?: 'Nama guru tidak ditemukan';
    $jenisPemilih = 'Guru';
} elseif (!empty($pemilihan['iduser'])) {
    $namaPemilih = $pemilihan['namauser'] ?: 'Nama user tidak ditemukan';
    $jenisPemilih = 'User';
} else {
    $namaPemilih = 'Pemilih tidak ditemukan';
    $jenisPemilih = 'Tidak diketahui';
}

/* Ambil semua kandidat yang terhubung ke pemilihan ini */
$sqlKandidat = "
    SELECT
        dp.iddetailpemilihan,
        dp.idkandidat,
        k.nomorurut,
        k.nama,
        k.foto,
        kt.namakategori
    FROM detailpemilihan dp
    LEFT JOIN kandidat k ON dp.idkandidat = k.idkandidat
    LEFT JOIN kategori kt ON k.idkategori = kt.idkategori
    WHERE dp.idpemilihan = ?
    ORDER BY k.idkategori ASC, k.nomorurut ASC
";

$stmtKandidat = mysqli_prepare($koneksi, $sqlKandidat);

if (!$stmtKandidat) {
    echo '<div class="alert alert-danger m-3">Data kandidat gagal diproses.</div>';
    return;
}

mysqli_stmt_bind_param($stmtKandidat, 'i', $id);
mysqli_stmt_execute($stmtKandidat);
$resultKandidat = mysqli_stmt_get_result($stmtKandidat);

$daftarKandidat = [];

while ($row = mysqli_fetch_assoc($resultKandidat)) {
    $daftarKandidat[] = $row;
}

mysqli_stmt_close($stmtKandidat);

$waktuVote = formatDetailPemilihan($pemilihan['tanggalpemilihan']);
?>

<style>
.detail-pemilihan-page,.detail-pemilihan-page *{box-sizing:border-box}
.detail-pemilihan-page{width:100%;padding:22px 20px;font:14px Arial,Helvetica,sans-serif;color:#334155}
.detail-pemilihan-card{width:100%;max-width:1000px;margin:0 auto;overflow:hidden;border:1px solid #e2e8f0;border-radius:10px;background:#fff;box-shadow:0 3px 12px #0f172a0a}
.detail-pemilihan-header{padding:22px 20px;text-align:center;color:#fff;background:linear-gradient(120deg,#0284c7,#06b6d4)}
.detail-pemilihan-icon{display:flex;align-items:center;justify-content:center;width:46px;height:46px;margin:0 auto 10px;border:1px solid #ffffff50;border-radius:8px;background:#ffffff20;font-size:20px}
.detail-pemilihan-header h4{margin:0 0 7px;font-size:21px;font-weight:700}
.detail-pemilihan-header p{margin:0;color:#e0f2fe;font-size:13px;line-height:1.6}
.detail-pemilihan-body{padding:22px}
.detail-pemilihan-info{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-bottom:22px}
.detail-pemilihan-info-item{min-width:0;padding:15px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fbff}
.detail-pemilihan-label{display:block;margin-bottom:7px;color:#64748b;font-size:12px;font-weight:600}
.detail-pemilihan-value{display:block;color:#1e293b;font-size:14px;font-weight:700;line-height:1.6;overflow-wrap:anywhere}
.detail-pemilihan-section-title{margin:0 0 13px;color:#334155;font-size:15px;font-weight:700}
.detail-pemilihan-candidates{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.detail-pemilihan-candidate{display:flex;align-items:center;gap:14px;min-width:0;padding:15px;border:1px solid #e2e8f0;border-radius:8px;background:#fff}
.detail-pemilihan-photo,.detail-pemilihan-no-photo{display:flex;align-items:center;justify-content:center;flex:0 0 76px;width:76px;height:94px;border:1px solid #e2e8f0;border-radius:6px;background:#f8fafc}
.detail-pemilihan-photo{object-fit:cover;object-position:center top}
.detail-pemilihan-no-photo{color:#94a3b8;font-size:25px}
.detail-pemilihan-candidate-info{min-width:0}
.detail-pemilihan-badge{display:inline-block;margin-bottom:7px;padding:5px 8px;border-radius:5px;background:#e0f2fe;color:#0369a1;font-size:10px;font-weight:700}
.detail-pemilihan-candidate-name{margin:0 0 6px;color:#1e293b;font-size:14px;font-weight:700;line-height:1.5;overflow-wrap:anywhere}
.detail-pemilihan-number{margin:0;color:#64748b;font-size:12px}
.detail-pemilihan-empty{padding:18px;border:1px dashed #cbd5e1;border-radius:8px;background:#f8fafc;color:#64748b;text-align:center;line-height:1.7}
.detail-pemilihan-footer{display:flex;justify-content:flex-end;margin-top:22px;padding-top:17px;border-top:1px solid #e2e8f0}
.detail-pemilihan-back{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:38px;padding:9px 16px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#475569!important;font:600 13px Arial,sans-serif;text-decoration:none!important}
.detail-pemilihan-back:hover{background:#f1f5f9}
@media(max-width:650px){.detail-pemilihan-page{padding:12px}.detail-pemilihan-body{padding:14px}.detail-pemilihan-info,.detail-pemilihan-candidates{grid-template-columns:1fr}.detail-pemilihan-header h4{font-size:19px}.detail-pemilihan-candidate{padding:12px}}
</style>

<div class="detail-pemilihan-page">
    <div class="detail-pemilihan-card">
        <div class="detail-pemilihan-header">
            <div class="detail-pemilihan-icon"><i class="fas fa-clipboard-check"></i></div>
            <h4>Detail Pemilihan</h4>
            <p>Informasi lengkap riwayat pemilihan E-Voting OSIS Nurul.</p>
        </div>

        <div class="detail-pemilihan-body">
            <div class="detail-pemilihan-info">
                <div class="detail-pemilihan-info-item">
                    <span class="detail-pemilihan-label">ID Pemilihan</span>
                    <span class="detail-pemilihan-value">#<?= (int) $pemilihan['idpemilihan']; ?></span>
                </div>
                <div class="detail-pemilihan-info-item">
                    <span class="detail-pemilihan-label">Nama Pemilih</span>
                    <span class="detail-pemilihan-value"><?= escapeDetailPemilihan($namaPemilih); ?></span>
                </div>
                <div class="detail-pemilihan-info-item">
                    <span class="detail-pemilihan-label">Jenis Pemilih</span>
                    <span class="detail-pemilihan-value"><?= escapeDetailPemilihan($jenisPemilih); ?></span>
                </div>
                <div class="detail-pemilihan-info-item">
                    <span class="detail-pemilihan-label">Waktu Vote (WIB)</span>
                    <span class="detail-pemilihan-value"><?= escapeDetailPemilihan($waktuVote); ?></span>
                </div>
            </div>

            <h5 class="detail-pemilihan-section-title">Kandidat yang Dipilih</h5>

            <?php if (!empty($daftarKandidat)): ?>
                <div class="detail-pemilihan-candidates">
                    <?php foreach ($daftarKandidat as $kandidat): ?>
                        <?php
                        $namaKategori = $kandidat['namakategori'] ?? 'Kategori tidak tersedia';
                        $namaKandidat = $kandidat['nama'] ?? 'Kandidat tidak ditemukan';
                        $nomorUrut = $kandidat['nomorurut'] ?? null;
                        $namaFoto = basename((string) ($kandidat['foto'] ?? ''));
                        $pathFoto = __DIR__ . '/../../../assets/images/kandidat/' . $namaFoto;
                        $urlFoto = 'assets/images/kandidat/' . rawurlencode($namaFoto);
                        ?>
                        <div class="detail-pemilihan-candidate">
                            <?php if ($namaFoto !== '' && is_file($pathFoto)): ?>
                                <img class="detail-pemilihan-photo" src="<?= escapeDetailPemilihan($urlFoto); ?>" alt="Foto kandidat">
                            <?php else: ?>
                                <div class="detail-pemilihan-no-photo"><i class="fas fa-user"></i></div>
                            <?php endif; ?>

                            <div class="detail-pemilihan-candidate-info">
                                <span class="detail-pemilihan-badge"><?= escapeDetailPemilihan($namaKategori); ?></span>
                                <p class="detail-pemilihan-candidate-name"><?= escapeDetailPemilihan($namaKandidat); ?></p>
                                <p class="detail-pemilihan-number">
                                    Nomor urut: <?= $nomorUrut !== null ? (int) $nomorUrut : '-'; ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="detail-pemilihan-empty">
                    Belum ada detail kandidat yang tersimpan untuk pemilihan ini.
                </div>
            <?php endif; ?>

            <div class="detail-pemilihan-footer">
                <a href="index.php?halaman=pemilihan" class="detail-pemilihan-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Data Pemilihan
                </a>
            </div>
        </div>
    </div>
</div>
