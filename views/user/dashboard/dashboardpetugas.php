<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($koneksi) || !$koneksi) require_once __DIR__ . '/../../../proses/koneksi.php';

if (!function_exists('amanDashboardPetugas')) {
    function amanDashboardPetugas($nilai) {
        return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
    }
}

$jmlSiswa = $jmlGuru = $siswaSudah = $guruSudah = 0;
$dataSiswaStatus = $dataGuruStatus = [];
$errorDashboardPetugas = false;

if (isset($koneksi) && $koneksi) {
    $queries = [
        'siswa' => "SELECT COUNT(*) total FROM siswa",
        'guru' => "SELECT COUNT(*) total FROM guru",
        'siswa_sudah' => "SELECT COUNT(*) total FROM siswa WHERE LOWER(TRIM(statuspemilih))='sudah'",
        'guru_sudah' => "SELECT COUNT(*) total FROM guru WHERE LOWER(TRIM(statuspemilih))='sudah'"
    ];

    foreach ($queries as $key => $sql) {
        $hasil = mysqli_query($koneksi, $sql);
        if (!$hasil) {
            $errorDashboardPetugas = true;
            continue;
        }

        $nilai = (int)(mysqli_fetch_assoc($hasil)['total'] ?? 0);

        if ($key === 'siswa') $jmlSiswa = $nilai;
        elseif ($key === 'guru') $jmlGuru = $nilai;
        elseif ($key === 'siswa_sudah') $siswaSudah = $nilai;
        elseif ($key === 'guru_sudah') $guruSudah = $nilai;
    }

    $hasil = mysqli_query($koneksi, "SELECT namasiswa, kelas, statuspemilih FROM siswa ORDER BY namasiswa ASC LIMIT 15");
    if ($hasil) {
        while ($baris = mysqli_fetch_assoc($hasil)) $dataSiswaStatus[] = $baris;
    } else $errorDashboardPetugas = true;

    $hasil = mysqli_query($koneksi, "SELECT namaguru, statuspemilih FROM guru ORDER BY namaguru ASC LIMIT 10");
    if ($hasil) {
        while ($baris = mysqli_fetch_assoc($hasil)) $dataGuruStatus[] = $baris;
    } else $errorDashboardPetugas = true;
} else {
    $errorDashboardPetugas = true;
}

$totalPemilih = $jmlSiswa + $jmlGuru;
$sudahMemilih = $siswaSudah + $guruSudah;
$belumMemilih = max(0, $totalPemilih - $sudahMemilih);
$persentaseMemilih = $totalPemilih > 0 ? min(100, round($sudahMemilih / $totalPemilih * 100)) : 0;
$namaPetugas = $_SESSION['nama'] ?? $_SESSION['namauser'] ?? $_SESSION['username'] ?? 'Petugas';
?>

<style>
.petugas-dashboard,.petugas-dashboard *{box-sizing:border-box}
.petugas-dashboard{width:100%;max-width:100%;min-width:0;margin:0;padding:24px;color:#1e293b;font:14px/1.6 Arial,Helvetica,sans-serif;overflow-wrap:anywhere}
.petugas-dashboard h1,.petugas-dashboard h2{font-style:normal;font-weight:600}
.petugas-dashboard .pd-hero{display:flex;align-items:center;justify-content:space-between;gap:16px;width:100%;min-width:0;padding:24px;margin:0 0 18px;border:1px solid #bae6fd;border-radius:14px;background:linear-gradient(120deg,#eff6ff,#ecfeff)}
.petugas-dashboard .pd-hero-content{flex:1;min-width:0}
.petugas-dashboard .pd-hero h1{margin:8px 0;color:#123653;font-size:clamp(20px,2vw,28px);line-height:1.4;overflow-wrap:anywhere}
.petugas-dashboard .pd-hero p{margin:0;color:#64748b;font-size:13px}
.petugas-dashboard .pd-label{color:#0369a1;font-size:11px;font-weight:700;letter-spacing:.6px}
.petugas-dashboard .pd-hero-icon{display:grid;place-items:center;flex:0 0 52px;width:52px;height:52px;border:1px solid #bae6fd;border-radius:13px;background:#fff;font-size:23px}
.petugas-dashboard .pd-alert{padding:12px 15px;margin-bottom:16px;border:1px solid #fde68a;border-radius:10px;background:#fffbeb;color:#92400e}
.petugas-dashboard .pd-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;width:100%;margin:0 0 18px}
.petugas-dashboard .pd-stat{display:flex;align-items:center;gap:12px;min-width:0;padding:18px;border:1px solid #e2e8f0;border-radius:13px;background:#fff;box-shadow:0 3px 12px #0f172a06}
.petugas-dashboard .pd-icon{display:grid;place-items:center;flex:0 0 42px;width:42px;height:42px;border-radius:11px;font-size:20px}
.petugas-dashboard .pd-green{background:#dcfce7;color:#15803d}.petugas-dashboard .pd-blue{background:#e0f2fe;color:#0369a1}.petugas-dashboard .pd-amber{background:#fef3c7;color:#b45309}
.petugas-dashboard .pd-stat-info{flex:1;min-width:0}
.petugas-dashboard .pd-stat-label,.petugas-dashboard .pd-stat-note{display:block;overflow-wrap:anywhere}
.petugas-dashboard .pd-stat-label{color:#64748b;font-size:12px}
.petugas-dashboard .pd-stat-value{display:block;margin:3px 0;color:#0f172a;font-size:25px;font-weight:700;line-height:1.3}
.petugas-dashboard .pd-stat-note{color:#94a3b8;font-size:11px}
.petugas-dashboard .pd-progress,.petugas-dashboard .pd-panel{width:100%;min-width:0;max-width:100%;padding:20px;margin:0 0 18px;border:1px solid #e2e8f0;border-radius:13px;background:#fff;box-shadow:0 3px 12px #0f172a06}
.petugas-dashboard .pd-progress-head,.petugas-dashboard .pd-panel-head{display:flex;align-items:center;justify-content:space-between;gap:12px;min-width:0;margin-bottom:14px}
.petugas-dashboard .pd-progress h2,.petugas-dashboard .pd-panel h2{margin:0 0 4px;color:#123653;font-size:15px;line-height:1.5}
.petugas-dashboard .pd-panel-head>div{min-width:0}
.petugas-dashboard .pd-panel-head p{margin:0;color:#94a3b8;font-size:11px}
.petugas-dashboard .pd-percent{flex-shrink:0;color:#15803d;font-weight:700}
.petugas-dashboard .pd-track{width:100%;height:9px;overflow:hidden;border-radius:20px;background:#f1f5f9}
.petugas-dashboard .pd-fill{height:100%;border-radius:20px;background:linear-gradient(90deg,#16a34a,#22d3ee)}
.petugas-dashboard .pd-caption{margin:8px 0 0;color:#94a3b8;font-size:11px}
.petugas-dashboard .pd-count{flex-shrink:0;padding:5px 9px;border:1px solid #bae6fd;border-radius:7px;background:#f0f9ff;color:#0369a1;font-size:10px;font-weight:700}
.petugas-dashboard .pd-table-wrap{width:100%;max-width:100%;min-width:0;overflow-x:auto;overscroll-behavior-x:contain}
.petugas-dashboard .pd-table{width:100%;min-width:420px;margin:0;border-collapse:collapse;text-align:left;font-size:12px}
.petugas-dashboard .pd-table th{padding:11px 12px;border-bottom:1px solid #e2e8f0;background:#f8fafc;color:#64748b;font-size:10px;font-weight:700;white-space:nowrap}
.petugas-dashboard .pd-table td{padding:12px;border-bottom:1px solid #f1f5f9;color:#475569;vertical-align:middle}
.petugas-dashboard .pd-table tbody tr:last-child td{border-bottom:0}
.petugas-dashboard .pd-table tbody tr:hover td{background:#f8fcff}
.petugas-dashboard .pd-name{color:#1e293b;font-weight:600}
.petugas-dashboard .pd-class{display:inline-block;padding:4px 7px;border-radius:6px;background:#f1f5f9;color:#64748b;white-space:nowrap}
.petugas-dashboard .pd-status{display:inline-flex;align-items:center;gap:6px;padding:5px 8px;border-radius:20px;font-size:10px;font-weight:700;white-space:nowrap}
.petugas-dashboard .pd-status:before{content:"";width:6px;height:6px;flex-shrink:0;border-radius:50%;background:currentColor}
.petugas-dashboard .pd-done{background:#dcfce7;color:#15803d}.petugas-dashboard .pd-pending{background:#f1f5f9;color:#64748b}
.petugas-dashboard .pd-empty{padding:22px!important;text-align:center;color:#94a3b8!important}
.petugas-dashboard .pd-footer{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;padding:14px 2px 4px;border-top:1px solid #e2e8f0;color:#94a3b8;font-size:11px}
.petugas-dashboard .pd-footer strong{color:#0369a1}
@media(max-width:1100px){.petugas-dashboard{padding:20px 16px}.petugas-dashboard .pd-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.petugas-dashboard .pd-stat:last-child{grid-column:1/-1}}
@media(max-width:767px){.petugas-dashboard{padding:15px 12px}.petugas-dashboard .pd-hero{padding:18px 15px}.petugas-dashboard .pd-hero-icon{flex-basis:42px;width:42px;height:42px;font-size:19px}.petugas-dashboard .pd-stats{gap:10px}.petugas-dashboard .pd-stat{gap:9px;padding:14px 11px}.petugas-dashboard .pd-icon{flex-basis:34px;width:34px;height:34px;font-size:16px}.petugas-dashboard .pd-stat-label{font-size:11px}.petugas-dashboard .pd-stat-value{font-size:22px}.petugas-dashboard .pd-stat-note{font-size:10px}.petugas-dashboard .pd-progress,.petugas-dashboard .pd-panel{padding:15px 12px}.petugas-dashboard .pd-panel-head{align-items:flex-start}.petugas-dashboard .pd-table{min-width:400px}}
@media(max-width:480px){.petugas-dashboard{padding:12px 9px}.petugas-dashboard .pd-hero{padding:16px 13px}.petugas-dashboard .pd-hero h1{font-size:20px}.petugas-dashboard .pd-hero-icon{display:none}.petugas-dashboard .pd-stats{grid-template-columns:minmax(0,1fr)}.petugas-dashboard .pd-stat:last-child{grid-column:auto}.petugas-dashboard .pd-stat{padding:13px}.petugas-dashboard .pd-progress-head,.petugas-dashboard .pd-panel-head{gap:8px}.petugas-dashboard .pd-progress h2,.petugas-dashboard .pd-panel h2{font-size:14px}.petugas-dashboard .pd-count{font-size:9px}.petugas-dashboard .pd-footer{align-items:flex-start;flex-direction:column}}
</style>

<div class="petugas-dashboard">
    <section class="pd-hero">
        <div class="pd-hero-content">
            <span class="pd-label">PETUGAS WORKSPACE</span>
            <h1>Selamat datang, <?= amanDashboardPetugas($namaPetugas); ?>!</h1>
            <p>Panel pemantauan status pemilih E-Voting OSIS Nurul.</p>
        </div>
        <div class="pd-hero-icon" aria-hidden="true">🗳️</div>
    </section>

    <?php if ($errorDashboardPetugas): ?>
        <div class="pd-alert">Sebagian data belum berhasil dimuat. Periksa koneksi database dan nama tabel.</div>
    <?php endif; ?>

    <section class="pd-stats">
        <article class="pd-stat"><div class="pd-icon pd-green">🎓</div><div class="pd-stat-info"><span class="pd-stat-label">Total pemilih</span><strong class="pd-stat-value"><?= number_format($totalPemilih,0,',','.'); ?></strong><span class="pd-stat-note">Siswa dan guru terdaftar</span></div></article>
        <article class="pd-stat"><div class="pd-icon pd-blue">✓</div><div class="pd-stat-info"><span class="pd-stat-label">Sudah memilih</span><strong class="pd-stat-value"><?= number_format($sudahMemilih,0,',','.'); ?></strong><span class="pd-stat-note">Siswa <?= number_format($siswaSudah); ?> · Guru <?= number_format($guruSudah); ?></span></div></article>
        <article class="pd-stat"><div class="pd-icon pd-amber">⏳</div><div class="pd-stat-info"><span class="pd-stat-label">Belum memilih</span><strong class="pd-stat-value"><?= number_format($belumMemilih,0,',','.'); ?></strong><span class="pd-stat-note">Belum menggunakan hak suara</span></div></article>
    </section>

    <section class="pd-progress">
        <div class="pd-progress-head"><h2>Progres pemungutan suara</h2><span class="pd-percent"><?= $persentaseMemilih; ?>%</span></div>
        <div class="pd-track"><div class="pd-fill" style="width:<?= $persentaseMemilih; ?>%"></div></div>
        <p class="pd-caption"><?= number_format($sudahMemilih); ?> dari <?= number_format($totalPemilih); ?> pemilih tercatat sudah memilih.</p>
    </section>

    <section class="pd-panel">
        <div class="pd-panel-head"><div><h2>Pantauan status pemilih siswa</h2><p>Ringkasan maksimal 15 siswa</p></div><span class="pd-count"><?= count($dataSiswaStatus); ?> siswa</span></div>
        <div class="pd-table-wrap"><table class="pd-table"><thead><tr><th>Nama siswa</th><th>Kelas</th><th>Status hak suara</th></tr></thead><tbody>
        <?php if ($dataSiswaStatus): foreach ($dataSiswaStatus as $ds): $status = strtolower(trim((string)($ds['statuspemilih'] ?? ''))); ?>
            <tr><td class="pd-name"><?= amanDashboardPetugas($ds['namasiswa'] ?? '-'); ?></td><td><span class="pd-class"><?= amanDashboardPetugas($ds['kelas'] ?? '-'); ?></span></td><td><span class="pd-status <?= $status === 'sudah' ? 'pd-done' : 'pd-pending'; ?>"><?= $status === 'sudah' ? 'Sudah memilih' : 'Belum memilih'; ?></span></td></tr>
        <?php endforeach; else: ?><tr><td colspan="3" class="pd-empty">Belum ada data siswa.</td></tr><?php endif; ?>
        </tbody></table></div>
    </section>

    <section class="pd-panel">
        <div class="pd-panel-head"><div><h2>Pantauan status pemilih guru</h2><p>Ringkasan maksimal 10 guru</p></div><span class="pd-count"><?= count($dataGuruStatus); ?> guru</span></div>
        <div class="pd-table-wrap"><table class="pd-table"><thead><tr><th>Nama guru</th><th>Status hak suara</th></tr></thead><tbody>
        <?php if ($dataGuruStatus): foreach ($dataGuruStatus as $dg): $status = strtolower(trim((string)($dg['statuspemilih'] ?? ''))); ?>
            <tr><td class="pd-name"><?= amanDashboardPetugas($dg['namaguru'] ?? '-'); ?></td><td><span class="pd-status <?= $status === 'sudah' ? 'pd-done' : 'pd-pending'; ?>"><?= $status === 'sudah' ? 'Sudah memilih' : 'Belum memilih'; ?></span></td></tr>
        <?php endforeach; else: ?><tr><td colspan="2" class="pd-empty">Belum ada data guru.</td></tr><?php endif; ?>
        </tbody></table></div>
    </section>

    <footer class="pd-footer"><span>© <?= date('Y'); ?> <strong>E-Voting OSIS Nurul</strong></span><span>Dashboard petugas</span></footer>
</div>