
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$halamanAktif = $_GET['halaman'] ?? 'dashboardpetugas';

if (!function_exists('amanSidebarPetugas')) {
    function amanSidebarPetugas($teks) {
        return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
    }
}

$menuPetugas = [
    ['halaman' => ['dashboardpetugas', 'dashboard'], 'url' => 'dashboardpetugas', 'ikon' => '📊', 'nama' => 'Dashboard'],
    ['halaman' => ['siswa', 'createsiswa', 'editsiswa', 'showsiswa'], 'url' => 'siswa', 'ikon' => '🎓', 'nama' => 'Data Siswa'],
    ['halaman' => ['guru', 'createguru', 'editguru', 'showguru'], 'url' => 'guru', 'ikon' => '👨‍🏫', 'nama' => 'Data Guru'],
    ['halaman' => ['kandidatadmin', 'createkandidat', 'editkandidat', 'showkandidat'], 'url' => 'kandidatadmin', 'ikon' => '🏆', 'nama' => 'Kelola Kandidat'],
    ['halaman' => ['kategoriadmin', 'createkategori', 'editkategori', 'showkategori'], 'url' => 'kategoriadmin', 'ikon' => '📂', 'nama' => 'Kelola Kategori']
];
?>

<aside class="sidebar-workspace" id="sidebarPetugas" aria-label="Menu petugas">
    <div class="sidebar-brand">
        <a href="index.php?halaman=dashboardpetugas" class="brand-link">
            <span class="brand-title">OSIS Nurul</span>
            <small>Panel Petugas</small>
        </a>
    </div>

    <nav class="sidebar-menu" aria-label="Menu utama">
        <span class="menu-heading">MENU UTAMA</span>
        <?php foreach ($menuPetugas as $menu): ?>
            <a href="index.php?halaman=<?= amanSidebarPetugas($menu['url']); ?>"
               class="menu-link <?= in_array($halamanAktif, $menu['halaman'], true) ? 'active' : ''; ?>"
               <?= in_array($halamanAktif, $menu['halaman'], true) ? 'aria-current="page"' : ''; ?>>
                <span class="menu-icon" aria-hidden="true"><?= $menu['ikon']; ?></span>
                <span class="menu-text"><?= amanSidebarPetugas($menu['nama']); ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">© <?= date('Y'); ?> E-Voting OSIS Nurul</div>
</aside>

<style>
.sidebar-workspace,.sidebar-workspace *{box-sizing:border-box}
.sidebar-workspace{position:fixed;top:0;bottom:0;left:0;z-index:1090;display:flex;flex-direction:column;width:250px;height:100vh;height:100dvh;padding:22px 16px;background:#0f172a;color:#f1f5f9;font-family:Arial,Helvetica,sans-serif;overflow-x:hidden;overflow-y:auto;overscroll-behavior:contain;transition:transform .25s ease,visibility .25s ease}
.sidebar-brand{flex:0 0 auto;margin-bottom:24px;padding:10px 8px 24px;border-bottom:1px solid #ffffff14}
.brand-link{display:flex;flex-direction:column;gap:5px;color:#34d399;text-decoration:none;line-height:1.4}
.brand-title{font-size:25px;font-weight:700}
.brand-link small{color:#94a3b8;font-size:13px;font-weight:400}
.sidebar-menu{display:flex;flex:1 0 auto;flex-direction:column;gap:7px;min-width:0}
.menu-heading{display:block;margin:0 0 10px;padding:0 8px;color:#94a3b8;font-size:12px;font-weight:700;letter-spacing:.5px}
.menu-link{display:flex;align-items:center;gap:10px;width:100%;min-height:46px;padding:11px 12px;border-radius:8px;color:#aebdd0;text-decoration:none;font-size:14px;line-height:1.4;transition:background .2s,color .2s}
.menu-icon{display:inline-flex;align-items:center;justify-content:center;flex:0 0 23px;font-size:17px}
.menu-text{min-width:0;overflow-wrap:anywhere}
.menu-link:hover{background:#ffffff12;color:#fff}
.menu-link.active{background:#059669;color:#fff;font-weight:600}
.sidebar-footer{flex:0 0 auto;margin-top:22px;padding:18px 5px 4px;border-top:1px solid #ffffff14;color:#94a3b8;font-size:11px;line-height:1.6;text-align:center}
@media(min-width:768px){
    body.sidebar-mini.layout-fixed .content-wrapper,body.sidebar-mini.layout-fixed .main-footer{margin-left:250px!important}
}
@media(max-width:767.98px){
    .sidebar-workspace{top:0!important;bottom:0!important;left:0!important;width:min(280px,85vw)!important;height:100vh;height:100dvh;padding:20px 14px;transform:translateX(-105%);visibility:hidden;z-index:1090!important;-webkit-overflow-scrolling:touch;touch-action:pan-y}
    body.sidebar-open .sidebar-workspace{transform:translateX(0);visibility:visible}
    body.sidebar-mini.layout-fixed .content-wrapper,body.sidebar-mini.layout-fixed .main-footer{width:100%!important;margin-left:0!important}
    body.sidebar-mini .content-wrapper{padding-top:60px!important;overflow-x:hidden}
}
</style>
