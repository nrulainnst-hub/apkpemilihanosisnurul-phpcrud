
<?php
$halamanAktif = $_GET['halaman'] ?? 'dashboardadmin';

if (!function_exists('aktifSidebarAdmin')) {
    function aktifSidebarAdmin($halaman, $daftarHalaman) {
        return in_array($halaman, $daftarHalaman, true) ? 'active' : '';
    }
}
?>

<aside class="sidebar-workspace" id="sidebarAdmin" aria-label="Sidebar admin">
    <div class="sidebar-brand">
        <a href="index.php?halaman=dashboardadmin" class="brand-link">
            <span>OSIS Nurul</span>
            <small>E-Voting System</small>
        </a>
    </div>

    <nav class="sidebar-menu">
        <small class="menu-heading">MENU UTAMA</small>
        <a href="index.php?halaman=dashboardadmin" class="menu-link <?= aktifSidebarAdmin($halamanAktif, ['dashboardadmin','dashboard','home']); ?>"><span>📊</span> Dashboard</a>
        <a href="index.php?halaman=user" class="menu-link <?= aktifSidebarAdmin($halamanAktif, ['user','createuser','edituser','showuser']); ?>"><span>🔐</span> Data admin / petugas</a>
        <a href="index.php?halaman=siswa" class="menu-link <?= aktifSidebarAdmin($halamanAktif, ['siswa','createsiswa','editsiswa','showsiswa']); ?>"><span>🎓</span> Data Siswa</a>
        <a href="index.php?halaman=guru" class="menu-link <?= aktifSidebarAdmin($halamanAktif, ['guru','createguru','editguru','showguru']); ?>"><span>👨‍🏫</span> Data Guru</a>
        <a href="index.php?halaman=kandidatadmin" class="menu-link <?= aktifSidebarAdmin($halamanAktif, ['kandidatadmin','createkandidat','editkandidat','showkandidat']); ?>"><span>🏆</span> Kelola Kandidat</a>
        <a href="index.php?halaman=kategoriadmin" class="menu-link <?= aktifSidebarAdmin($halamanAktif, ['kategoriadmin','createkategori','editkategori','showkategori']); ?>"><span>📂</span> Kelola Kategori</a>

        <small class="menu-heading menu-section">PEMILIHAN</small>
        <a href="index.php?halaman=pemilihan" class="menu-link <?= aktifSidebarAdmin($halamanAktif, ['pemilihan','createpemilihan','editpemilihan','showpemilihan']); ?>"><span>🗳️</span> Data Pemilihan</a>
        <a href="index.php?halaman=detailpemilihan" class="menu-link <?= aktifSidebarAdmin($halamanAktif, ['detailpemilihan','createdetailpemilihan','editdetailpemilihan','showdetailpemilihan']); ?>"><span>📋</span> Detail Pemilihan</a>

        <small class="menu-heading menu-section">REKAPITULASI</small>
        <a href="index.php?halaman=hasilpemilihan" class="menu-link <?= aktifSidebarAdmin($halamanAktif, ['hasilpemilihan']); ?>"><span>📑</span> Hasil Pemilihan</a>
    </nav>

    <div class="sidebar-footer">© E-Voting OSIS Nurul</div>
</aside>

<style>
.sidebar-workspace,.sidebar-workspace *{box-sizing:border-box}
.sidebar-workspace{position:fixed;top:0;bottom:0;left:0;z-index:1090;display:flex;flex-direction:column;width:250px;height:100vh;height:100dvh;padding:22px 16px;background:#0f172a;color:#f1f5f9;font-family:Arial,Helvetica,sans-serif;overflow-x:hidden;overflow-y:auto;overscroll-behavior:contain;transition:transform .25s ease,visibility .25s ease}
.sidebar-brand{flex:0 0 auto;margin-bottom:20px;padding:0 10px 20px;border-bottom:1px solid #ffffff14}
.brand-link{display:flex;flex-direction:column;gap:5px;color:#38bdf8;font-size:21px;font-weight:700;text-decoration:none}
.brand-link small{color:#94a3b8;font-size:12px;font-weight:400;letter-spacing:.3px}
.sidebar-menu{display:flex;flex:1 0 auto;flex-direction:column;gap:5px;min-width:0}
.menu-heading{display:block;margin:0 0 7px;padding:0 9px;color:#94a3b8;font-size:11px;font-weight:700;letter-spacing:.7px}
.menu-section{margin-top:17px}
.menu-link{display:flex;align-items:center;gap:10px;width:100%;min-height:43px;padding:10px;border-radius:8px;color:#cbd5e1;font-size:13px;line-height:1.4;text-decoration:none;overflow-wrap:anywhere;transition:background .2s,color .2s}
.menu-link span{display:inline-flex;align-items:center;justify-content:center;flex:0 0 22px;font-size:16px}
.menu-link:hover{background:#ffffff12;color:#fff}
.menu-link.active{background:#059669;color:#fff;font-weight:600}
.sidebar-footer{flex:0 0 auto;margin-top:22px;padding:16px 4px 2px;border-top:1px solid #ffffff14;color:#94a3b8;font-size:11px;text-align:center}
@media(min-width:768px){
    body.sidebar-mini.layout-fixed .content-wrapper,body.sidebar-mini.layout-fixed .main-footer{margin-left:250px!important}
    body.sidebar-mini .content-wrapper{padding-top:65px!important;min-width:0;width:auto;max-width:none;overflow-x:hidden}
}
@media(max-width:767.98px){
    .sidebar-workspace{top:0!important;bottom:0!important;left:0!important;width:min(280px,85vw)!important;height:100vh;height:100dvh;padding:20px 14px;transform:translateX(-105%);visibility:hidden;z-index:1090!important}
    body.sidebar-open .sidebar-workspace{transform:translateX(0);visibility:visible}
    body.sidebar-mini.layout-fixed .content-wrapper,body.sidebar-mini.layout-fixed .main-footer{margin-left:0!important;width:100%!important}
    body.sidebar-mini .content-wrapper{padding-top:60px!important;overflow-x:hidden}
}
</style>
