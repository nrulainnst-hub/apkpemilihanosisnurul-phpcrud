<?php
/* BERANDA E-VOTING OSIS NURUL */

if (!isset($koneksi)) {
    echo '<div class="alert alert-danger m-4">koneksi database tidak ditemukan.</div>';
    return;
}

if (!function_exists('totalBeranda')) {
    function totalBeranda($koneksi, $tabel)
    {
        $daftarTabel = ['kandidat', 'kategori', 'siswa', 'guru'];
        if (!in_array($tabel, $daftarTabel, true)) return 0;

        $hasil = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM $tabel");
        if (!$hasil) return 0;

        $data = mysqli_fetch_assoc($hasil);
        return (int) ($data['jumlah'] ?? 0);
    }
}

$totalKandidat = totalBeranda($koneksi, 'kandidat');
$totalKategori = totalBeranda($koneksi, 'kategori');
$totalSiswa = totalBeranda($koneksi, 'siswa');
$totalGuru = totalBeranda($koneksi, 'guru');
$totalPemilih = $totalSiswa + $totalGuru;

$dataKategori = mysqli_query(
    $koneksi,
    "SELECT k.idkategori, k.namakategori, COUNT(c.idkandidat) AS jumlah_kandidat
     FROM kategori k
     LEFT JOIN kandidat c ON c.idkategori = k.idkategori
     GROUP BY k.idkategori, k.namakategori
     ORDER BY k.idkategori ASC"
);

$dataKandidat = mysqli_query(
    $koneksi,
    "SELECT c.idkandidat, c.nomorurut, c.nama, c.visi, c.misi, c.foto, k.namakategori
     FROM kandidat c
     LEFT JOIN kategori k ON k.idkategori = c.idkategori
     ORDER BY k.idkategori ASC, c.nomorurut ASC
     LIMIT 6"
);
?>

<style>
.home-osis,.home-osis *{box-sizing:border-box}
.home-osis{width:100%;overflow:hidden;background:#fff;color:#475569;font:400 16px/1.8 "Segoe UI",Arial,sans-serif;-webkit-font-smoothing:antialiased}
.home-osis h1,.home-osis h2,.home-osis h3,.home-osis p{text-transform:lowercase;overflow-wrap:break-word}
.home-osis h1,.home-osis h2{font-family:Georgia,"Times New Roman",serif;font-weight:600;letter-spacing:-.5px}
.home-osis em,.home-osis .teks-biru{color:#079bd3;font-style:italic;font-weight:600}
.home-osis .section-osis{width:92%;max-width:1250px;margin:auto;padding:68px 0}
.home-osis .judul-section{text-align:center;margin-bottom:38px}
.home-osis .judul-section h2{margin:0 0 13px;color:#243b53;font-size:clamp(29px,3.5vw,40px);line-height:1.35}
.home-osis .judul-section p{max-width:760px;margin:auto;color:#718096;font-size:16px;line-height:1.9}

/* slider */
.home-osis .slider-osis{position:relative;width:100%;height:min(650px,68vw);min-height:450px;overflow:hidden;background:#075985}
.home-osis .slide-osis{display:none;position:absolute;inset:0;width:100%;height:100%}
.home-osis .slide-osis.aktif{display:block}
.home-osis .slide-osis>img{width:100%;height:100%;object-fit:cover;object-position:center}
.home-osis .slider-overlay{position:absolute;inset:0;background:linear-gradient(90deg,rgba(5,32,55,.82),rgba(5,45,70,.55) 55%,rgba(5,45,70,.15))}
.home-osis .slide-caption{position:absolute;z-index:2;top:50%;left:10%;width:75%;transform:translateY(-50%);color:#fff}
.home-osis .slide-label{display:inline-flex;align-items:center;gap:10px;margin-bottom:22px;padding:9px 16px;border:1px solid rgba(255,255,255,.65);border-radius:30px;background:rgba(255,255,255,.1);font-size:12px;font-weight:500;letter-spacing:1px}
.home-osis .slide-logo{width:31px;height:31px;flex-shrink:0;object-fit:contain;border-radius:50%;background:#fff;padding:3px}
.home-osis .slide-caption h1{margin:0 0 20px;color:#fff;font-size:clamp(34px,5vw,64px);font-weight:600;line-height:1.22;text-shadow:0 2px 12px rgba(0,0,0,.2)}
.home-osis .slide-caption h1 em{color:#8af0ff;font-weight:500}
.home-osis .slide-caption p{max-width:700px;margin:0 0 25px;color:#f1f8ff;font-size:clamp(14px,1.5vw,18px);line-height:1.9;text-shadow:0 1px 8px rgba(0,0,0,.3)}
.home-osis .tombol-osis{display:inline-block;margin:5px 8px 5px 0;padding:12px 22px;border-radius:9px;font-size:14px;font-weight:500;text-decoration:none!important;transition:background .2s,transform .2s}
.home-osis .tombol-osis:hover{transform:translateY(-2px)}
.home-osis .tombol-putih{border:1px solid #fff;background:#fff;color:#027eb5!important}
.home-osis .tombol-putih:hover{background:#eafaff}
.home-osis .tombol-transparan{border:1px solid rgba(255,255,255,.85);background:rgba(0,35,60,.18);color:#fff!important}
.home-osis .tombol-transparan:hover{background:rgba(255,255,255,.16)}
.home-osis .panah-slider{position:absolute;z-index:5;top:50%;width:46px;height:46px;transform:translateY(-50%);border:1px solid rgba(255,255,255,.7);border-radius:50%;background:rgba(4,35,55,.28);color:#fff;font-size:22px;cursor:pointer}
.home-osis .panah-kiri{left:22px}
.home-osis .panah-kanan{right:22px}
.home-osis .indikator-slider{position:absolute;z-index:5;right:0;bottom:22px;left:0;display:flex;justify-content:center;gap:10px}
.home-osis .titik-slider{width:28px;height:5px;border:0;border-radius:10px;background:rgba(255,255,255,.55);cursor:pointer}
.home-osis .titik-slider.aktif{width:46px;background:#fff}

/* statistik */
.home-osis .statistik-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
.home-osis .statistik-kartu{padding:27px;border:1px solid #dceffa;border-radius:17px;background:linear-gradient(145deg,#f1fbff,#fff);box-shadow:0 5px 22px rgba(2,132,199,.06)}
.home-osis .statistik-angka{margin-bottom:5px;color:#0284c7;font-size:37px;font-weight:600;line-height:1.3}
.home-osis .statistik-kartu h3{margin:8px 0;color:#24445b;font-size:18px;font-weight:600}
.home-osis .statistik-kartu p{margin:0;color:#718096;font-size:14px}

/* kandidat */
.home-osis .kandidat-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}
.home-osis .kandidat-kartu{overflow:hidden;border:1px solid #e2eaf0;border-radius:17px;background:#fff;box-shadow:0 5px 20px rgba(15,23,42,.05);transition:transform .2s,box-shadow .2s}
.home-osis .kandidat-kartu:hover{transform:translateY(-4px);box-shadow:0 12px 28px rgba(2,132,199,.12)}
.home-osis .kandidat-foto{display:flex;height:270px;align-items:center;justify-content:center;overflow:hidden;background:#eaf8ff;color:#0284c7;font-size:60px}
.home-osis .kandidat-foto img{width:100%;height:100%;object-fit:cover}
.home-osis .kandidat-info{padding:22px}
.home-osis .kandidat-label{display:inline-block;padding:5px 11px;border-radius:20px;background:#e5f7ff;color:#0277b5;font-size:12px;font-weight:500;text-transform:lowercase}
.home-osis .kandidat-info h3{margin:13px 0 7px;color:#24445b;font-size:21px;font-weight:600}
.home-osis .kandidat-nomor{margin-bottom:16px;color:#718096;font-size:14px}
.home-osis .tombol-detail{display:inline-block;padding:9px 15px;border:1px solid #079bd3;border-radius:8px;color:#0284c7!important;font-size:14px;text-decoration:none!important;transition:all .2s}
.home-osis .tombol-detail:hover{background:#0284c7;color:#fff!important}
.home-osis .tombol-semua-kandidat{border-color:#0284c7!important;background:#0284c7!important;color:#fff!important}

/* kategori */
.home-osis .kategori-area{width:100%;padding:1px 0 20px;background:linear-gradient(180deg,#f2faff,#fff)}
.home-osis .kategori-area .section-osis{padding:68px 0}
.home-osis .kategori-area .judul-section{margin-bottom:48px}
.home-osis .kategori-area .judul-section h2{color:#243b53;font-size:clamp(31px,4vw,45px)}
.home-osis .kategori-area .judul-section p{font-family:Georgia,"Times New Roman",serif;color:#718096}
.home-osis .kategori-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:28px}
.home-osis .kategori-kartu{position:relative;display:flex;min-width:0;min-height:390px;flex-direction:column;align-items:center;padding:43px 30px 35px;border:1px solid #dceffa;border-radius:23px;background:#fff;text-align:center;box-shadow:0 7px 24px rgba(2,132,199,.05);transition:transform .2s,box-shadow .2s}
.home-osis .kategori-kartu:before{position:absolute;top:0;right:0;left:0;height:5px;border-radius:23px 23px 0 0;background:linear-gradient(90deg,#0284c7,#22d3ee);content:""}
.home-osis .kategori-kartu:hover{transform:translateY(-4px);box-shadow:0 13px 30px rgba(2,132,199,.1)}
.home-osis .kategori-ikon{display:flex;width:88px;height:88px;align-items:center;justify-content:center;margin:0 auto 28px;border-radius:25px;background:#e5f7ff;color:#0284c7;font-size:33px}
.home-osis .kategori-kartu h3{margin:0 0 20px;color:#173b55;font-family:Georgia,"Times New Roman",serif;font-size:28px;font-weight:600;text-transform:lowercase}
.home-osis .kategori-kartu p{max-width:390px;margin:0 0 22px;color:#718096;font-family:Georgia,"Times New Roman",serif;font-size:16px;line-height:1.8}
.home-osis .kategori-jumlah{display:inline-block;margin-bottom:24px;padding:7px 16px;border-radius:25px;background:#e5f7ff;color:#0277b5;font-size:13px}
.home-osis .kategori-tombol{display:inline-flex;align-items:center;justify-content:center;gap:8px;margin-top:auto;padding:11px 25px;border:1px solid #079bd3;border-radius:30px;background:#fff;color:#0284c7!important;font-size:15px;text-decoration:none!important;transition:all .2s}
.home-osis .kategori-tombol:hover{background:linear-gradient(100deg,#0284c7,#22c1d6);color:#fff!important}
.home-osis .kategori-kosong{grid-column:1/-1;padding:30px;border:1px solid #dceffa;border-radius:18px;background:#fff;color:#718096;text-align:center}

/* ajakan */
.home-osis .ajakan-osis{width:92%;max-width:1250px;margin:10px auto 65px;padding:45px 25px;border-radius:20px;background:linear-gradient(120deg,#075985,#0284c7,#22b8d2);color:#fff;text-align:center}
.home-osis .ajakan-osis h2{margin-bottom:12px;color:#fff;font-size:clamp(26px,3vw,36px);font-weight:600}
.home-osis .ajakan-osis p{margin-bottom:20px;color:#effbff;line-height:1.8}

/* tablet */
@media(max-width:768px){
.home-osis .slider-osis{height:70vh;min-height:470px;max-height:620px}
.home-osis .slide-caption{left:8%;width:84%}
.home-osis .slide-caption h1{font-size:36px}
.home-osis .panah-slider{width:38px;height:38px;font-size:19px}
.home-osis .panah-kiri{left:10px}
.home-osis .panah-kanan{right:10px}
.home-osis .section-osis,.home-osis .kategori-area .section-osis{width:90%;padding:48px 0}
.home-osis .statistik-grid,.home-osis .kandidat-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}
.home-osis .kategori-grid{gap:18px}
.home-osis .kategori-kartu{min-height:360px;padding:35px 20px 28px}
.home-osis .kategori-kartu h3{font-size:25px}
.home-osis .kandidat-foto{height:230px}
}

/* hp */
@media(max-width:560px){
.home-osis .slider-osis{height:76vh;min-height:510px}
.home-osis .slide-caption{left:9%;width:82%}
.home-osis .slide-caption h1{font-size:30px;line-height:1.3}
.home-osis .slide-label{gap:7px;padding:7px 10px;font-size:10px;letter-spacing:.5px}
.home-osis .slide-logo{width:26px;height:26px}
.home-osis .slide-caption p{font-size:14px;line-height:1.75}
.home-osis .tombol-osis{padding:10px 14px;font-size:13px}
.home-osis .panah-slider{width:32px;height:32px;font-size:16px}
.home-osis .panah-kiri{left:7px}
.home-osis .panah-kanan{right:7px}
.home-osis .statistik-grid,.home-osis .kandidat-grid,.home-osis .kategori-grid{grid-template-columns:1fr}
.home-osis .section-osis,.home-osis .kategori-area .section-osis{padding:42px 0}
.home-osis .judul-section h2{font-size:30px}
.home-osis .judul-section p{font-size:14px}
.home-osis .kandidat-foto{height:280px}
.home-osis .kategori-kartu{min-height:340px;padding:35px 22px 28px}
.home-osis .kategori-kartu h3{font-size:26px}
.home-osis .kategori-kartu p{font-size:15px}
.home-osis .ajakan-osis{margin-bottom:35px;padding:32px 20px}
}
</style>

<div class="home-osis">

    <section class="slider-osis" id="sliderBeranda">
        <div class="slide-osis aktif">
            <img src="assets/images/slider/slider1.jpg" alt="foto sekolah untuk pemilihan osis">
            <div class="slider-overlay"></div>
            <div class="slide-caption">
                <span class="slide-label">
                    <img class="slide-logo" src="assets/images/slider5.jpg" alt="logo e-voting osis" onerror="this.style.display='none'">
                    portal pemilihan digital osis nurul
                </span>
                <h1>suara anda,<br><em>penentu masa depan sekolah</em></h1>
                <p>kenali kandidat ketua dan wakil ketua osis, pelajari visi dan misinya, lalu tentukan pilihan untuk masa depan sekolah yang lebih baik.</p>
                <a href="index.php?halaman=kandidat" class="tombol-osis tombol-putih"><i class="fas fa-users mr-1"></i> lihat kandidat</a>
                <a href="index.php?halaman=loginpemilih" class="tombol-osis tombol-transparan"><i class="fas fa-vote-yea mr-1"></i> mulai memilih</a>
            </div>
        </div>

        <div class="slide-osis">
            <img src="assets/images/slider/slider4.jpg" alt="kegiatan sekolah untuk mendukung pemilihan osis">
            <div class="slider-overlay"></div>
            <div class="slide-caption">
                <span class="slide-label">
                    <img class="slide-logo" src="assets/images/slider5.jpg" alt="logo e-voting osis" onerror="this.style.display='none'">
                    satu suara untuk perubahan
                </span>
                <h1>pilih dengan bijak,<br><em>wujudkan pemimpin terbaik</em></h1>
                <p>setiap suara memiliki arti. kenali setiap kandidat dan gunakan hak pilihmu dengan bertanggung jawab.</p>
                <a href="index.php?halaman=kandidat" class="tombol-osis tombol-putih"><i class="fas fa-user-friends mr-1"></i> kenali kandidat</a>
                <a href="index.php?halaman=loginpemilih" class="tombol-osis tombol-transparan"><i class="fas fa-check-square mr-1"></i> gunakan hak pilih</a>
            </div>
        </div>

        <button type="button" class="panah-slider panah-kiri" id="slideSebelumnya" aria-label="foto sebelumnya">&#10094;</button>
        <button type="button" class="panah-slider panah-kanan" id="slideBerikutnya" aria-label="foto berikutnya">&#10095;</button>
        <div class="indikator-slider">
            <button type="button" class="titik-slider aktif" data-slide="0" aria-label="foto pertama"></button>
            <button type="button" class="titik-slider" data-slide="1" aria-label="foto kedua"></button>
        </div>
    </section>

    <section class="section-osis">
        <div class="judul-section">
            <h2>pilih dengan <span class="teks-biru">bijak</span></h2>
            <p>kenali proses pemilihan osis dan gunakan hak pilih untuk menentukan pemimpin sekolah.</p>
        </div>
        <div class="statistik-grid">
            <div class="statistik-kartu">
                <div class="statistik-angka"><?= $totalKandidat; ?></div>
                <h3>kandidat osis</h3>
                <p>kandidat yang tersedia dalam database.</p>
            </div>
            <div class="statistik-kartu">
                <div class="statistik-angka"><?= $totalKategori; ?></div>
                <h3>kategori kandidat</h3>
                <p>kategori ketua dan wakil ketua osis.</p>
            </div>
            <div class="statistik-kartu">
                <div class="statistik-angka"><?= $totalPemilih; ?></div>
                <h3>pemilih terdaftar</h3>
                <p>jumlah data siswa dan guru dalam database.</p>
            </div>
        </div>
    </section>

    <section class="section-osis">
        <div class="judul-section">
            <h2>kandidat <span class="teks-biru">osis</span></h2>
            <p>kenali kandidat, lihat visi dan misinya, dan tentukan pilihan dengan bijak.</p>
        </div>

        <div class="kandidat-grid">
            <?php if ($dataKandidat && mysqli_num_rows($dataKandidat) > 0): ?>
                <?php while ($kandidat = mysqli_fetch_assoc($dataKandidat)): ?>
                    <?php
                    $fotoNama = basename((string) ($kandidat['foto'] ?? ''));
                    $fotoPath = __DIR__ . '/../../assets/images/kandidat/' . $fotoNama;
                    $fotoUrl = 'assets/images/kandidat/' . rawurlencode($fotoNama);
                    ?>
                    <article class="kandidat-kartu">
                        <div class="kandidat-foto">
                            <?php if ($fotoNama !== '' && is_file($fotoPath)): ?>
                                <img src="<?= htmlspecialchars($fotoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="foto <?= htmlspecialchars($kandidat['nama'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                            <?php else: ?>
                                <i class="fas fa-user-graduate" aria-hidden="true"></i>
                            <?php endif; ?>
                        </div>
                        <div class="kandidat-info">
                            <span class="kandidat-label"><?= htmlspecialchars($kandidat['namakategori'] ?? 'kandidat osis', ENT_QUOTES, 'UTF-8'); ?></span>
                            <h3><?= htmlspecialchars($kandidat['nama'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p class="kandidat-nomor">nomor urut: <strong><?= (int) $kandidat['nomorurut']; ?></strong></p>
                            <a class="tombol-detail" href="index.php?halaman=detailkandidat&idkandidat=<?= (int) $kandidat['idkandidat']; ?>">lihat detail <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="alert alert-info" style="grid-column:1/-1;">belum ada data kandidat. tambahkan kandidat melalui menu kelola kandidat.</div>
            <?php endif; ?>
        </div>

        <div class="text-center mt-4">
            <a href="index.php?halaman=kandidat" class="tombol-osis tombol-putih tombol-semua-kandidat">lihat semua kandidat <i class="fas fa-arrow-right ml-1"></i></a>
        </div>
    </section>

    <section class="kategori-area">
        <div class="section-osis">
            <div class="judul-section">
                <h2>kategori <span class="teks-biru">kandidat</span></h2>
                <p>pilih kategori untuk melihat daftar kandidat yang bersaing.</p>
            </div>

            <div class="kategori-grid">
                <?php if ($dataKategori && mysqli_num_rows($dataKategori) > 0): ?>
                    <?php while ($kategori = mysqli_fetch_assoc($dataKategori)): ?>
                        <?php
                        $namaKategori = strtolower(trim((string) $kategori['namakategori']));
                        $ikonKategori = strpos($namaKategori, 'wakil') !== false ? 'fas fa-users' : 'fas fa-user-tie';
                        ?>
                        <article class="kategori-kartu">
                            <div class="kategori-ikon"><i class="<?= $ikonKategori; ?>" aria-hidden="true"></i></div>
                            <h3><?= htmlspecialchars($kategori['namakategori'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p>lihat kandidat <?= htmlspecialchars(strtolower($kategori['namakategori']), ENT_QUOTES, 'UTF-8'); ?> osis beserta visi dan misi yang mereka tawarkan.</p>
                            <span class="kategori-jumlah"><?= (int) $kategori['jumlah_kandidat']; ?> kandidat terdaftar</span>
                            <a class="kategori-tombol" href="index.php?halaman=detailkategori&idkategori=<?= (int) $kategori['idkategori']; ?>">lihat kandidat <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                        </article>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="kategori-kosong">belum ada kategori kandidat di database.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="ajakan-osis">
        <h2>saatnya suaramu menentukan masa depan</h2>
        <p>pelajari kandidat dan gunakan hak pilihmu dalam pemilihan ketua dan wakil ketua osis.</p>
        <a href="index.php?halaman=kandidat" class="tombol-osis tombol-putih"><i class="fas fa-users mr-1"></i> lihat kandidat</a>
        <a href="index.php?halaman=loginpemilih" class="tombol-osis tombol-transparan"><i class="fas fa-vote-yea mr-1"></i> mulai memilih</a>
    </section>
</div>

<script>
(function () {
    var slider = document.getElementById('sliderBeranda');
    if (!slider) return;

    var slides = slider.querySelectorAll('.slide-osis');
    var titik = slider.querySelectorAll('.titik-slider');
    var tombolKiri = document.getElementById('slideSebelumnya');
    var tombolKanan = document.getElementById('slideBerikutnya');
    var posisi = 0;

    function tampilkanSlide(index) {
        posisi = (index + slides.length) % slides.length;
        slides.forEach(function (slide, i) {
            slide.classList.toggle('aktif', i === posisi);
        });
        titik.forEach(function (item, i) {
            item.classList.toggle('aktif', i === posisi);
        });
    }

    if (tombolKiri) tombolKiri.addEventListener('click', function () {
        tampilkanSlide(posisi - 1);
    });

    if (tombolKanan) tombolKanan.addEventListener('click', function () {
        tampilkanSlide(posisi + 1);
    });

    titik.forEach(function (item) {
        item.addEventListener('click', function () {
            tampilkanSlide(Number(item.dataset.slide));
        });
    });

    tampilkanSlide(0);
})();
</script>

