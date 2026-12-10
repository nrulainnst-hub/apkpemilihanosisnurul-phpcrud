
<?php
/* DETAIL KATEGORI - E-VOTING OSIS NURUL */

if (!isset($koneksi)) {
    require_once __DIR__ . '/../../proses/koneksi.php';
}

if (!function_exists('detailKategoriEscape')) {
    function detailKategoriEscape($teks) {
        return htmlspecialchars((string)($teks ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$idKategori = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idKategori || $idKategori < 1) {
    $idKategori = filter_input(INPUT_GET, 'idkategori', FILTER_VALIDATE_INT);
}

$kategori = null;
$daftarKandidat = [];
$errorDatabase = false;

if ($idKategori && $idKategori > 0) {
    $sqlKategori = "SELECT idkategori, namakategori
                    FROM kategori
                    WHERE idkategori = ?
                    LIMIT 1";

    $stmtKategori = mysqli_prepare($koneksi, $sqlKategori);

    if ($stmtKategori) {
        mysqli_stmt_bind_param($stmtKategori, "i", $idKategori);

        if (mysqli_stmt_execute($stmtKategori)) {
            $hasilKategori = mysqli_stmt_get_result($stmtKategori);

            if ($hasilKategori) {
                $kategori = mysqli_fetch_assoc($hasilKategori);
            } else {
                $errorDatabase = true;
            }
        } else {
            $errorDatabase = true;
        }

        mysqli_stmt_close($stmtKategori);
    } else {
        $errorDatabase = true;
    }

    if ($kategori && !$errorDatabase) {
        $sqlKandidat = "SELECT idkandidat, nomorurut, nama, foto
                        FROM kandidat
                        WHERE idkategori = ?
                        ORDER BY nomorurut ASC, nama ASC";

        $stmtKandidat = mysqli_prepare($koneksi, $sqlKandidat);

        if ($stmtKandidat) {
            mysqli_stmt_bind_param($stmtKandidat, "i", $idKategori);

            if (mysqli_stmt_execute($stmtKandidat)) {
                $hasilKandidat = mysqli_stmt_get_result($stmtKandidat);

                if ($hasilKandidat) {
                    while ($baris = mysqli_fetch_assoc($hasilKandidat)) {
                        $daftarKandidat[] = $baris;
                    }
                } else {
                    $errorDatabase = true;
                }
            } else {
                $errorDatabase = true;
            }

            mysqli_stmt_close($stmtKandidat);
        } else {
            $errorDatabase = true;
        }
    }
}
?>

<style>
.detailkategori-page,.detailkategori-page *{box-sizing:border-box}
.detailkategori-page{width:100%;min-height:80vh;padding:30px 3%;background:linear-gradient(180deg,#f2faff 0%,#fff 100%);font-family:"Segoe UI",Arial,sans-serif;color:#334155}
.detailkategori-container{width:100%;max-width:1600px;margin:0 auto}
.detailkategori-back{display:inline-flex;align-items:center;gap:9px;margin-bottom:22px;padding:10px 17px;border:1px solid #b9e3f5;border-radius:30px;background:#fff;color:#0284c7;font-size:12px;font-style:italic;text-decoration:none;box-shadow:0 3px 12px #0284c714;transition:.2s}
.detailkategori-back:hover{background:#eaf8ff;color:#075985;transform:translateY(-1px)}
.detailkategori-heading{margin:0 0 9px;color:#075985;font-size:clamp(26px,3vw,37px);font-weight:650;font-style:italic;line-height:1.3;overflow-wrap:anywhere}
.detailkategori-subtitle{margin:0 0 27px;color:#64748b;font-size:13px;line-height:1.8}
.detailkategori-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,235px),1fr));gap:22px}
.detailkategori-card{overflow:hidden;border:1px solid #d9edfa;border-radius:18px;background:#fff;box-shadow:0 8px 24px #0284c710;transition:transform .2s,box-shadow .2s}
.detailkategori-card:hover{transform:translateY(-4px);box-shadow:0 14px 30px #0284c71c}
.detailkategori-photo,.detailkategori-no-photo{display:flex;width:100%;height:clamp(230px,25vw,320px);align-items:center;justify-content:center;background:linear-gradient(135deg,#e0f5ff,#f0fbff);color:#38a7d5;font-size:52px}
.detailkategori-photo{object-fit:cover;object-position:center}
.detailkategori-content{padding:20px}
.detailkategori-number{display:inline-block;margin-bottom:11px;padding:6px 11px;border-radius:20px;background:#e0f5ff;color:#0277b5;font-size:11px;font-weight:650}
.detailkategori-name{margin:0 0 17px;color:#075985;font-size:19px;font-weight:650;font-style:italic;line-height:1.45;overflow-wrap:anywhere}
.detailkategori-button{display:flex;align-items:center;justify-content:center;gap:9px;width:100%;padding:12px 14px;border-radius:25px;background:linear-gradient(135deg,#0284c7,#22c1d6);color:#fff!important;font-size:12px;text-decoration:none!important;transition:.2s}
.detailkategori-button:hover{filter:brightness(.95);transform:translateY(-1px)}
.detailkategori-empty{padding:clamp(30px,5vw,55px) 20px;border:1px solid #d9edfa;border-radius:18px;background:#fff;text-align:center;box-shadow:0 8px 24px #0284c710}
.detailkategori-empty i{margin-bottom:14px;color:#38a7d5;font-size:43px}
.detailkategori-empty h3{margin:0 0 10px;color:#075985;font-size:22px;font-weight:650;font-style:italic}
.detailkategori-empty p{margin:0;color:#64748b;font-size:13px;line-height:1.8}
.detailkategori-return{display:inline-flex;margin-top:20px;padding:10px 20px;border-radius:25px;background:linear-gradient(135deg,#0284c7,#22c1d6);color:#fff!important;font-size:12px;text-decoration:none!important}
@media(max-width:600px){.detailkategori-page{padding:22px 14px 35px}.detailkategori-grid{grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));gap:16px}.detailkategori-photo,.detailkategori-no-photo{height:250px}.detailkategori-content{padding:16px}.detailkategori-name{font-size:18px}}
</style>

<div class="detailkategori-page">
    <div class="detailkategori-container">

        <a href="index.php?halaman=kategori" class="detailkategori-back">
            <i class="fas fa-arrow-left"></i>
            kembali ke daftar kategori
        </a>

        <?php if ($errorDatabase): ?>

            <div class="detailkategori-empty">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>data gagal dimuat</h3>
                <p>terjadi kendala saat membaca data kategori atau kandidat. silakan coba kembali.</p>
                <a href="index.php?halaman=kategori" class="detailkategori-return">kembali ke kategori</a>
            </div>

        <?php elseif (!$idKategori || !$kategori): ?>

            <div class="detailkategori-empty">
                <i class="fas fa-folder-open"></i>
                <h3>kategori tidak ditemukan</h3>
                <p>silakan kembali dan pilih kategori yang tersedia.</p>
                <a href="index.php?halaman=kategori" class="detailkategori-return">kembali ke kategori</a>
            </div>

        <?php else: ?>

            <h1 class="detailkategori-heading">
                <?= detailKategoriEscape($kategori['namakategori']) ?>
            </h1>

            <p class="detailkategori-subtitle">
                kenali kandidat dalam kategori ini, perhatikan nomor urut, lalu pelajari visi dan misinya sebelum menentukan pilihan.
            </p>

            <?php if (empty($daftarKandidat)): ?>

                <div class="detailkategori-empty">
                    <i class="fas fa-users"></i>
                    <h3>belum ada kandidat</h3>
                    <p>belum ada kandidat yang terdaftar dalam kategori ini.</p>
                    <a href="index.php?halaman=kategori" class="detailkategori-return">kembali ke kategori</a>
                </div>

            <?php else: ?>

                <div class="detailkategori-grid">
                    <?php foreach ($daftarKandidat as $k): ?>
                        <?php
                        $namaFoto = !empty($k['foto']) ? basename($k['foto']) : '';
                        $pathFoto = __DIR__ . '/../../assets/images/kandidat/' . $namaFoto;

                        $fotoKandidat = ($namaFoto !== '' && is_file($pathFoto))
                            ? 'assets/images/kandidat/' . rawurlencode($namaFoto)
                            : '';
                        ?>

                        <article class="detailkategori-card">
                            <?php if ($fotoKandidat !== ''): ?>
                                <img src="<?= detailKategoriEscape($fotoKandidat) ?>"
                                     alt="foto <?= detailKategoriEscape($k['nama']) ?>"
                                     class="detailkategori-photo">
                            <?php else: ?>
                                <div class="detailkategori-no-photo">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>

                            <div class="detailkategori-content">
                                <span class="detailkategori-number">
                                    nomor urut <?= detailKategoriEscape($k['nomorurut']) ?>
                                </span>

                                <h2 class="detailkategori-name">
                                    <?= detailKategoriEscape($k['nama']) ?>
                                </h2>

                                <a href="index.php?halaman=detailkandidat&amp;id=<?= (int)$k['idkandidat'] ?>&amp;asal=kategori"
                                   class="detailkategori-button">
                                    lihat visi dan misi
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>

        <?php endif; ?>

    </div>
</div>
