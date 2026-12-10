<?php
/*
|--------------------------------------------------------------------------
| NAVBAR TAMU E-VOTING OSIS NURUL
| File: views/component/tamu/navbar.php
|--------------------------------------------------------------------------
*/

$menuTamu = [
    ['judul' => 'Home', 'halaman' => 'home'],
    ['judul' => 'Kandidat', 'halaman' => 'kandidat'],
    ['judul' => 'Kategori', 'halaman' => 'kategori'],
    ['judul' => 'Tentang', 'halaman' => 'tentang'],
    ['judul' => 'Kontak', 'halaman' => 'kontak']
];

$halamanAktif = $halaman ?? ($_GET['halaman'] ?? 'home');
$kategoriAktif = strtolower(trim((string) ($_GET['kategori'] ?? '')));

$menuKategoriAktif = (
    $halamanAktif === 'kategori'
    || (
        $halamanAktif === 'kandidat'
        && in_array($kategoriAktif, ['ketua', 'wakil', 'wakil ketua'], true)
    )
);
?>

<style>
.navbar-tamu-custom,.navbar-tamu-custom *{box-sizing:border-box}
.navbar-tamu-custom{width:100%;padding:12px 4%;background:#fff;box-shadow:0 3px 15px rgba(0,70,110,.10);position:relative;z-index:1000;font-family:Arial,Helvetica,sans-serif}
.navbar-tamu-custom .navbar-inner{max-width:1450px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:20px}
.navbar-tamu-custom a{text-decoration:none!important}
.navbar-tamu-custom .brand{display:flex;align-items:center;gap:12px;flex-shrink:0;color:#173c59;font-size:21px;font-weight:700}
.navbar-tamu-custom .brand-logo{width:48px;height:48px;border-radius:15px;display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;background:#fff;box-shadow:0 4px 12px rgba(2,132,199,.12)}
.navbar-tamu-custom .brand-logo img{display:block;width:100%;height:100%;object-fit:contain;border-radius:inherit}
.navbar-tamu-custom .brand-highlight{color:#079bd0}
.navbar-tamu-custom .menu-area{display:flex;align-items:center;justify-content:flex-end;gap:20px;flex:1}
.navbar-tamu-custom .menu-links{display:flex;align-items:center;justify-content:center;gap:4px;list-style:none!important;margin:0;padding:0}
.navbar-tamu-custom .menu-links li{list-style:none!important;margin:0;padding:0}
.navbar-tamu-custom .menu-links a{display:block;padding:12px 15px;border-radius:11px;color:#52677b;font-size:15px;font-weight:600;white-space:nowrap}
.navbar-tamu-custom .menu-links a:hover,.navbar-tamu-custom .menu-links a.active{color:#0284c7;background:#e8f7ff}
.navbar-tamu-custom .login-area{display:flex;align-items:center;gap:9px;flex-shrink:0}
.navbar-tamu-custom .login-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:12px 15px;border-radius:11px;font-size:14px;font-weight:700;white-space:nowrap;transition:.2s}
.navbar-tamu-custom .login-pemilih{color:#fff;background:linear-gradient(110deg,#0284c7,#16b9d2);border:1px solid #0ba4ce}
.navbar-tamu-custom .login-pemilih:hover{color:#fff;background:#0369a1}
.navbar-tamu-custom .login-user{color:#0284c7;background:#fff;border:1px solid #0284c7}
.navbar-tamu-custom .login-user:hover{color:#fff;background:#0284c7}
.navbar-tamu-custom .menu-toggle{display:none;width:43px;height:43px;border:1px solid #d6eaf5;border-radius:10px;background:#fff;color:#0284c7;font-size:22px;cursor:pointer}
@media(max-width:1100px){
.navbar-tamu-custom .navbar-inner{flex-wrap:wrap}
.navbar-tamu-custom .menu-toggle{display:flex;align-items:center;justify-content:center;margin-left:auto}
.navbar-tamu-custom .menu-area{display:none;width:100%;flex:0 0 100%;align-items:stretch;flex-direction:column;gap:15px;padding-top:15px;border-top:1px solid #edf2f7}
.navbar-tamu-custom .menu-area.menu-terbuka{display:flex}
.navbar-tamu-custom .menu-links{width:100%;align-items:stretch;flex-direction:column}
.navbar-tamu-custom .menu-links a{width:100%;padding:12px 14px}
.navbar-tamu-custom .login-area{width:100%;flex-wrap:wrap}
.navbar-tamu-custom .login-btn{flex:1}
}
@media(max-width:480px){
.navbar-tamu-custom{padding:10px 4%}
.navbar-tamu-custom .brand{font-size:16px;gap:8px}
.navbar-tamu-custom .brand-logo{width:40px;height:40px;border-radius:12px}
.navbar-tamu-custom .menu-toggle{width:39px;height:39px}
.navbar-tamu-custom .login-btn{padding:11px 8px;font-size:12px}
}
</style>

<nav class="navbar-tamu-custom">
    <div class="navbar-inner">

        <a href="index.php?halaman=home" class="brand">
            <span class="brand-logo">
                <img src="assets/images/slider/slider5.jpg"
                     alt="Logo E-Voting OSIS Nurul"
                     onerror="this.onerror=null;this.src='assets/images/slider5.jpg';">
            </span>

            <span>
                E-voting <span class="brand-highlight">OSIS nurul</span>
            </span>
        </a>

        <button type="button" class="menu-toggle"
                id="tombolMenuTamu"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="menuNavigasiTamu">
            <i class="fas fa-bars"></i>
        </button>

        <div class="menu-area" id="menuNavigasiTamu">
            <ul class="menu-links">
                <?php foreach ($menuTamu as $menu): ?>
                    <?php
                    if ($menu['halaman'] === 'kategori') {
                        $kelasAktif = $menuKategoriAktif ? 'active' : '';
                    } elseif ($menu['halaman'] === 'kandidat') {
                        $kelasAktif = (
                            $halamanAktif === 'kandidat' && !$menuKategoriAktif
                        ) ? 'active' : '';
                    } else {
                        $kelasAktif = $halamanAktif === $menu['halaman'] ? 'active' : '';
                    }
                    ?>
                    <li>
                        <a href="index.php?halaman=<?= htmlspecialchars($menu['halaman'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="<?= $kelasAktif; ?>">
                            <?= htmlspecialchars($menu['judul'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="login-area">
                <a href="index.php?halaman=loginpemilih" class="login-btn login-pemilih">
                    <i class="fas fa-vote-yea"></i> Login Pemilih
                </a>

                <a href="index.php?halaman=loginuser" class="login-btn login-user">
                    <i class="fas fa-user-shield"></i> Login User
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
(function(){
    var tombol=document.getElementById('tombolMenuTamu');
    var menu=document.getElementById('menuNavigasiTamu');
    if(!tombol||!menu)return;

    tombol.addEventListener('click',function(){
        var terbuka=menu.classList.toggle('menu-terbuka');
        tombol.setAttribute('aria-expanded',terbuka?'true':'false');
        tombol.innerHTML=terbuka
            ?'<i class="fas fa-times"></i>'
            :'<i class="fas fa-bars"></i>';
    });
})();
</script>