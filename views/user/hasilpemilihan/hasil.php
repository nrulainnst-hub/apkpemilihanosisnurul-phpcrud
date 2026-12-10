<?php
/*
|--------------------------------------------------------------------------
| E-VOTING OSIS NURUL
| HALAMAN HASIL PEMILIHAN
|--------------------------------------------------------------------------
*/

if (!isset($koneksi) || !$koneksi) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}

if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}

/* CEK AKSES */
$role = strtolower($_SESSION['role'] ?? '');

if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    echo '<div class="alert alert-danger">Anda tidak memiliki akses ke halaman ini.</div>';
    return;
}

/* FUNGSI HTML AMAN */
if (!function_exists('escapeHasilOSIS')) {
    function escapeHasilOSIS($nilai)
    {
        return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
    }
}

/* TOTAL PEMILIH TERDAFTAR */
$totalSiswa = 0;
$totalGuru = 0;
$totalPemilih = 0;

$querySiswa = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM siswa");
if ($querySiswa) {
    $totalSiswa = (int) mysqli_fetch_assoc($querySiswa)['total'];
}

$queryGuru = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM guru");
if ($queryGuru) {
    $totalGuru = (int) mysqli_fetch_assoc($queryGuru)['total'];
}

$queryTotalPemilih = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total
     FROM pemilihan
     WHERE idsiswa IS NOT NULL OR idguru IS NOT NULL"
);

if ($queryTotalPemilih) {
    $totalPemilih = (int) mysqli_fetch_assoc($queryTotalPemilih)['total'];
}

$totalTerdaftar = $totalSiswa + $totalGuru;
$totalBelumMemilih = max(0, $totalTerdaftar - $totalPemilih);

/* HASIL SUARA KANDIDAT */
$queryHasil = mysqli_query(
    $koneksi,
    "SELECT
        k.idkandidat,
        k.idkategori,
        k.nomorurut,
        k.nama,
        k.foto,
        COALESCE(suara.jumlahsuara, 0) AS jumlahsuara
     FROM kandidat k
     LEFT JOIN (
         SELECT dp.idkandidat, COUNT(*) AS jumlahsuara
         FROM detailpemilihan dp
         INNER JOIN pemilihan p ON p.idpemilihan = dp.idpemilihan
         WHERE p.idsiswa IS NOT NULL OR p.idguru IS NOT NULL
         GROUP BY dp.idkandidat
     ) suara ON suara.idkandidat = k.idkandidat
     WHERE k.idkategori IN (1, 2)
     ORDER BY k.idkategori ASC, k.nomorurut ASC"
);

$hasilKetua = [];
$hasilWakil = [];
$totalSuaraKetua = 0;
$totalSuaraWakil = 0;

if ($queryHasil) {
    while ($data = mysqli_fetch_assoc($queryHasil)) {
        $data['jumlahsuara'] = (int) $data['jumlahsuara'];

        if ((int) $data['idkategori'] === 1) {
            $hasilKetua[] = $data;
            $totalSuaraKetua += $data['jumlahsuara'];
        } elseif ((int) $data['idkategori'] === 2) {
            $hasilWakil[] = $data;
            $totalSuaraWakil += $data['jumlahsuara'];
        }
    }
}

/* FOTO KANDIDAT */
if (!function_exists('fotoHasilKandidat')) {
    function fotoHasilKandidat($foto)
    {
        $namaFile = basename(trim((string) $foto));

        if ($namaFile === '') {
            return null;
        }

        $lokasiFile = __DIR__ . '/../../../assets/images/kandidat/' . $namaFile;

        if (!is_file($lokasiFile)) {
            return null;
        }

        return 'assets/images/kandidat/' . rawurlencode($namaFile);
    }
}

/* BAGIAN HASIL */
$bagianHasil = [
    [
        'judul' => 'Perolehan Suara Ketua OSIS',
        'ikon' => 'fa-user-tie',
        'kategori' => 'Ketua OSIS',
        'data' => $hasilKetua,
        'total' => $totalSuaraKetua
    ],
    [
        'judul' => 'Perolehan Suara Wakil Ketua OSIS',
        'ikon' => 'fa-user-friends',
        'kategori' => 'Wakil Ketua OSIS',
        'data' => $hasilWakil,
        'total' => $totalSuaraWakil
    ]
];
?>

<style>
/* ===== AREA UTAMA ===== */
.hasil-osis{
    display:block;
    width:100%;
    max-width:100%;
    min-width:0;
    margin:0;
    padding:24px 28px 32px;
    box-sizing:border-box;
    font-family:Arial,Helvetica,sans-serif;
    color:#263445;
}
.hasil-osis *{box-sizing:border-box}
.hasil-osis h3,.hasil-osis h4,.hasil-osis h5,
.hasil-osis p,.hasil-osis small{font-family:Arial,Helvetica,sans-serif}

/* ===== HEADER ===== */
.hasil-osis .hasil-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:18px;
    margin:0 0 28px;
}
.hasil-osis .hasil-header h3{
    margin:0;
    color:#1769aa;
    font-size:23px;
    font-weight:700;
    line-height:1.7;
    overflow-wrap:anywhere;
}
.hasil-osis .hasil-header p{
    margin:5px 0 0;
    color:#718096;
    font-size:13px;
    line-height:1.9;
}
.hasil-osis .hasil-btn{
    display:inline-flex;
    justify-content:center;
    align-items:center;
    gap:8px;
    padding:11px 17px;
    border:0;
    border-radius:8px;
    background:#1677c8;
    color:#fff;
    font-size:13px;
    line-height:1.6;
    cursor:pointer;
}
.hasil-osis .hasil-btn:hover{background:#105f9f;color:#fff}

/* ===== STATISTIK ===== */
.hasil-osis .hasil-statistik{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:20px;
    width:100%;
    margin:0 0 36px;
}
.hasil-osis .hasil-stat{
    min-width:0;
    padding:22px;
    background:#fff;
    border:1px solid #e3edf6;
    border-radius:12px;
    box-shadow:0 3px 12px rgba(20,60,100,.05);
}
.hasil-osis .hasil-stat small{
    display:block;
    color:#718096;
    font-size:13px;
    line-height:1.9;
    overflow-wrap:anywhere;
}
.hasil-osis .hasil-stat h3{
    margin:12px 0 0;
    color:#1769aa;
    font-size:28px;
    font-weight:700;
    line-height:1.5;
}

/* ===== BAGIAN KATEGORI ===== */
.hasil-osis .hasil-bagian{
    display:block;
    width:100%;
    min-width:0;
    margin:0 0 36px;
}
.hasil-osis .hasil-bagian-title{
    display:flex;
    align-items:flex-start;
    gap:10px;
    margin:0 0 20px;
    color:#1769aa;
    font-size:19px;
    font-weight:700;
    line-height:1.8;
    white-space:normal;
    overflow-wrap:anywhere;
}

/* ===== GRID KANDIDAT ===== */
.hasil-osis .hasil-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    align-items:stretch;
    gap:20px;
    width:100%;
    min-width:0;
}
.hasil-osis .hasil-kandidat{
    width:100%;
    min-width:0;
    padding:22px;
    overflow:hidden;
    background:#fff;
    border:1px solid #e3edf6;
    border-radius:12px;
    box-shadow:0 3px 12px rgba(20,60,100,.05);
}

/* ===== FOTO DAN IDENTITAS ===== */
.hasil-osis .hasil-kandidat-top{
    display:flex;
    align-items:center;
    gap:15px;
    width:100%;
    min-width:0;
    margin:0 0 22px;
}
.hasil-osis .hasil-foto{
    display:flex;
    align-items:center;
    justify-content:center;
    width:78px;
    height:94px;
    flex:0 0 78px;
    object-fit:cover;
    background:#edf5fc;
    border:1px solid #e2eaf3;
    border-radius:9px;
    color:#8ba1b5;
}
.hasil-osis .hasil-identitas,
.hasil-osis .hasil-kandidat-top>div:not(.hasil-foto){
    flex:1;
    min-width:0;
}
.hasil-osis .hasil-nomor{
    color:#1677c8;
    font-size:12px;
    font-weight:700;
    line-height:1.9;
    overflow-wrap:anywhere;
}
.hasil-osis .hasil-nama{
    margin:7px 0;
    color:#263445;
    font-size:16px;
    font-weight:700;
    line-height:1.8;
    overflow-wrap:anywhere;
    word-break:normal;
}
.hasil-osis .hasil-label{
    color:#718096;
    font-size:13px;
    line-height:1.9;
    overflow-wrap:anywhere;
}

/* ===== SUARA DAN PROGRES ===== */
.hasil-osis .hasil-suara{
    margin-top:8px;
    color:#1769aa;
    font-size:28px;
    font-weight:700;
    line-height:1.7;
    overflow-wrap:anywhere;
}
.hasil-osis .hasil-progress{
    width:100%;
    height:10px;
    margin-top:14px;
    overflow:hidden;
    background:#e9f1f8;
    border-radius:20px;
}
.hasil-osis .hasil-progress span{
    display:block;
    height:100%;
    max-width:100%;
    background:linear-gradient(90deg,#1677c8,#38bdf8);
    border-radius:20px;
}

/* ===== PESAN KOSONG DAN CATATAN ===== */
.hasil-osis .hasil-kosong{
    grid-column:1/-1;
    padding:28px 20px;
    color:#718096;
    text-align:center;
    font-size:13px;
    line-height:2;
    background:#fff;
    border:1px dashed #cbd9e8;
    border-radius:10px;
}
.hasil-osis .hasil-catatan{
    width:100%;
    margin-top:10px;
    padding:18px 20px;
    color:#285b80;
    font-size:13px;
    line-height:2;
    white-space:normal;
    overflow-wrap:anywhere;
    background:#eef7ff;
    border:1px solid #cfe7fb;
    border-radius:10px;
}

/* ===== KONTEN ADMINLTE ===== */
.content-wrapper,
.content-wrapper>.content,
.content-wrapper>.content>.container-fluid{
    min-width:0;
    max-width:100%;
}
.content-wrapper>.content{
    padding:20px 15px !important;
}
.content-wrapper>.content>.container-fluid{
    padding-left:10px !important;
    padding-right:10px !important;
}

/* ===== TABLET / LAYAR SEDANG ===== */
@media(max-width:1100px){
    .hasil-osis{padding:20px}
    .hasil-osis .hasil-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:16px;
    }
    .hasil-osis .hasil-statistik{gap:14px}
    .hasil-osis .hasil-stat,
    .hasil-osis .hasil-kandidat{padding:17px}
}

/* ===== HP ===== */
@media(max-width:650px){
    .hasil-osis{padding:14px 10px 22px}
    .hasil-osis .hasil-header{align-items:flex-start}
    .hasil-osis .hasil-header h3{font-size:20px}
    .hasil-osis .hasil-statistik{grid-template-columns:minmax(0,1fr);gap:12px}
    .hasil-osis .hasil-grid{grid-template-columns:minmax(0,1fr);gap:14px}
    .hasil-osis .hasil-stat,
    .hasil-osis .hasil-kandidat{padding:17px}
    .hasil-osis .hasil-bagian-title{font-size:17px}
}

/* ===== CETAK ===== */
@media print{
    @page{size:auto;margin:12mm}
    body *{visibility:hidden!important}
    .hasil-osis,.hasil-osis *{visibility:visible!important}
    .hasil-osis{
        position:absolute!important;
        top:0!important;
        left:0!important;
        width:100%!important;
        max-width:none!important;
        margin:0!important;
        padding:0!important;
        background:#fff!important;
    }
    .main-sidebar,.main-header,.main-footer,.content-header,
    .hasil-btn,nav,aside,footer{display:none!important}
    .hasil-osis .hasil-stat,
    .hasil-osis .hasil-kandidat{box-shadow:none!important;break-inside:avoid}
    .hasil-osis .hasil-statistik{grid-template-columns:repeat(3,minmax(0,1fr))!important}
    .hasil-osis .hasil-grid{grid-template-columns:repeat(3,minmax(0,1fr))!important}
}
</style>

<div class="container-fluid hasil-osis">

    <div class="hasil-header">
        <div>
            <h3><i class="fas fa-chart-bar"></i> Hasil Pemilihan OSIS</h3>
            <p>Rekapitulasi perolehan suara Ketua dan Wakil Ketua OSIS.</p>
        </div>

        <button type="button" class="hasil-btn" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak Hasil
        </button>
    </div>

    <div class="hasil-statistik">
        <div class="hasil-stat">
            <small><i class="fas fa-users"></i> Total Pemilih Terdaftar</small>
            <h3><?= number_format($totalTerdaftar, 0, ',', '.'); ?></h3>
        </div>

        <div class="hasil-stat">
            <small><i class="fas fa-check-circle"></i> Transaksi Pemilihan</small>
            <h3><?= number_format($totalPemilih, 0, ',', '.'); ?></h3>
        </div>

        <div class="hasil-stat">
            <small><i class="fas fa-user-clock"></i> Belum Memilih</small>
            <h3><?= number_format($totalBelumMemilih, 0, ',', '.'); ?></h3>
        </div>
    </div>

    <?php foreach ($bagianHasil as $bagian): ?>
        <section class="hasil-bagian">

            <h4 class="hasil-bagian-title">
                <i class="fas <?= escapeHasilOSIS($bagian['ikon']); ?>"></i>
                <?= escapeHasilOSIS($bagian['judul']); ?>
            </h4>

            <div class="hasil-grid">
                <?php if (empty($bagian['data'])): ?>

                    <div class="hasil-kosong">
                        <i class="fas fa-info-circle"></i>
                        Belum ada data kandidat untuk kategori ini.
                    </div>

                <?php else: ?>

                    <?php foreach ($bagian['data'] as $kandidat): ?>
                        <?php
                        $suara = (int) $kandidat['jumlahsuara'];
                        $totalSuara = (int) $bagian['total'];
                        $persentase = $totalSuara > 0
                            ? ($suara / $totalSuara) * 100
                            : 0;
                        $urlFoto = fotoHasilKandidat($kandidat['foto'] ?? '');
                        ?>

                        <div class="hasil-kandidat">

                            <div class="hasil-kandidat-top">

                                <?php if ($urlFoto !== null): ?>
                                    <img
                                        class="hasil-foto"
                                        src="<?= escapeHasilOSIS($urlFoto); ?>"
                                        alt="Foto kandidat"
                                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                    >
                                    <div class="hasil-foto" style="display:none">
                                        <i class="fas fa-user fa-2x"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="hasil-foto">
                                        <i class="fas fa-user fa-2x"></i>
                                    </div>
                                <?php endif; ?>

                                <div class="hasil-identitas">
                                    <div class="hasil-nomor">
                                        NOMOR URUT <?= (int) $kandidat['nomorurut']; ?>
                                    </div>

                                    <div class="hasil-nama">
                                        <?= escapeHasilOSIS($kandidat['nama']); ?>
                                    </div>

                                    <div class="hasil-label">
                                        <?= escapeHasilOSIS($bagian['kategori']); ?>
                                    </div>
                                </div>

                            </div>

                            <div class="hasil-suara">
                                <?= number_format($suara, 0, ',', '.'); ?>
                            </div>

                            <div class="hasil-label">
                                suara (<?= number_format($persentase, 1, ',', '.'); ?>%)
                            </div>

                            <div class="hasil-progress">
                                <span style="width:<?= number_format(min(100, $persentase), 2, '.', ''); ?>%"></span>
                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>
            </div>
        </section>
    <?php endforeach; ?>

    <div class="hasil-catatan">
        <i class="fas fa-info-circle"></i>
        Persentase dihitung berdasarkan jumlah suara kandidat pada kategori masing-masing.
        Setiap transaksi pemilihan menyimpan pilihan kandidat melalui tabel
        <strong>detailpemilihan</strong> yang terhubung dengan tabel
        <strong>pemilihan</strong>.
    </div>

</div>
