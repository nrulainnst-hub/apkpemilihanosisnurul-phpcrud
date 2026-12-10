
<?php
/* HALAMAN DAFTAR KANDIDAT OSIS NURUL */

if (!isset($koneksi)) {
    require_once __DIR__ . '/../../proses/koneksi.php';
}

/* DATA VISI DAN MISI DARI FILE PHP */

require_once __DIR__ . '/../../proses/prosesvisimisi.php';
if (!function_exists('kandidatEscape')) {
    function kandidatEscape($nilai) {
        return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

/* FILTER KATEGORI */
$filterKategori = strtolower(trim((string)($_GET['kategori'] ?? '')));
$judulKategori = 'kandidat';

if (in_array($filterKategori, ['ketua', 'ketua osis'], true)) {
    $filterKategori = 'ketua';
    $judulKategori = 'ketua osis';
} elseif (in_array($filterKategori, ['wakil', 'wakil ketua', 'wakil ketua osis'], true)) {
    $filterKategori = 'wakil';
    $judulKategori = 'wakil ketua osis';
} else {
    $filterKategori = '';
}

$daftarKandidat = [];
$errorDatabase = false;

/* QUERY KANDIDAT TANPA VISI DAN MISI */
$sql = "SELECT k.idkandidat, k.idkategori, k.nomorurut, k.nama,
               k.foto, kat.namakategori
        FROM kandidat k
        LEFT JOIN kategori kat ON k.idkategori = kat.idkategori";

if ($filterKategori === 'ketua') {
    $sql .= " WHERE LOWER(TRIM(kat.namakategori)) = 'ketua'";
} elseif ($filterKategori === 'wakil') {
    $sql .= " WHERE LOWER(TRIM(kat.namakategori)) IN ('wakil', 'wakil ketua')";
}

$sql .= " ORDER BY kat.idkategori ASC, k.nomorurut ASC, k.idkandidat ASC";

$queryKandidat = mysqli_query($koneksi, $sql);

if ($queryKandidat) {
    while ($data = mysqli_fetch_assoc($queryKandidat)) {
        $daftarKandidat[] = $data;
    }
} else {
    $errorDatabase = true;
}
?>

<style>
.kandidat-page,.kandidat-page *{box-sizing:border-box}
.kandidat-page{width:100%;min-height:80vh;padding-bottom:65px;background:linear-gradient(180deg,#f2faff 0%,#fff 65%);color:#475569;font:400 14px/1.8 "Segoe UI",Arial,sans-serif;-webkit-font-smoothing:antialiased}
.kandidat-page h1,.kandidat-page h2,.kandidat-page h3,.kandidat-page p{text-transform:lowercase}
.kandidat-heading{position:relative;overflow:hidden;padding:60px 20px 38px;background:radial-gradient(ellipse at top right,rgba(34,211,238,.12),transparent 45%);text-align:center}
.kandidat-heading h1{margin:0;color:#173b55;font:italic 600 clamp(30px,4.3vw,46px)/1.3 Georgia,"Times New Roman",serif;letter-spacing:-.5px}
.kandidat-heading h1 em{color:#079bd3;font-weight:600}
.kandidat-heading p{max-width:720px;margin:13px auto 0;color:#718096;font-size:13px;line-height:1.8}
.kandidat-heading:after{display:block;width:65px;height:4px;margin:22px auto 0;border-radius:10px;background:linear-gradient(90deg,#0284c7,#22d3ee);content:""}
.kandidat-container{width:92%;max-width:1250px;margin:0 auto}
.kandidat-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));align-items:stretch;gap:25px}
.kandidat-card{display:flex;min-width:0;flex-direction:column;overflow:hidden;border:1px solid #deebf2;border-radius:18px;background:#fff;box-shadow:0 7px 24px rgba(15,65,90,.055);transition:transform .25s,box-shadow .25s}
.kandidat-card:hover{transform:translateY(-5px);box-shadow:0 15px 32px rgba(2,132,199,.13)}
.kandidat-card-accent{height:5px;flex-shrink:0;background:linear-gradient(90deg,#0369a1,#06b6d4,#67e8f9)}
.kandidat-foto{position:relative;display:flex;height:280px;align-items:center;justify-content:center;overflow:hidden;background:linear-gradient(135deg,#e0f5ff,#f0fbff)}
.kandidat-foto img{display:block;width:100%;height:100%;object-fit:cover;object-position:center;transition:transform .4s}
.kandidat-card:hover .kandidat-foto img{transform:scale(1.035)}
.kandidat-placeholder{color:#38a6d5;font-size:60px}
.kandidat-nomor{position:absolute;top:14px;left:14px;padding:6px 13px;border:1px solid rgba(255,255,255,.8);border-radius:30px;background:rgba(255,255,255,.94);color:#0277b5;font-size:11px;font-weight:600;box-shadow:0 3px 10px rgba(0,0,0,.07)}
.kandidat-info{display:flex;flex:1;flex-direction:column;align-items:stretch;padding:23px}
.kandidat-kategori{align-self:flex-start;display:inline-block;margin-bottom:12px;padding:6px 12px;border-radius:30px;background:#e5f7ff;color:#0277b5;font-size:11px;font-weight:500;text-transform:lowercase}
.kandidat-info h3{margin:0 0 12px;color:#173b55;font:italic 600 21px/1.5 Georgia,"Times New Roman",serif;overflow-wrap:anywhere}
.kandidat-visi{display:-webkit-box;min-height:48px;margin:0 0 22px;overflow:hidden;color:#718096;font-size:13px;line-height:1.8;overflow-wrap:anywhere;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.kandidat-visi strong{color:#28617c;font-weight:600}
.kandidat-detail-btn{display:block;width:100%;margin-top:auto;padding:11px 15px;border:1px solid #079bd3;border-radius:30px;background:#fff;color:#0284c7!important;text-align:center;font-size:12px;text-decoration:none!important;transition:all .2s}
.kandidat-detail-btn:hover{border-color:transparent;background:linear-gradient(100deg,#0284c7,#22c1d6);color:#fff!important}
.kandidat-detail-btn i{margin-left:7px}
.kandidat-pesan{grid-column:1/-1;padding:48px 22px;border:1px solid #dceffa;border-radius:18px;background:#fff;text-align:center;box-shadow:0 7px 24px rgba(2,132,199,.05)}
.kandidat-pesan>i{margin-bottom:17px;color:#38a6d5;font-size:43px}
.kandidat-pesan h3{margin:0 0 10px;color:#174c6b;font:italic 600 24px Georgia,"Times New Roman",serif}
.kandidat-pesan p{margin:0;color:#718096;font-size:13px}
.kandidat-pesan a{display:inline-block;margin-top:18px;padding:9px 18px;border-radius:25px;background:linear-gradient(100deg,#0284c7,#22c1d6);color:#fff;text-decoration:none;font-size:12px}
.kandidat-footer-note{margin:38px auto 0;padding:18px 22px;border:1px solid #dceffa;border-radius:13px;background:rgba(240,249,255,.7);color:#718096;text-align:center;font-size:12px}
@media(max-width:950px){.kandidat-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}.kandidat-foto{height:250px}}
@media(max-width:600px){.kandidat-heading{padding:42px 18px 30px}.kandidat-container{width:90%}.kandidat-grid{grid-template-columns:minmax(0,1fr);gap:22px}.kandidat-foto{height:285px}.kandidat-info{padding:20px}.kandidat-footer-note{margin-top:25px}}
</style>

<div class="kandidat-page">
    <section class="kandidat-heading">
        <h1>daftar <em><?= kandidatEscape($judulKategori) ?></em></h1>
        <p>
            <?= $filterKategori === 'ketua'
                ? 'kenali kandidat ketua osis, pelajari visi dan misinya, lalu tentukan pilihanmu.'
                : ($filterKategori === 'wakil'
                    ? 'kenali kandidat wakil ketua osis, pelajari visi dan misinya, lalu tentukan pilihanmu.'
                    : 'setiap pilihan memiliki arti. kenali kandidat dan tentukan pilihan untuk masa depan sekolah.') ?>
        </p>
    </section>

    <main class="kandidat-container">
        <div class="kandidat-grid">

            <?php if ($errorDatabase): ?>
                <div class="kandidat-pesan">
                    <i class="fas fa-exclamation-circle"></i>
                    <h3>data kandidat belum dapat dimuat</h3>
                    <p>periksa koneksi database serta tabel kandidat dan kategori.</p>
                </div>

            <?php elseif (empty($daftarKandidat)): ?>
                <div class="kandidat-pesan">
                    <i class="fas fa-users"></i>
                    <h3>kandidat belum tersedia</h3>
                    <p>
                        <?= $filterKategori !== ''
                            ? 'belum ada kandidat yang terdaftar dalam kategori ini.'
                            : 'belum ada kandidat yang terdaftar saat ini.' ?>
                    </p>
                    <a href="index.php?halaman=kategori">lihat kategori</a>
                </div>

            <?php else: ?>

                <?php foreach ($daftarKandidat as $kandidat): ?>
                    <?php
                    $idKandidat = (int)$kandidat['idkandidat'];

                    $namaFoto = basename((string)($kandidat['foto'] ?? ''));
                    $pathFoto = __DIR__ . '/../../assets/images/kandidat/' . $namaFoto;
                    $urlFoto = 'assets/images/kandidat/' . rawurlencode($namaFoto);
                    $fotoTersedia = $namaFoto !== '' && is_file($pathFoto);

                    $namaKategori = trim((string)($kandidat['namakategori'] ?? ''));
                    if ($namaKategori === '') {
                        $namaKategori = 'kategori belum ditentukan';
                    }

                    /* VISI DIAMBIL DARI FILE PHP BERDASARKAN ID KANDIDAT */
                    $visi = trim((string)($dataVisiMisi[$idKandidat]['visi'] ?? ''));
                    if ($visi === '') {
                        $visi = 'visi kandidat belum tersedia.';
                    }

                    $urlDetail = 'index.php?halaman=detailkandidat&id=' . $idKandidat;

                    if ($filterKategori !== '') {
                        $urlDetail .= '&asal=kategori';
                    }
                    ?>

                    <article class="kandidat-card">
                        <div class="kandidat-card-accent"></div>

                        <div class="kandidat-foto">
                            <?php if ($fotoTersedia): ?>
                                <img src="<?= kandidatEscape($urlFoto) ?>"
                                     alt="foto <?= kandidatEscape($kandidat['nama']) ?>"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="kandidat-placeholder">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                            <?php endif; ?>

                            <span class="kandidat-nomor">
                                nomor <?= (int)$kandidat['nomorurut'] ?>
                            </span>
                        </div>

                        <div class="kandidat-info">
                            <span class="kandidat-kategori">
                                <?= kandidatEscape($namaKategori) ?>
                            </span>

                            <h3><?= kandidatEscape($kandidat['nama']) ?></h3>

                            <div class="kandidat-visi">
                                <strong>visi: </strong><?= kandidatEscape($visi) ?>
                            </div>

                            <a class="kandidat-detail-btn" href="<?= kandidatEscape($urlDetail) ?>">
                                lihat visi dan misi <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <?php if (!$errorDatabase && !empty($daftarKandidat)): ?>
            <div class="kandidat-footer-note">
                <i class="fas fa-info-circle"></i>
                pelajari visi dan misi setiap kandidat sebelum menentukan pilihanmu.
            </div>
        <?php endif; ?>
    </main>
</div>
