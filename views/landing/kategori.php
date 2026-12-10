
<?php
/* HALAMAN KATEGORI - E-VOTING OSIS NURUL */

if (!isset($koneksi)) {
    require_once __DIR__ . '/../../proses/koneksi.php';
}

if (!function_exists('kategoriEscape')) {
    function kategoriEscape($nilai) {
        return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$kategoriData = [];
$errorKategori = false;

$sqlKategori = "SELECT kat.idkategori, kat.namakategori,
                COUNT(k.idkandidat) AS jumlahkandidat
                FROM kategori kat
                LEFT JOIN kandidat k ON k.idkategori = kat.idkategori
                GROUP BY kat.idkategori, kat.namakategori
                ORDER BY kat.idkategori ASC";

$queryKategori = mysqli_query($koneksi, $sqlKategori);

if ($queryKategori) {
    while ($baris = mysqli_fetch_assoc($queryKategori)) {
        $kategoriData[] = $baris;
    }
} else {
    $errorKategori = true;
}
?>

<style>
.kategori-page,.kategori-page *{box-sizing:border-box}
.kategori-page{width:100%;min-height:80vh;padding-bottom:65px;background:linear-gradient(180deg,#f2faff 0%,#fff 70%);color:#475569;font:400 14px/1.8 "Segoe UI",Arial,sans-serif;-webkit-font-smoothing:antialiased}
.kategori-page h1,.kategori-page h2,.kategori-page h3,.kategori-page p{text-transform:lowercase}
.kategori-heading{padding:65px 20px 42px;background:radial-gradient(ellipse at top right,rgba(34,211,238,.12),transparent 45%);text-align:center}
.kategori-heading h1{margin:0;color:#173b55;font:italic 600 clamp(31px,4vw,46px)/1.3 Georgia,"Times New Roman",serif;letter-spacing:-.5px}
.kategori-heading h1 em{color:#079bd3;font-weight:600}
.kategori-heading p{max-width:680px;margin:14px auto 0;color:#718096;font-size:13px;line-height:1.9}
.kategori-heading:after{display:block;width:65px;height:4px;margin:23px auto 0;border-radius:10px;background:linear-gradient(90deg,#0284c7,#22d3ee);content:""}
.kategori-container{width:92%;max-width:1150px;margin:0 auto}
.kategori-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:27px}
.kategori-card{position:relative;display:flex;min-width:0;flex-direction:column;overflow:hidden;border:1px solid #d9edfa;border-radius:20px;background:#fff;box-shadow:0 8px 28px rgba(15,65,90,.06);transition:transform .25s,box-shadow .25s}
.kategori-card:hover{transform:translateY(-5px);box-shadow:0 16px 34px rgba(2,132,199,.13)}
.kategori-accent{height:5px;background:linear-gradient(90deg,#0369a1,#06b6d4,#67e8f9)}
.kategori-card-content{display:flex;flex:1;flex-direction:column;align-items:center;padding:35px 27px;text-align:center}
.kategori-icon{display:flex;width:90px;height:90px;align-items:center;justify-content:center;margin-bottom:21px;border:1px solid #cceefa;border-radius:25px;background:linear-gradient(135deg,#e0f5ff,#f0fbff);color:#0284c7;font-size:36px;box-shadow:0 7px 18px #0284c710}
.kategori-card h2{margin:0 0 12px;color:#173b55;font:italic 600 clamp(21px,2.5vw,27px)/1.4 Georgia,"Times New Roman",serif}
.kategori-card p{max-width:380px;margin:0 0 19px;color:#718096;font-size:13px;line-height:1.9}
.kategori-count{display:inline-flex;align-items:center;gap:8px;margin-bottom:25px;padding:7px 14px;border:1px solid #dceffa;border-radius:30px;background:#f4fbff;color:#0277b5;font-size:12px}
.kategori-count strong{font-weight:700}
.kategori-button{display:flex;width:100%;max-width:330px;align-items:center;justify-content:center;gap:9px;margin-top:auto;padding:12px 18px;border-radius:30px;background:linear-gradient(100deg,#0284c7,#22c1d6);color:#fff!important;font-size:12px;text-decoration:none!important;transition:filter .2s,transform .2s}
.kategori-button:hover{filter:brightness(.95);transform:translateY(-1px)}
.kategori-empty{grid-column:1/-1;padding:45px 20px;border:1px solid #dceffa;border-radius:18px;background:#fff;text-align:center}
.kategori-empty i{margin-bottom:15px;color:#38a6d5;font-size:42px}
.kategori-empty h3{margin:0 0 10px;color:#174c6b;font:italic 600 23px Georgia,"Times New Roman",serif}
.kategori-empty p{margin:0;color:#718096;font-size:13px}
.kategori-note{margin-top:30px;padding:17px 20px;border:1px solid #dceffa;border-radius:13px;background:rgba(240,249,255,.7);color:#718096;text-align:center;font-size:12px}
@media(max-width:700px){.kategori-heading{padding:43px 17px 32px}.kategori-container{width:90%}.kategori-grid{grid-template-columns:minmax(0,1fr);gap:20px}.kategori-card-content{padding:29px 20px}.kategori-icon{width:78px;height:78px;font-size:31px}}
</style>

<div class="kategori-page">
    <section class="kategori-heading">
        <h1>pilih <em>kategori kandidat</em></h1>
        <p>
            kenali calon pemimpin osis berdasarkan kategori jabatan.
            pilih kategori untuk melihat daftar kandidat yang tersedia.
        </p>
    </section>

    <main class="kategori-container">
        <div class="kategori-grid">

            <?php if ($errorKategori): ?>

                <div class="kategori-empty">
                    <i class="fas fa-exclamation-circle"></i>
                    <h3>kategori gagal dimuat</h3>
                    <p>periksa koneksi database serta tabel kategori dan kandidat.</p>
                </div>

            <?php elseif (empty($kategoriData)): ?>

                <div class="kategori-empty">
                    <i class="fas fa-folder-open"></i>
                    <h3>kategori belum tersedia</h3>
                    <p>belum ada kategori kandidat yang terdaftar.</p>
                </div>

            <?php else: ?>

                <?php foreach ($kategoriData as $kat): ?>
                    <?php
                    $namaAsli = trim((string)$kat['namakategori']);
                    $namaLower = strtolower($namaAsli);

                    if ($namaLower === 'ketua') {
                        $judul = 'ketua osis';
                        $deskripsi = 'lihat kandidat ketua osis dan pelajari visi serta misi mereka.';
                        $ikon = 'fas fa-user-tie';
                        $parameter = 'ketua';
                    } elseif (in_array($namaLower, ['wakil', 'wakil ketua'], true)) {
                        $judul = 'wakil ketua osis';
                        $deskripsi = 'lihat kandidat wakil ketua osis dan pelajari visi serta misi mereka.';
                        $ikon = 'fas fa-users';
                        $parameter = 'wakil';
                    } else {
                        $judul = $namaAsli;
                        $deskripsi = 'lihat daftar kandidat dalam kategori ini.';
                        $ikon = 'fas fa-user-graduate';
                        $parameter = '';
                    }

                    $jumlah = (int)$kat['jumlahkandidat'];

                    $urlKategori = $parameter !== ''
                        ? 'index.php?halaman=kandidat&kategori=' . rawurlencode($parameter)
                        : 'index.php?halaman=detailkategori&id=' . (int)$kat['idkategori'];
                    ?>

                    <article class="kategori-card">
                        <div class="kategori-accent"></div>

                        <div class="kategori-card-content">
                            <div class="kategori-icon">
                                <i class="<?= kategoriEscape($ikon) ?>"></i>
                            </div>

                            <h2><?= kategoriEscape($judul) ?></h2>

                            <p><?= kategoriEscape($deskripsi) ?></p>

                            <div class="kategori-count">
                                <i class="fas fa-users"></i>
                                <strong><?= $jumlah ?></strong>
                                kandidat terdaftar
                            </div>

                            <a class="kategori-button" href="<?= kategoriEscape($urlKategori) ?>">
                                lihat <?= kategoriEscape($judul) ?>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <div class="kategori-note">
            <i class="fas fa-info-circle"></i>
            pelajari visi dan misi kandidat sebelum menentukan pilihanmu.
        </div>
    </main>
</div>
