
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($koneksi) || !$koneksi) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}

if (!function_exists('amanDashboard')) {
    function amanDashboard($nilai) {
        return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
    }
}

$jmlSiswa = 0;
$jmlGuru = 0;
$jmlKandidat = 0;
$sudahMemilih = 0;
$belumMemilih = 0;
$totalPemilih = 0;
$totalSuara = 0;

$kandidatList = [];
$dataSiswaStatus = [];
$dataGuruStatus = [];

$errorDashboard = false;
$suaraTersedia = false;

if (isset($koneksi) && $koneksi) {

    /* =========================================
       1. STATISTIK SISWA, GURU, DAN KANDIDAT
    ========================================= */

    $queryStatistik = [
        'siswa' => "SELECT COUNT(*) AS total FROM siswa",
        'guru' => "SELECT COUNT(*) AS total FROM guru",
        'kandidat' => "SELECT COUNT(*) AS total FROM kandidat",
        'siswa_sudah' => "SELECT COUNT(*) AS total FROM siswa
                          WHERE LOWER(TRIM(statuspemilih)) = 'sudah'",
        'guru_sudah' => "SELECT COUNT(*) AS total FROM guru
                         WHERE LOWER(TRIM(statuspemilih)) = 'sudah'"
    ];

    $hasilStatistik = [];

    foreach ($queryStatistik as $nama => $sql) {
        $hasil = mysqli_query($koneksi, $sql);

        if ($hasil) {
            $baris = mysqli_fetch_assoc($hasil);
            $hasilStatistik[$nama] = (int) ($baris['total'] ?? 0);
        } else {
            $hasilStatistik[$nama] = 0;
            $errorDashboard = true;
        }
    }

    $jmlSiswa = $hasilStatistik['siswa'];
    $jmlGuru = $hasilStatistik['guru'];
    $jmlKandidat = $hasilStatistik['kandidat'];

    $sudahMemilih =
        $hasilStatistik['siswa_sudah'] +
        $hasilStatistik['guru_sudah'];

    $totalPemilih = $jmlSiswa + $jmlGuru;

    $belumMemilih = max(0, $totalPemilih - $sudahMemilih);


    /* =========================================
       2. HITUNG SUARA DARI DETAILPEMILIHAN
       Bukan dari pemilihan.idkandidat
    ========================================= */

    $sqlKandidat = "
        SELECT
            k.idkandidat,
            k.idkategori,
            k.nomorurut,
            k.nama,
            k.visi,
            k.misi,
            k.foto,
            kat.namakategori,
            COUNT(dp.iddetailpemilihan) AS total_suara

        FROM kandidat k

        LEFT JOIN kategori kat
            ON kat.idkategori = k.idkategori

        LEFT JOIN detailpemilihan dp
            ON dp.idkandidat = k.idkandidat

        GROUP BY
            k.idkandidat,
            k.idkategori,
            k.nomorurut,
            k.nama,
            k.visi,
            k.misi,
            k.foto,
            kat.namakategori

        ORDER BY
            k.idkategori ASC,
            total_suara DESC,
            k.nomorurut ASC
    ";

    $hasilKandidat = mysqli_query($koneksi, $sqlKandidat);

    if ($hasilKandidat) {
        $suaraTersedia = true;

        while ($row = mysqli_fetch_assoc($hasilKandidat)) {
            $row['total_suara'] = (int) ($row['total_suara'] ?? 0);

            $kandidatList[] = $row;

            // Total dihitung dari pilihan kandidat yang tercatat.
            $totalSuara += $row['total_suara'];
        }
    } else {
        $errorDashboard = true;
    }


    /* =========================================
       3. STATUS PEMILIH SISWA
    ========================================= */

    $hasilSiswa = mysqli_query(
        $koneksi,
        "SELECT namasiswa, kelas, statuspemilih
         FROM siswa
         ORDER BY namasiswa ASC
         LIMIT 8"
    );

    if ($hasilSiswa) {
        while ($row = mysqli_fetch_assoc($hasilSiswa)) {
            $dataSiswaStatus[] = $row;
        }
    } else {
        $errorDashboard = true;
    }


    /* =========================================
       4. STATUS PEMILIH GURU
    ========================================= */

    $hasilGuru = mysqli_query(
        $koneksi,
        "SELECT namaguru, statuspemilih
         FROM guru
         ORDER BY namaguru ASC
         LIMIT 5"
    );

    if ($hasilGuru) {
        while ($row = mysqli_fetch_assoc($hasilGuru)) {
            $dataGuruStatus[] = $row;
        }
    } else {
        $errorDashboard = true;
    }

} else {
    $errorDashboard = true;
}


/* =========================================
   5. KANDIDAT SUARA TERTINGGI DAN TERENDAH
========================================= */

$topKandidat = null;
$lowKandidat = null;

if (!empty($kandidatList)) {
    $topKandidat = $kandidatList[0];
    $lowKandidat = $kandidatList[0];

    foreach ($kandidatList as $kandidat) {
        if ($kandidat['total_suara'] > $topKandidat['total_suara']) {
            $topKandidat = $kandidat;
        }

        if ($kandidat['total_suara'] < $lowKandidat['total_suara']) {
            $lowKandidat = $kandidat;
        }
    }
}

$namaAdmin = $_SESSION['nama']
    ?? $_SESSION['namauser']
    ?? $_SESSION['username']
    ?? 'Administrator';
?>

<div class="admin-dashboard">
    <section class="dashboard-hero">
        <div class="hero-content">
            <span class="hero-label"><span class="hero-dot"></span> PANEL ADMINISTRATOR</span>
            <h1>Selamat datang, <?= amanDashboard($namaAdmin); ?> 👋</h1>
            <p>Pusat pemantauan data dan rekapitulasi E-Voting OSIS Nurul.</p>
        </div>
        <div class="hero-icon" aria-hidden="true">📊</div>
    </section>

    <?php if ($errorDashboard): ?>
        <div class="dashboard-alert">
            <strong>Perhatian:</strong>
            Sebagian data belum berhasil dimuat. Periksa koneksi database dan struktur tabel.
        </div>
    <?php endif; ?>

    <section class="stats-grid">
        <article class="stat-card">
            <div class="stat-icon icon-blue">🎓</div>
            <div class="stat-info">
                <span class="stat-label">Total Siswa</span>
                <strong><?= number_format($jmlSiswa, 0, ',', '.'); ?></strong>
                <span class="stat-caption">Data pemilih siswa</span>
            </div>
        </article>

        <article class="stat-card">
            <div class="stat-icon icon-cyan">👨‍🏫</div>
            <div class="stat-info">
                <span class="stat-label">Total Guru</span>
                <strong><?= number_format($jmlGuru, 0, ',', '.'); ?></strong>
                <span class="stat-caption">Data pemilih guru</span>
            </div>
        </article>

        <article class="stat-card">
            <div class="stat-icon icon-purple">🏆</div>
            <div class="stat-info">
                <span class="stat-label">Total Kandidat</span>
                <strong><?= number_format($jmlKandidat, 0, ',', '.'); ?></strong>
                <span class="stat-caption">Kandidat terdaftar</span>
            </div>
        </article>

        <article class="stat-card">
            <div class="stat-icon icon-green">✓</div>
            <div class="stat-info">
                <span class="stat-label">Sudah Memilih</span>
                <strong><?= number_format($sudahMemilih, 0, ',', '.'); ?></strong>
                <span class="stat-caption">
                    Dari <?= number_format($totalPemilih, 0, ',', '.'); ?> pemilih
                </span>
            </div>
        </article>
    </section>

    <section class="stats-grid secondary-stats">
        <article class="stat-card">
            <div class="stat-icon icon-orange">⌛</div>
            <div class="stat-info">
                <span class="stat-label">Belum Memilih</span>
                <strong><?= number_format($belumMemilih, 0, ',', '.'); ?></strong>
                <span class="stat-caption">Belum memberikan suara</span>
            </div>
        </article>

        <article class="stat-card">
            <div class="stat-icon icon-teal">🗳️</div>
            <div class="stat-info">
                <span class="stat-label">Total Suara Tercatat</span>
                <strong>
                    <?= $suaraTersedia
                        ? number_format($totalSuara, 0, ',', '.')
                        : '—'; ?>
                </strong>
                <span class="stat-caption">Berdasarkan detail pemilihan</span>
            </div>
        </article>
    </section>

    <section class="highlight-grid">
        <article class="highlight-card winner-card">
            <div class="highlight-icon">🥇</div>

            <div class="highlight-content">
                <span class="highlight-label">Perolehan suara tertinggi</span>
                <h3><?= amanDashboard($topKandidat['nama'] ?? 'Belum ada kandidat'); ?></h3>
                <p>
                    <?= $topKandidat
                        ? 'Nomor urut ' . amanDashboard($topKandidat['nomorurut'] ?? '-')
                        : 'Data kandidat belum tersedia'; ?>
                </p>
            </div>

            <div class="highlight-total">
                <strong>
                    <?= $suaraTersedia
                        ? number_format((int) ($topKandidat['total_suara'] ?? 0), 0, ',', '.')
                        : '—'; ?>
                </strong>
                <span>suara</span>
            </div>
        </article>

        <article class="highlight-card lowest-card">
            <div class="highlight-icon">📊</div>

            <div class="highlight-content">
                <span class="highlight-label">Perolehan suara terendah</span>
                <h3><?= amanDashboard($lowKandidat['nama'] ?? 'Belum ada kandidat'); ?></h3>
                <p>
                    <?= $lowKandidat
                        ? 'Nomor urut ' . amanDashboard($lowKandidat['nomorurut'] ?? '-')
                        : 'Data kandidat belum tersedia'; ?>
                </p>
            </div>

            <div class="highlight-total">
                <strong>
                    <?= $suaraTersedia
                        ? number_format((int) ($lowKandidat['total_suara'] ?? 0), 0, ',', '.')
                        : '—'; ?>
                </strong>
                <span>suara</span>
            </div>
        </article>
    </section>

    <section class="dashboard-panels">
        <article class="dashboard-panel ranking-panel">
            <div class="panel-heading">
                <div>
                    <h2>Hasil Perolehan Suara</h2>
                    <p>Peringkat kandidat berdasarkan kategori dan jumlah suara</p>
                </div>

                <button type="button" class="refresh-button"
                    onclick="window.location.reload()">
                    <span>↻</span> Refresh
                </button>
            </div>

            <div class="dashboard-table-scroll">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>No. Urut</th>
                            <th>Nama Kandidat</th>
                            <th class="number-column">Total Suara</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (!empty($kandidatList)): ?>
                        <?php
                        $rank = 1;
                        $kategoriSebelumnya = null;
                        $totalSuaraKategori = [];

                        foreach ($kandidatList as $row) {
                            $idKategori = (int) $row['idkategori'];

                            if (!isset($totalSuaraKategori[$idKategori])) {
                                $totalSuaraKategori[$idKategori] = 0;
                            }

                            $totalSuaraKategori[$idKategori] += (int) $row['total_suara'];
                        }

                        foreach ($kandidatList as $row):
                            $idKategori = (int) $row['idkategori'];
                            $suara = (int) $row['total_suara'];

                            if ($kategoriSebelumnya !== $idKategori) {
                                $kategoriSebelumnya = $idKategori;
                                $rank = 1;
                        ?>
                            <tr>
                                <td colspan="5"
                                    style="background:#eff8ff;color:#0369a1;font-weight:700;">
                                    <?= amanDashboard($row['namakategori'] ?? 'Kategori tidak diketahui'); ?>
                                </td>
                            </tr>
                        <?php
                            }

                            $totalKategori = $totalSuaraKategori[$idKategori] ?? 0;

                            $persen = $totalKategori > 0
                                ? round(($suara / $totalKategori) * 100, 1)
                                : 0;
                        ?>
                            <tr>
                                <td>
                                    <span class="rank-badge <?= $rank === 1 ? 'rank-first' : ''; ?>">
                                        <?= $rank === 1 ? '★' : '#' . $rank; ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="candidate-number">
                                        <?= amanDashboard($row['nomorurut'] ?? '-'); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="candidate-name">
                                        <?= amanDashboard($row['nama'] ?? '-'); ?>
                                    </span>
                                </td>

                                <td class="number-column">
                                    <strong class="vote-number">
                                        <?= number_format($suara, 0, ',', '.'); ?>
                                    </strong>
                                    <span class="vote-unit">suara</span>
                                </td>

                                <td>
                                    <div class="percentage-cell">
                                        <div class="percentage-track">
                                            <div class="percentage-fill"
                                                style="width:<?= min(100, max(0, $persen)); ?>%">
                                            </div>
                                        </div>
                                        <span class="percentage-value"><?= $persen; ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php
                            $rank++;
                        endforeach;
                        ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="empty-state">
                                <span>📋</span>
                                <strong>Belum ada data kandidat</strong>
                                <p>Kandidat akan muncul setelah terdaftar.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="panel-footnote">
                Menampilkan <?= count($kandidatList); ?> kandidat terdaftar.
            </div>
        </article>

        <article class="dashboard-panel voter-panel">
            <div class="panel-heading">
                <div>
                    <h2>Status Pemilih Siswa</h2>
                    <p>Ringkasan status pemungutan suara</p>
                </div>
                <span class="count-badge"><?= count($dataSiswaStatus); ?> siswa</span>
            </div>

            <div class="dashboard-table-scroll">
                <table class="dashboard-table voter-table">
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (!empty($dataSiswaStatus)): ?>
                        <?php foreach ($dataSiswaStatus as $ds):
                            $status = strtolower(trim((string) ($ds['statuspemilih'] ?? '')));
                        ?>
                            <tr>
                                <td class="student-name">
                                    <?= amanDashboard($ds['namasiswa'] ?? '-'); ?>
                                </td>

                                <td>
                                    <span class="class-label">
                                        <?= amanDashboard($ds['kelas'] ?? '-'); ?>
                                    </span>
                                </td>

                                <td>
                                    <?= $status === 'sudah'
                                        ? '<span class="status-pill status-done"><span></span> sudah</span>'
                                        : '<span class="status-pill status-pending"><span></span> belum</span>'; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="empty-state">
                                <span>👥</span>
                                <strong>Belum ada data siswa</strong>
                                <p>Data siswa akan muncul di sini.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="panel-footnote">
                <span class="status-legend">
                    <i class="legend-dot done-dot"></i> Sudah memilih
                </span>
                <span class="status-legend">
                    <i class="legend-dot pending-dot"></i> Belum memilih
                </span>
            </div>
        </article>
    </section>

    <section class="dashboard-panel teacher-panel">
        <div class="panel-heading">
            <div>
                <h2>Status Pemilih Guru</h2>
                <p>Ringkasan status pemungutan suara guru</p>
            </div>
            <span class="count-badge"><?= count($dataGuruStatus); ?> guru</span>
        </div>

        <div class="dashboard-table-scroll">
            <table class="dashboard-table teacher-table">
                <thead>
                    <tr>
                        <th>Nama Guru</th>
                        <th>Status Pemilihan</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($dataGuruStatus)): ?>
                    <?php foreach ($dataGuruStatus as $dg):
                        $statusGuru = strtolower(trim((string) ($dg['statuspemilih'] ?? '')));
                    ?>
                        <tr>
                            <td class="student-name">
                                <?= amanDashboard($dg['namaguru'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= $statusGuru === 'sudah'
                                    ? '<span class="status-pill status-done"><span></span> sudah</span>'
                                    : '<span class="status-pill status-pending"><span></span> belum</span>'; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2" class="empty-state">
                            <strong>Belum ada data guru</strong>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="panel-footnote">Menampilkan maksimal 5 guru.</div>
    </section>

    <footer class="dashboard-footer">
        <span>© <?= date('Y'); ?> <strong>E-Voting OSIS Nurul</strong></span>
        <span>Dashboard Administrator</span>
    </footer>
</div>

<style>
/* NAVBAR ADMIN */
.main-header,.main-header.navbar{min-height:70px;height:auto;box-sizing:border-box}
.main-header{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:12px 24px;background:#fff;border-bottom:1px solid #e2e8f0;position:relative;z-index:100}
.main-header .navbar-nav{display:flex;align-items:center;flex-wrap:wrap;gap:8px;min-width:0}
.main-header .navbar-nav .nav-item{display:flex;align-items:center;min-width:0}
.main-header .navbar-nav .nav-link{display:flex;align-items:center;min-height:42px;height:auto;padding:8px 10px;line-height:1.5;white-space:normal;overflow-wrap:anywhere}
.main-header .navbar-brand,.main-header .brand-text,.main-header .nav-link.navbar-title{color:#334155;font-size:16px;font-weight:700;line-height:1.5}
.main-header .user-panel,.main-header .user-menu{display:flex;align-items:center;gap:10px;min-width:0}
.main-header .user-panel img,.main-header .user-image{flex-shrink:0;object-fit:cover;border-radius:50%}
.main-header .user-panel .info,.main-header .user-menu .user-name{min-width:0;overflow-wrap:anywhere;line-height:1.5}
.main-header .btn-logout,.main-header a.logout,.main-header .logout-button{display:inline-flex;align-items:center;justify-content:center;gap:6px;max-width:100%;min-height:40px;padding:8px 16px;border:1px solid #fca5a5;border-radius:24px;background:#fff7f7;color:#dc2626;font-size:13px;font-weight:700;line-height:1.4;text-decoration:none;white-space:nowrap}
.main-header .btn-logout:hover,.main-header a.logout:hover,.main-header .logout-button:hover{background:#fee2e2;color:#b91c1c}

/* AREA KONTEN */
.content-wrapper{min-width:0;min-height:100vh;overflow:visible}
.content-wrapper>.content,.content-wrapper>.content-header{overflow:visible}
.content-wrapper>.content{padding-top:16px}
.content-header{padding:20px 24px 12px;overflow:visible}
.content-header h1,.content-header h2{height:auto;margin:0 0 10px;padding:4px 0;line-height:1.5;overflow:visible;overflow-wrap:anywhere}

/* HERO DASHBOARD */
.admin-dashboard,.admin-dashboard *{box-sizing:border-box}
.admin-dashboard{width:100%;max-width:100%;min-width:0;margin:0;padding:24px;color:#1e293b;font-family:Arial,Helvetica,sans-serif;font-size:14px;overflow:visible}
.dashboard-hero{position:relative;display:flex;align-items:center;justify-content:space-between;gap:20px;width:100%;min-height:160px;margin:0 0 22px;padding:28px 30px;border:1px solid #dbeafe;border-radius:22px;background:linear-gradient(115deg,#eff8ff,#f0fdfa);overflow:visible}
.hero-content{flex:1;min-width:0;padding-top:2px}
.hero-label{display:inline-flex;align-items:center;flex-wrap:wrap;gap:8px;height:auto;margin:0 0 12px;padding:3px 0;color:#0369a1;font-size:12px;font-weight:700;letter-spacing:.6px;line-height:1.6;overflow:visible}
.hero-dot{display:inline-block;flex-shrink:0;width:9px;height:9px;border-radius:50%;background:#06b6d4}
.dashboard-hero h1{display:block;height:auto;margin:0 0 10px;padding:2px 0;color:#0f2942;font-size:clamp(21px,2vw,28px);font-weight:700;font-style:italic;line-height:1.5;overflow:visible;overflow-wrap:anywhere}
.dashboard-hero p{margin:0;color:#64748b;font-size:14px;line-height:1.8}
.hero-icon{display:flex;align-items:center;justify-content:center;flex:0 0 64px;width:64px;height:64px;border:1px solid #ccecf8;border-radius:17px;background:#fff;font-size:27px}

/* KARTU STATISTIK */
.stats-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px;margin-bottom:20px}
.stat-card{display:flex;align-items:center;gap:13px;min-width:0;padding:20px 17px;border:1px solid #e2e8f0;border-radius:18px;background:#fff;box-shadow:0 5px 18px rgba(15,70,120,.04)}
.stat-icon{display:flex;align-items:center;justify-content:center;flex:0 0 46px;width:46px;height:46px;border-radius:14px;font-size:21px}
.icon-blue{background:#e0f2fe;color:#0369a1}.icon-cyan{background:#cffafe;color:#0e7490}.icon-purple{background:#ede9fe;color:#6d28d9}.icon-green{background:#dcfce7;color:#15803d;font-size:24px;font-weight:700}.icon-orange{background:#ffedd5;color:#c2410c}.icon-teal{background:#ccfbf1;color:#0f766e}
.stat-info{display:flex;flex:1;flex-direction:column;gap:5px;min-width:0}
.stat-label{color:#64748b;font-size:13px;font-weight:600;line-height:1.5}
.stat-info strong{color:#0f172a;font-size:25px;font-weight:700;line-height:1.4;overflow-wrap:anywhere}
.stat-caption{color:#94a3b8;font-size:12px;line-height:1.6;overflow-wrap:anywhere}

/* KARTU SUARA */
.highlight-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px;margin-bottom:20px}
.highlight-card{display:flex;align-items:center;gap:13px;min-width:0;padding:18px;border:1px solid #e2e8f0;border-radius:17px;background:#fff}
.highlight-icon{display:flex;align-items:center;justify-content:center;flex:0 0 44px;width:44px;height:44px;border-radius:12px;background:#f0f9ff;font-size:21px}
.lowest-card .highlight-icon{background:#f1f5f9}
.highlight-content{flex:1;min-width:0}
.highlight-label{display:block;margin-bottom:6px;color:#64748b;font-size:12px;font-weight:600;line-height:1.5}
.highlight-content h3{margin:0 0 5px;color:#0f172a;font-size:17px;font-weight:700;line-height:1.5;overflow-wrap:anywhere}
.highlight-content p{margin:0;color:#94a3b8;font-size:12px;line-height:1.5}
.highlight-total{display:flex;flex-shrink:0;flex-direction:column;align-items:flex-end;gap:3px}
.highlight-total strong{color:#0284c7;font-size:23px;font-weight:700}
.highlight-total span{color:#94a3b8;font-size:12px}
.lowest-card .highlight-total strong{color:#64748b}

/* PANEL DAN TABEL */
.dashboard-panels{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);align-items:start;gap:18px}
.dashboard-panel{width:100%;min-width:0;max-width:100%;margin-bottom:18px;padding:20px;border:1px solid #e2e8f0;border-radius:17px;background:#fff;box-shadow:0 5px 18px rgba(15,70,120,.04)}
.panel-heading{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;min-width:0;margin-bottom:17px}
.panel-heading>div{min-width:0}
.panel-heading h2{margin:0 0 5px;color:#0f172a;font-size:16px;font-weight:700;font-style:italic;line-height:1.5}
.panel-heading p{margin:0;color:#94a3b8;font-size:12px;line-height:1.6}
.refresh-button{display:inline-flex;align-items:center;justify-content:center;gap:6px;flex-shrink:0;padding:9px 12px;border:1px solid #dbeafe;border-radius:9px;background:#f8fbff;color:#0369a1;font-size:12px;font-weight:600;cursor:pointer}
.refresh-button:hover{background:#e0f2fe}.refresh-button span{font-size:17px}
.count-badge{flex-shrink:0;padding:7px 9px;border:1px solid #bae6fd;border-radius:8px;background:#f0f9ff;color:#0369a1;font-size:11px;font-weight:700}
.dashboard-table-scroll{width:100%;max-width:100%;min-width:0;overflow-x:auto;overscroll-behavior-x:contain}
.dashboard-table{width:100%;min-width:450px;margin:0;border-collapse:separate;border-spacing:0;text-align:left;font-size:12px}
.dashboard-table th{padding:12px 10px;border-top:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;background:#f8fafc;color:#64748b;font-size:11px;font-weight:700;white-space:nowrap}
.dashboard-table th:first-child{border-radius:8px 0 0 0}.dashboard-table th:last-child{border-radius:0 8px 0 0}
.dashboard-table td{padding:13px 10px;border-bottom:1px solid #f1f5f9;color:#475569;vertical-align:middle}
.dashboard-table tbody tr:last-child td{border-bottom:0}.dashboard-table tbody tr:hover td{background:#f8fcff}
.rank-badge{display:inline-flex;align-items:center;justify-content:center;min-width:28px;height:26px;padding:0 6px;border-radius:8px;background:#f1f5f9;color:#64748b;font-size:11px;font-weight:700}
.rank-first{background:#fef3c7;color:#a16207;font-size:15px}
.candidate-number{display:inline-block;padding:5px 8px;border:1px solid #bae6fd;border-radius:7px;background:#f0f9ff;color:#0369a1;font-size:11px;font-weight:700;white-space:nowrap}
.candidate-name{color:#1e293b;font-weight:600;overflow-wrap:anywhere}
.number-column{text-align:center;white-space:nowrap}.vote-number{color:#0369a1;font-size:13px;font-weight:700}.vote-unit{margin-left:3px;color:#94a3b8;font-size:10px}
.percentage-cell{display:flex;align-items:center;gap:7px;min-width:90px}
.percentage-track{position:relative;flex:1;min-width:25px;height:7px;overflow:hidden;border-radius:10px;background:#eaf0f6}
.percentage-fill{height:100%;border-radius:10px;background:linear-gradient(90deg,#0284c7,#22d3ee)}
.percentage-value{min-width:32px;color:#475569;font-size:10px;font-weight:700;text-align:right}
.voter-table{min-width:300px}.voter-table th,.voter-table td{padding-right:8px;padding-left:8px}
.student-name{color:#1e293b!important;font-weight:600;overflow-wrap:anywhere}.class-label{color:#64748b;font-size:11px;white-space:nowrap}
.status-pill{display:inline-flex;align-items:center;gap:5px;padding:6px 8px;border-radius:20px;font-size:10px;font-weight:700;white-space:nowrap}
.status-pill>span{width:6px;height:6px;border-radius:50%;background:currentColor}
.status-done{background:#dcfce7;color:#15803d}.status-pending{background:#f1f5f9;color:#64748b}
.panel-footnote{display:flex;align-items:center;flex-wrap:wrap;gap:12px;padding-top:13px;margin-top:10px;border-top:1px solid #f1f5f9;color:#94a3b8;font-size:11px}
.status-legend{display:inline-flex;align-items:center;gap:5px}.legend-dot{display:inline-block;width:7px;height:7px;border-radius:50%}.done-dot{background:#22c55e}.pending-dot{background:#94a3b8}
.empty-state{padding:28px 10px!important;color:#94a3b8!important;text-align:center!important}
.empty-state>span{display:block;margin-bottom:8px;font-size:22px}.empty-state strong{display:block;color:#475569;font-size:12px}.empty-state p{margin:5px 0 0;color:#94a3b8;font-size:11px}
.dashboard-footer{display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;padding:16px 2px 4px;margin-top:18px;border-top:1px solid #e2e8f0;color:#94a3b8;font-size:11px}
.dashboard-footer strong{color:#0284c7}

/* RESPONSIVE */
@media(max-width:1200px){.admin-dashboard{padding:20px 16px}.stats-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.dashboard-panels{grid-template-columns:minmax(0,1fr)}}
@media(max-width:767px){.admin-dashboard{padding:14px 10px}.main-header{flex-wrap:wrap;gap:8px;padding:10px 14px}.main-header .navbar-nav{flex-wrap:wrap}.main-header .navbar-nav .nav-link{padding:7px 8px;font-size:13px}.dashboard-hero{min-height:0;padding:22px 17px;border-radius:17px}.dashboard-hero h1{font-size:21px}.dashboard-hero p{font-size:12px}.hero-icon{flex-basis:44px;width:44px;height:44px;font-size:20px}.stats-grid{gap:10px}.stat-card{gap:9px;padding:14px 10px}.stat-icon{flex-basis:35px;width:35px;height:35px;font-size:16px}.stat-info strong{font-size:21px}.stat-label{font-size:11px}.stat-caption{font-size:10px}.highlight-grid{grid-template-columns:minmax(0,1fr);gap:10px}.highlight-card{padding:14px}.dashboard-panel{padding:14px 10px}.panel-heading h2{font-size:14px}.dashboard-footer{font-size:10px}}
@media(max-width:420px){.stats-grid{grid-template-columns:minmax(0,1fr)}.hero-icon{display:none}.dashboard-hero h1{font-size:19px}.panel-heading{align-items:flex-start}.refresh-button{padding:7px 8px}.highlight-total strong{font-size:19px}}
</style>
