
<?php
/* DETAIL KANDIDAT - E-VOTING OSIS NURUL */

if (!isset($koneksi)) {
    require_once __DIR__ . '/../../proses/koneksi.php';
}

require_once __DIR__ . '/../../proses/prosesvisimisi.php';

if (!function_exists('detailKandidatEscape')) {
    function detailKandidatEscape($teks) {
        return htmlspecialchars((string)($teks ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$idKandidat = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idKandidat || $idKandidat < 1) {
    $idKandidat = filter_input(INPUT_GET, 'idkandidat', FILTER_VALIDATE_INT);
}

$asalHalaman = $_GET['asal'] ?? 'kandidat';
$urlKembali = ($asalHalaman === 'kategori')
    ? 'index.php?halaman=kategori'
    : 'index.php?halaman=kandidat';

$teksKembali = ($asalHalaman === 'kategori')
    ? 'kembali ke daftar kategori'
    : 'kembali ke daftar kandidat';

$kandidat = null;
$errorDatabase = false;

if ($idKandidat && $idKandidat > 0) {
    $sql = "SELECT k.idkandidat, k.nomorurut, k.nama, k.foto,
                   kat.namakategori
            FROM kandidat k
            LEFT JOIN kategori kat ON kat.idkategori = k.idkategori
            WHERE k.idkandidat = ?
            LIMIT 1";

    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $idKandidat);

        if (mysqli_stmt_execute($stmt)) {
            $hasil = mysqli_stmt_get_result($stmt);
            if ($hasil) {
                $kandidat = mysqli_fetch_assoc($hasil);
            } else {
                $errorDatabase = true;
            }
        } else {
            $errorDatabase = true;
        }

        mysqli_stmt_close($stmt);
    } else {
        $errorDatabase = true;
    }
}

$visiKandidat = '';
$misiKandidat = [];

if ($kandidat) {
    $idDataKandidat = (int)$kandidat['idkandidat'];
    $visiKandidat = $dataVisiMisi[$idDataKandidat]['visi'] ?? '';
    $misiKandidat = $dataVisiMisi[$idDataKandidat]['misi'] ?? [];
}

$fotoUrl = '';

if ($kandidat && !empty($kandidat['foto'])) {
    $namaFoto = basename($kandidat['foto']);
    $pathFoto = __DIR__ . '/../../assets/images/kandidat/' . $namaFoto;

    if (is_file($pathFoto)) {
        $fotoUrl = 'assets/images/kandidat/' . rawurlencode($namaFoto);
    }
}
?>

<style>
.detail-kandidat-page,.detail-kandidat-page *{box-sizing:border-box}
.detail-kandidat-page{width:100%;min-height:80vh;padding:30px 3%;background:linear-gradient(180deg,#f2faff 0%,#fff 100%);color:#334155;font-family:"Segoe UI",Arial,sans-serif}
.detail-kandidat-container{width:100%;max-width:1600px;margin:0 auto}
.detail-kandidat-back{display:inline-flex;align-items:center;gap:9px;margin-bottom:20px;padding:10px 17px;border:1px solid #c8eafa;border-radius:30px;background:#fff;color:#0284c7;font-size:12px;font-style:italic;text-decoration:none;box-shadow:0 4px 14px #0284c710;transition:.2s}
.detail-kandidat-back:hover{background:#eaf8ff;color:#075985;transform:translateY(-1px)}
.detail-kandidat-card{width:100%;padding:clamp(18px,3vw,34px);border:1px solid #d9edfa;border-radius:22px;background:#fff;box-shadow:0 12px 35px #0284c710}
.detail-kandidat-profile{display:grid;grid-template-columns:minmax(230px,30%) minmax(0,1fr);gap:clamp(22px,3vw,40px);align-items:start}
.detail-kandidat-profile>div{min-width:0}
.detail-kandidat-photo,.detail-kandidat-no-photo{width:100%;height:clamp(300px,36vw,480px);border-radius:17px}
.detail-kandidat-photo{display:block;object-fit:cover;object-position:center;background:#e8f6ff}
.detail-kandidat-no-photo{display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#e0f5ff,#f0fbff);color:#38a7d5;font-size:60px}
.detail-kandidat-photo-note{margin:10px 0 0;color:#718096;font-size:11px;text-align:center}
.detail-kandidat-category{display:inline-block;padding:7px 14px;border-radius:25px;background:#e0f5ff;color:#0277b5;font-size:11px;font-weight:600;text-transform:lowercase;letter-spacing:.4px}
.detail-kandidat-name{margin:13px 0 10px;color:#075985;font-size:clamp(26px,3vw,39px);font-weight:650;font-style:italic;line-height:1.3;overflow-wrap:anywhere}
.detail-kandidat-number{display:inline-flex;align-items:center;gap:8px;margin:0 0 23px;padding:9px 13px;border:1px solid #dceffa;border-radius:10px;background:#f7fcff;color:#64748b;font-size:12px}
.detail-kandidat-number strong{color:#0284c7;font-weight:700}
.detail-kandidat-sections{display:grid;grid-template-columns:minmax(0,1fr);gap:15px;width:100%}
.detail-kandidat-section{padding:19px 21px;border:1px solid #dceffa;border-radius:15px;background:#f9fdff}
.detail-kandidat-section h3{display:flex;align-items:center;gap:10px;margin:0 0 10px;color:#0369a1;font-size:17px;font-weight:650;font-style:italic}
.detail-kandidat-section h3 i{color:#089bd3}
.detail-kandidat-section p,.detail-kandidat-section li{margin:0;color:#475569;font-size:13px;line-height:1.9;overflow-wrap:anywhere}
.detail-kandidat-section ol{margin:0;padding-left:22px}
.detail-kandidat-section li{padding-left:4px;margin-bottom:7px}
.detail-kandidat-section li:last-child{margin-bottom:0}
.detail-kandidat-empty{padding:clamp(30px,6vw,60px) 20px;text-align:center}
.detail-kandidat-empty>i{margin-bottom:15px;color:#38a7d5;font-size:45px}
.detail-kandidat-empty h2{margin:0 0 12px;color:#075985;font-size:24px;font-weight:650;font-style:italic}
.detail-kandidat-empty p{max-width:650px;margin:0 auto 22px;color:#64748b;font-size:13px;line-height:1.8}
.detail-kandidat-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 21px;border-radius:30px;background:linear-gradient(135deg,#0284c7,#22c1d6);color:#fff!important;font-size:12px;text-decoration:none!important;transition:.2s}
.detail-kandidat-button:hover{filter:brightness(.95);transform:translateY(-1px)}
@media(min-width:1300px){.detail-kandidat-profile{grid-template-columns:minmax(280px,27%) minmax(0,1fr)}}
@media(max-width:700px){.detail-kandidat-page{padding:22px 14px 35px}.detail-kandidat-card{padding:17px;border-radius:16px}.detail-kandidat-profile{grid-template-columns:minmax(0,1fr);gap:22px}.detail-kandidat-photo,.detail-kandidat-no-photo{height:330px;max-width:100%}.detail-kandidat-name{font-size:26px}.detail-kandidat-section{padding:16px}.detail-kandidat-sections{gap:12px}}
@media(max-width:380px){.detail-kandidat-photo,.detail-kandidat-no-photo{height:270px}.detail-kandidat-card{padding:13px}.detail-kandidat-number{font-size:11px}}
</style>

<div class="detail-kandidat-page">
    <div class="detail-kandidat-container">

        <a href="<?= detailKandidatEscape($urlKembali) ?>" class="detail-kandidat-back">
            <i class="fas fa-arrow-left"></i>
            <?= detailKandidatEscape($teksKembali) ?>
        </a>

        <div class="detail-kandidat-card">

            <?php if (!$idKandidat || $idKandidat < 1): ?>

                <div class="detail-kandidat-empty">
                    <i class="fas fa-link"></i>
                    <h2>tautan kandidat tidak valid</h2>
                    <p>id kandidat tidak ditemukan. silakan kembali dan pilih kandidat yang tersedia.</p>
                    <a href="<?= detailKandidatEscape($urlKembali) ?>" class="detail-kandidat-button">kembali</a>
                </div>

            <?php elseif ($errorDatabase): ?>

                <div class="detail-kandidat-empty">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h2>data gagal dimuat</h2>
                    <p>terjadi kendala saat membaca data kandidat. silakan coba kembali.</p>
                    <a href="<?= detailKandidatEscape($urlKembali) ?>" class="detail-kandidat-button">kembali</a>
                </div>

            <?php elseif (!$kandidat): ?>

                <div class="detail-kandidat-empty">
                    <i class="fas fa-user-slash"></i>
                    <h2>kandidat tidak ditemukan</h2>
                    <p>data kandidat tersebut tidak tersedia atau sudah tidak terdaftar.</p>
                    <a href="<?= detailKandidatEscape($urlKembali) ?>" class="detail-kandidat-button">kembali</a>
                </div>

            <?php else: ?>

                <div class="detail-kandidat-profile">
                    <div>
                        <?php if ($fotoUrl !== ''): ?>
                            <img src="<?= detailKandidatEscape($fotoUrl) ?>"
                                 alt="foto <?= detailKandidatEscape($kandidat['nama']) ?>"
                                 class="detail-kandidat-photo">
                        <?php else: ?>
                            <div class="detail-kandidat-no-photo">
                                <i class="fas fa-user"></i>
                            </div>
                            <p class="detail-kandidat-photo-note">foto kandidat belum tersedia.</p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <span class="detail-kandidat-category">
                            <?= detailKandidatEscape($kandidat['namakategori'] ?: 'kategori kandidat') ?>
                        </span>

                        <h1 class="detail-kandidat-name">
                            <?= detailKandidatEscape($kandidat['nama']) ?>
                        </h1>

                        <p class="detail-kandidat-number">
                            <i class="fas fa-hashtag"></i>
                            nomor urut:
                            <strong><?= (int)$kandidat['nomorurut'] ?></strong>
                        </p>

                        <div class="detail-kandidat-sections">
                            <section class="detail-kandidat-section">
                                <h3><i class="fas fa-bullseye"></i> visi</h3>
                                <p><?= detailKandidatEscape($visiKandidat !== '' ? $visiKandidat : 'visi kandidat belum tersedia.') ?></p>
                            </section>

                            <section class="detail-kandidat-section">
                                <h3><i class="fas fa-list-ul"></i> misi</h3>
                                <?php if (!empty($misiKandidat)): ?>
                                    <ol>
                                        <?php foreach ($misiKandidat as $isiMisi): ?>
                                            <li><?= detailKandidatEscape($isiMisi) ?></li>
                                        <?php endforeach; ?>
                                    </ol>
                                <?php else: ?>
                                    <p>misi kandidat belum tersedia.</p>
                                <?php endif; ?>
                            </section>
                        </div>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>
