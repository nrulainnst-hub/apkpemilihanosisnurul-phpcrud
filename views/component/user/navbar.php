<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('amanNavbarUser')) {
    function amanNavbarUser($teks) {
        return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
    }
}

$idUserLogin = (int)($_SESSION['iduser'] ?? 0);
$namaUser = $_SESSION['nama'] ?? $_SESSION['namauser'] ?? $_SESSION['username'] ?? 'Pengguna';
$usernameUser = $_SESSION['username'] ?? '-';
$roleAsli = strtolower((string)($_SESSION['role'] ?? 'petugas'));
$roleUser = ucfirst($roleAsli);
$alamatUser = $_SESSION['alamat'] ?? 'Belum diisi';
$nohpUser = $_SESSION['nohp'] ?? 'Belum diisi';

/* =========================================================
   AMBIL FOTO TERBARU DARI DATABASE
========================================================= */

$fotoUser = 'default.png';

if ($idUserLogin > 0 && isset($koneksi) && $koneksi instanceof mysqli) {
    $stmtFoto = mysqli_prepare(
        $koneksi,
        "SELECT foto FROM user WHERE iduser = ? LIMIT 1"
    );

    if ($stmtFoto) {
        mysqli_stmt_bind_param($stmtFoto, "i", $idUserLogin);
        mysqli_stmt_execute($stmtFoto);
        $hasilFoto = mysqli_stmt_get_result($stmtFoto);

        if ($hasilFoto && $dataFoto = mysqli_fetch_assoc($hasilFoto)) {
            $namaFileFoto = basename(trim((string)($dataFoto['foto'] ?? '')));

            if ($namaFileFoto !== '' && $namaFileFoto !== '.' && $namaFileFoto !== '..') {
                $fotoUser = $namaFileFoto;
                $_SESSION['foto'] = $namaFileFoto;
            }
        }

        mysqli_stmt_close($stmtFoto);
    }
}

/* =========================================================
   PERIKSA FILE FOTO
========================================================= */

$folderFotoUser = __DIR__ . '/../../../assets/images/user/';
$fileFotoUser = $folderFotoUser . $fotoUser;

if (!is_file($fileFotoUser)) {
    $fotoUser = 'default.png';
    $fileFotoUser = $folderFotoUser . $fotoUser;
}

$pathFotoUser = 'assets/images/user/' . rawurlencode($fotoUser);

if (is_file($fileFotoUser)) {
    $pathFotoUser .= '?v=' . filemtime($fileFotoUser);
}
?>

<nav class="fixed-top-navbar" aria-label="Navigasi pengguna">
    <div class="navbar-inner-container">

        <button type="button" class="navbar-menu-toggle" id="navbarMenuToggle"
                aria-label="Buka menu navigasi" aria-expanded="false">
            <i class="fas fa-bars" aria-hidden="true"></i>
        </button>

        <div class="panel-badge">
            <span class="panel-label">Panel <?= amanNavbarUser($roleUser); ?></span>
            <span class="panel-separator">/</span>
            <span class="panel-app-name">E-Voting OSIS Nurul</span>
        </div>

        <div class="profile-wrapper">

            <button type="button" class="profile-trigger" id="profileTrigger"
                    aria-expanded="false" aria-controls="profileDropdown">

                <img src="<?= amanNavbarUser($pathFotoUser); ?>"
                     class="profile-avatar-img"
                     alt="Foto profil pengguna"
                     onerror="this.onerror=null;this.src='assets/images/user/default.png';">

                <span class="profile-text-group">
                    <span class="profile-name-txt"><?= amanNavbarUser($namaUser); ?></span>
                    <span class="profile-role-txt"><?= amanNavbarUser($roleUser); ?></span>
                </span>

                <i class="fas fa-chevron-down profile-chevron"></i>
            </button>

            <div class="profile-dropdown" id="profileDropdown" hidden>

                <div class="profile-dropdown-header">
                    <img src="<?= amanNavbarUser($pathFotoUser); ?>"
                         alt="Foto profil"
                         onerror="this.onerror=null;this.src='assets/images/user/default.png';">

                    <div>
                        <strong><?= amanNavbarUser($namaUser); ?></strong>
                        <span><?= amanNavbarUser($roleUser); ?></span>
                    </div>
                </div>

                <div class="profile-dropdown-body">

                    <div class="profile-detail-item">
                        <i class="fas fa-user"></i>
                        <div>
                            <span>Username</span>
                            <strong><?= amanNavbarUser($usernameUser); ?></strong>
                        </div>
                    </div>

                    <div class="profile-detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <span>Alamat</span>
                            <strong><?= amanNavbarUser($alamatUser); ?></strong>
                        </div>
                    </div>

                    <div class="profile-detail-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <span>Nomor HP</span>
                            <strong><?= amanNavbarUser($nohpUser); ?></strong>
                        </div>
                    </div>

                </div>

                <div class="profile-dropdown-footer">
                    <a href="index.php?halaman=edituser&id=<?= $idUserLogin; ?>"
                       class="profile-edit-btn">
                        <i class="fas fa-user-edit"></i>
                        Edit Profil
                    </a>
                </div>

            </div>

            <a href="index.php?halaman=logout" class="logout-btn-custom"
               onclick="return confirm('Apakah Anda yakin ingin keluar?');">
                <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                <span>Logout</span>
            </a>

        </div>
    </div>
</nav>

<style>
.fixed-top-navbar,.fixed-top-navbar *{box-sizing:border-box}
.fixed-top-navbar{position:fixed;top:0;left:260px;right:0;height:65px;padding:0 22px;background:#fff;border-bottom:1px solid #e2e8f0;box-shadow:0 2px 8px #0f172a08;font-family:Arial,Helvetica,sans-serif;z-index:1100}
.navbar-inner-container{display:flex;align-items:center;justify-content:space-between;gap:12px;width:100%;height:100%;min-width:0}
.navbar-menu-toggle{display:none;align-items:center;justify-content:center;flex:0 0 42px;width:42px;height:42px;padding:0;border:1px solid #dbe5ef;border-radius:9px;background:#f0f9ff;color:#0284c7;font-size:20px;cursor:pointer;touch-action:manipulation}
.panel-badge{display:flex;align-items:center;gap:8px;flex:1;min-width:0;color:#64748b;font-size:13px;white-space:nowrap}
.panel-label{color:#0284c7;font-weight:700}
.panel-separator{color:#cbd5e1}
.panel-app-name{overflow:hidden;text-overflow:ellipsis}
.profile-wrapper{position:relative;display:flex;align-items:center;gap:10px;min-width:0}
.profile-trigger{display:flex;align-items:center;gap:9px;padding:5px 8px;border:0;border-radius:10px;background:transparent;cursor:pointer;text-align:right}
.profile-trigger:hover{background:#f0f9ff}
.profile-avatar-img{display:block;width:38px;height:38px;flex:0 0 38px;border:2px solid #e0f2fe;border-radius:50%;object-fit:cover}
.profile-text-group{display:flex;flex-direction:column;min-width:0;max-width:160px}
.profile-name-txt{overflow:hidden;color:#1e293b;font-size:13px;font-weight:700;text-overflow:ellipsis;white-space:nowrap}
.profile-role-txt{color:#64748b;font-size:11px}
.profile-chevron{color:#94a3b8;font-size:10px;transition:transform .2s}
.profile-trigger[aria-expanded="true"] .profile-chevron{transform:rotate(180deg)}
.profile-dropdown{position:absolute;top:calc(100% + 12px);right:0;width:290px;max-width:calc(100vw - 20px);overflow:hidden;border:1px solid #e2e8f0;border-radius:14px;background:#fff;box-shadow:0 14px 35px #0f172a20;z-index:1200}
.profile-dropdown[hidden]{display:none!important}
.profile-dropdown-header{display:flex;align-items:center;gap:13px;padding:18px;background:linear-gradient(135deg,#eff8ff,#fff);border-bottom:1px solid #e2e8f0}
.profile-dropdown-header img{width:52px;height:52px;flex:0 0 52px;border:2px solid #bae6fd;border-radius:50%;object-fit:cover}
.profile-dropdown-header div{display:flex;flex-direction:column;min-width:0;gap:5px}
.profile-dropdown-header strong{overflow:hidden;color:#1e293b;font-size:14px;text-overflow:ellipsis;white-space:nowrap}
.profile-dropdown-header span{color:#0284c7;font-size:12px}
.profile-dropdown-body{display:flex;flex-direction:column;gap:15px;padding:17px 18px}
.profile-detail-item{display:flex;align-items:flex-start;gap:12px}
.profile-detail-item>i{width:17px;margin-top:3px;color:#0284c7;text-align:center}
.profile-detail-item div{display:flex;flex-direction:column;gap:4px;min-width:0}
.profile-detail-item span{color:#94a3b8;font-size:11px}
.profile-detail-item strong{overflow-wrap:anywhere;color:#334155;font-size:12px;font-weight:600}
.profile-dropdown-footer{padding:13px 18px;border-top:1px solid #e2e8f0;background:#f8fafc}
.profile-edit-btn{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:11px;border-radius:9px;background:linear-gradient(90deg,#0284c7,#06b6d4);color:#fff!important;font-size:13px;font-weight:700;text-decoration:none!important}
.profile-edit-btn:hover{filter:brightness(.94)}
.logout-btn-custom{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:36px;padding:8px 12px;border:1px solid #fecaca;border-radius:9px;background:#fff5f5;color:#dc2626!important;font-size:12px;font-weight:600;text-decoration:none!important;white-space:nowrap}
body.sidebar-mini .main-header{display:none!important}
body.sidebar-mini .content-wrapper{box-sizing:border-box;min-width:0;max-width:100%;padding-top:65px!important;margin-top:0!important}
.sidebar-mobile-overlay{display:none}

@media(max-width:1000px) and (min-width:768px){
.fixed-top-navbar{padding:0 14px}
.profile-text-group{max-width:120px}
}

@media(max-width:767.98px){
.fixed-top-navbar{left:0!important;right:0!important;width:100%!important;height:60px;padding:0 8px;z-index:1100!important}
.navbar-inner-container{gap:7px}
.navbar-menu-toggle{display:inline-flex!important;position:relative;z-index:1102!important;min-width:44px;min-height:44px}
.panel-badge{gap:5px;font-size:11px}
.panel-separator{display:none}
.profile-wrapper{gap:5px}
.profile-trigger{gap:5px;padding:4px}
.profile-avatar-img{width:30px;height:30px;flex-basis:30px}
.profile-text-group{display:none}
.profile-dropdown{top:calc(100% + 10px);right:0;width:280px}
.logout-btn-custom{min-height:32px;gap:5px;padding:6px 8px;font-size:11px}
body.sidebar-mini .content-wrapper{padding-top:60px!important;margin-left:0!important;width:100%!important}

body.sidebar-mini .sidebar-workspace,
body.sidebar-mini #sidebarAdmin,
body.sidebar-mini #sidebarPetugas,
body.sidebar-mini .main-sidebar{
position:fixed!important;top:0!important;bottom:0!important;left:0!important;
width:min(280px,85vw)!important;max-width:85vw!important;height:100vh!important;height:100dvh!important;
margin:0!important;overflow-x:hidden!important;overflow-y:auto!important;
transform:translateX(-105%)!important;visibility:hidden;
z-index:1090!important;background:#0f172a!important;
transition:transform .25s ease,visibility .25s ease;
}

body.sidebar-open .sidebar-workspace,
body.sidebar-open #sidebarAdmin,
body.sidebar-open #sidebarPetugas,
body.sidebar-open .main-sidebar{
transform:translateX(0)!important;
visibility:visible!important;
}

.sidebar-mobile-overlay{display:block;position:fixed!important;inset:0!important;z-index:1080!important;background:rgba(15,23,42,.55);opacity:0;visibility:hidden;pointer-events:none;transition:opacity .2s,visibility .2s}
body.sidebar-open .sidebar-mobile-overlay{opacity:1;visibility:visible;pointer-events:auto}
body.sidebar-open{overflow:hidden!important}
}

@media(prefers-reduced-motion:reduce){
.fixed-top-navbar,.sidebar-mobile-overlay,.sidebar-workspace,.main-sidebar{transition:none!important}
}
</style>

<script>
(function () {
    if (window.navbarHPHandlerTerpasang) return;
    window.navbarHPHandlerTerpasang = true;

    function cariSidebar() {
        return document.getElementById('sidebarAdmin')
            || document.getElementById('sidebarPetugas')
            || document.querySelector('.sidebar-workspace')
            || document.querySelector('.main-sidebar');
    }

    function siapkanOverlay() {
        let overlay = document.getElementById('sidebarMobileOverlay');

        if (!overlay) {
            overlay = document.createElement('div');
            overlay.id = 'sidebarMobileOverlay';
            overlay.className = 'sidebar-mobile-overlay';
            document.body.appendChild(overlay);
        }

        return overlay;
    }

    function ubahMenu(buka) {
        const sidebar = cariSidebar();
        const tombol = document.getElementById('navbarMenuToggle');

        if (!sidebar || !tombol) return;

        siapkanOverlay();
        document.body.classList.toggle('sidebar-open', buka);
        tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
        tombol.setAttribute('aria-label', buka ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        tombol.innerHTML = buka
            ? '<i class="fas fa-times" aria-hidden="true"></i>'
            : '<i class="fas fa-bars" aria-hidden="true"></i>';
    }

    function tutupProfil() {
        const tombol = document.getElementById('profileTrigger');
        const dropdown = document.getElementById('profileDropdown');

        if (tombol && dropdown) {
            dropdown.hidden = true;
            tombol.setAttribute('aria-expanded', 'false');
        }
    }

    document.addEventListener('click', function (e) {
        const tombolProfil = e.target.closest('#profileTrigger');
        const dropdown = document.getElementById('profileDropdown');

        if (tombolProfil && dropdown) {
            const buka = dropdown.hidden;
            dropdown.hidden = !buka;
            tombolProfil.setAttribute('aria-expanded', buka ? 'true' : 'false');
            return;
        }

        if (dropdown && !dropdown.contains(e.target)) {
            tutupProfil();
        }

        const tombolMenu = e.target.closest('#navbarMenuToggle');

        if (tombolMenu) {
            e.preventDefault();
            e.stopPropagation();

            if (window.innerWidth <= 767.98) {
                ubahMenu(!document.body.classList.contains('sidebar-open'));
            }
            return;
        }

        if (e.target.closest('#sidebarMobileOverlay')) {
            ubahMenu(false);
            return;
        }

        const sidebar = cariSidebar();

        if (sidebar && sidebar.contains(e.target) && e.target.closest('a')) {
            if (window.innerWidth <= 767.98) ubahMenu(false);
        }
    }, true);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            tutupProfil();
            ubahMenu(false);
        }
    });

    window.addEventListener('resize', function () {
        tutupProfil();
        if (window.innerWidth > 767.98) ubahMenu(false);
    });
})();
</script>