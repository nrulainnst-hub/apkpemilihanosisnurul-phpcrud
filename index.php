<?php
/*
|--------------------------------------------------------------------------
| E-VOTING OSIS NURUL
| ROUTING UTAMA
|--------------------------------------------------------------------------
*/


ini_set('log_errors', '1');
require_once __DIR__ . '/proses/koneksi.php';
require_once __DIR__ . '/proses/session.php';
require_once __DIR__ . '/proses/helper.php';

$halaman = $_GET['halaman'] ?? 'home';

/*
|--------------------------------------------------------------------------
| FUNGSI BANTUAN ROUTER
|--------------------------------------------------------------------------
*/

function tampilkan404()
{
    http_response_code(404);
    include __DIR__ . '/views/errors/404.php';
}

function tampilkan403()
{
    http_response_code(403);
    include __DIR__ . '/views/errors/403.php';
}

function wajibLoginUser()
{
    cekLoginUser();
}

function wajibAdminAtauPetugas()
{
    cekLoginUser();

    $role = strtolower($_SESSION['role'] ?? '');

    if (!in_array($role, ['admin', 'petugas'], true)) {
        tampilkan403();
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

if ($halaman === 'logout') {
    include __DIR__ . '/views/auth/logout.php';
    exit;
}

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK DAN AUTH
|--------------------------------------------------------------------------
*/

$landingPages = [
    'home',
    'kandidat',
    'detailkandidat',
    'kategori',
    'detailkategori',
    'tentang',
    'kontak',
    'pengumuman'
];
$authRoutes = [
    'loginuser'     => 'views/auth/loginuser.php',
    'loginsiswa'    => 'views/auth/loginpemilih/loginsiswa.php',
    'loginguru'     => 'views/auth/loginpemilih/loginguru.php',
    'registersiswa' => 'views/auth/registersiswa.php',
    'registerguru'  => 'views/auth/registerguru.php'
];

/*
|--------------------------------------------------------------------------
| HEADER UTAMA
|--------------------------------------------------------------------------
*/

include __DIR__ . '/views/component/header.php';

/*
|--------------------------------------------------------------------------
| ZONA ADMIN DAN PETUGAS
|--------------------------------------------------------------------------
*/

if (isset($_SESSION['iduser'])) {
    $role = strtolower($_SESSION['role'] ?? '');

    if (!in_array($role, ['admin', 'petugas'], true)) {
        tampilkan403();
        include __DIR__ . '/views/component/footerjs.php';
        echo '</body></html>';
        exit;
    }
?>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php
        include __DIR__ . '/views/component/user/navbar.php';

        if ($role === 'admin') {
            include __DIR__ . '/views/component/user/sidebaradmin.php';
        } else {
            include __DIR__ . '/views/component/user/sidebarpetugas.php';
        }
        ?>

        <div class="content-wrapper">
            <?php
            switch ($halaman) {

                /*
                |--------------------------------------------------------------------------
                | DASHBOARD
                |--------------------------------------------------------------------------
                */

                case 'home':
                case 'dashboard':
                case 'dashboardadmin':
                    if ($role === 'admin') {
                        include __DIR__ . '/views/user/dashboard/dashboardadmin.php';
                    } else {
                        include __DIR__ . '/views/user/dashboard/dashboardpetugas.php';
                    }
                    break;

                case 'dashboardpetugas':
                    if ($role !== 'petugas') {
                        tampilkan403();
                        break;
                    }

                    include __DIR__ . '/views/user/dashboard/dashboardpetugas.php';
                    break;

                /*
                |--------------------------------------------------------------------------
                | KELOLA USER - ADMIN SAJA
                |--------------------------------------------------------------------------
                */

                case 'user':
                    cekAdmin();
                    include __DIR__ . '/views/user/user/index.php';
                    break;

                case 'createuser':
                    cekAdmin();
                    include __DIR__ . '/views/user/user/create.php';
                    break;

                case 'edituser':
                    cekAdmin();
                    include __DIR__ . '/views/user/user/edit.php';
                    break;

                case 'showuser':
                    cekAdmin();
                    include __DIR__ . '/views/user/user/show.php';
                    break;

                /*
                |--------------------------------------------------------------------------
                | KELOLA SISWA
                |--------------------------------------------------------------------------
                */

                case 'siswa':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/siswa/index.php';
                    break;

                case 'createsiswa':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/siswa/create.php';
                    break;

                case 'editsiswa':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/siswa/edit.php';
                    break;

                case 'showsiswa':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/siswa/show.php';
                    break;

                /*
                |--------------------------------------------------------------------------
                | KELOLA GURU
                |--------------------------------------------------------------------------
                */

                case 'guru':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/guru/index.php';
                    break;

                case 'createguru':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/guru/create.php';
                    break;

                case 'editguru':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/guru/edit.php';
                    break;

                case 'showguru':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/guru/show.php';
                    break;

                /*
                |--------------------------------------------------------------------------
                | KELOLA KANDIDAT
                |--------------------------------------------------------------------------
                */

                case 'kandidatadmin':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/kandidat/index.php';
                    break;

                case 'createkandidat':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/kandidat/create.php';
                    break;

                case 'editkandidat':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/kandidat/edit.php';
                    break;

                case 'showkandidat':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/kandidat/show.php';
                    break;

                /*
                |--------------------------------------------------------------------------
                | KELOLA KATEGORI
                |--------------------------------------------------------------------------
                */

                case 'kategoriadmin':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/kategori/index.php';
                    break;

                case 'createkategori':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/kategori/create.php';
                    break;

                case 'editkategori':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/kategori/edit.php';
                    break;

                case 'showkategori':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/kategori/show.php';
                    break;

                /*
                |--------------------------------------------------------------------------
                | PEMILIHAN
                | Tidak menyediakan entri manual.
                |--------------------------------------------------------------------------
                */

                case 'pemilihan':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/pemilihan/index.php';
                    break;

                case 'editpemilihan':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/pemilihan/edit.php';
                    break;

                case 'showpemilihan':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/pemilihan/show.php';
                    break;

                /*
                |--------------------------------------------------------------------------
                | DETAIL PEMILIHAN
                |--------------------------------------------------------------------------
                */

                case 'detailpemilihan':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/detailpemilihan/index.php';
                    break;

                case 'createdetailpemilihan':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/detailpemilihan/create.php';
                    break;

                case 'editdetailpemilihan':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/detailpemilihan/edit.php';
                    break;

                case 'showdetailpemilihan':
                    wajibAdminAtauPetugas();
                    include __DIR__ . '/views/user/detailpemilihan/show.php';
                    break;

                /*
                |--------------------------------------------------------------------------
                | HASIL PEMILIHAN
                |--------------------------------------------------------------------------
                */

                case 'hasilpemilihan':
                    wajibAdminAtauPetugas();

                    $fileHasil = __DIR__ . '/views/user/hasilpemilihan/hasil.php';

                    if (is_file($fileHasil)) {
                        include $fileHasil;
                    } else {
                        tampilkan404();
                    }
                    break;

                /*
                |--------------------------------------------------------------------------
                | HALAMAN TIDAK DIKENAL
                |--------------------------------------------------------------------------
                */

                default:
                    tampilkan404();
                    break;
            }
            ?>
        </div>

        <footer class="main-footer footer-osis">
            <div class="footer-osis-left">
                <strong>
                    Copyright &copy; <?= date('Y'); ?>
                    <span>E-Voting OSIS Nurul</span>
                </strong>
            </div>

            <div class="footer-osis-right">
                Sistem Informasi Pemilihan OSIS
            </div>
        </footer>

        <style>
            .main-footer.footer-osis {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 12px;
                margin: 35px 0 0;
                padding: 18px 25px;
                border-top: 3px solid #089bd0;
                background: #fff;
                color: #64748b;
                font: 13px/1.7 Arial, Helvetica, sans-serif;
            }

            .footer-osis-left {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 6px;
            }

            .footer-osis strong {
                color: #475569;
                font-weight: 600;
            }

            .footer-osis strong span {
                color: #0284c7;
            }

            .footer-osis-right {
                color: #64748b;
                text-align: right;
            }

            @media (max-width: 600px) {
                .main-footer.footer-osis {
                    align-items: flex-start;
                    flex-direction: column;
                    padding: 16px;
                }

                .footer-osis-right {
                    text-align: left;
                }
            }
        </style>

        <?php include __DIR__ . '/views/component/footerjs.php'; ?>

    </div>
</body>
</html>

<?php
    exit;
}

/*
|--------------------------------------------------------------------------
| DASHBOARD PEMILIH SISWA DAN GURU
|--------------------------------------------------------------------------
*/

if (isset($_SESSION['idsiswa']) || isset($_SESSION['idguru'])) {

    $isSiswa = isset($_SESSION['idsiswa']);

    $fileDashboard = $isSiswa
        ? __DIR__ . '/views/siswa/dashboardpemilih.php'
        : __DIR__ . '/views/guru/dashboardpemilih.php';

    $fileFooter = $isSiswa
        ? __DIR__ . '/views/component/siswa/footer.php'
        : __DIR__ . '/views/component/guru/footer.php';
?>

<body class="hold-transition layout-top-nav">
    <div class="wrapper">

        <div class="content-wrapper" style="margin-left:0; min-height:100vh; background:#fff;">

            <?php
            if (in_array($halaman, ['home', 'dashboard', 'dashboardpemilih'], true)) {

                if (is_file($fileDashboard)) {
                    include $fileDashboard;
                } else {
                    tampilkan404();
                }

            } else {
                tampilkan403();
            }
            ?>

        </div>

        <?php
        if (is_file($fileFooter)) {
            include $fileFooter;
        }

        include __DIR__ . '/views/component/footerjs.php';
        ?>

    </div>
</body>
</html>

<?php
    exit;
}

/*
|--------------------------------------------------------------------------
| PENGUNJUNG / HALAMAN PUBLIK / AUTH
|--------------------------------------------------------------------------
*/


if (
    in_array($halaman, $landingPages, true) ||
    isset($authRoutes[$halaman]) ||
    $halaman === 'loginpemilih'
) {
?>

<body class="hold-transition layout-top-nav">
    <div class="wrapper">

        <?php include __DIR__ . '/views/component/tamu/navbar.php'; ?>

        <?php if ($halaman === 'loginpemilih'): ?>

            <style>
                .pilih-pemilih-page,
                .pilih-pemilih-page * {
                    box-sizing: border-box;
                }

                .pilih-pemilih-page {
                    padding: 55px 18px 65px;
                    min-height: 600px;
                    background: linear-gradient(
                        135deg,
                        #f0f9ff 0%,
                        #ffffff 55%,
                        #ecfeff 100%
                    );
                    font-family: Arial, Helvetica, sans-serif;
                }

                .pilih-pemilih-container {
                    width: 100%;
                    max-width: 1050px;
                    margin: 0 auto;
                }

                .pilih-pemilih-heading {
                    text-align: center;
                    margin-bottom: 35px;
                }

                .pilih-pemilih-badge {
                    display: inline-block;
                    padding: 8px 17px;
                    margin-bottom: 13px;
                    border-radius: 30px;
                    background: #cffafe;
                    color: #0e7490;
                    font-size: 12px;
                    font-weight: 700;
                }

                .pilih-pemilih-heading h2 {
                    margin: 0 0 12px;
                    color: #0f172a;
                    font-size: 32px;
                    font-weight: 800;
                }

                .pilih-pemilih-heading p {
                    max-width: 600px;
                    margin: 0 auto;
                    color: #64748b;
                    font-size: 14px;
                    line-height: 1.8;
                }

                .pilih-pemilih-grid {
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 25px;
                }

                .pilih-pemilih-card {
                    overflow: hidden;
                    background: #fff;
                    border: 1px solid #e0f2fe;
                    border-radius: 20px;
                    box-shadow: 0 12px 35px rgba(2, 132, 199, .09);
                    transition: transform .2s, box-shadow .2s;
                }

                .pilih-pemilih-card:hover {
                    transform: translateY(-4px);
                    box-shadow: 0 18px 40px rgba(2, 132, 199, .15);
                }

                .pilih-pemilih-card-top {
                    padding: 27px 20px 20px;
                    text-align: center;
                    background: linear-gradient(135deg, #0284c7, #06b6d4);
                }

                /* WARNA HEADER REGISTER GURU */
                .pilih-pemilih-card-top.guru {
                    background: linear-gradient(135deg, #102f68, #1e4f91);
                }

                .pilih-pemilih-icon {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    width: 75px;
                    height: 75px;
                    margin: 0 auto 15px;
                    border: 1px solid rgba(255, 255, 255, .45);
                    border-radius: 22px;
                    background: rgba(255, 255, 255, .17);
                    color: #fff;
                    font-size: 34px;
                }

                .pilih-pemilih-card-top h3 {
                    margin: 0;
                    color: #fff;
                    font-size: 22px;
                    font-weight: 800;
                }

                .pilih-pemilih-card-body {
                    padding: 25px;
                    text-align: center;
                }

                .pilih-pemilih-card-body p {
                    min-height: 45px;
                    margin: 0 0 23px;
                    color: #64748b;
                    font-size: 14px;
                    line-height: 1.7;
                }

                .pilih-pemilih-button {
                    display: block;
                    width: 100%;
                    padding: 13px 16px;
                    border: 0;
                    border-radius: 11px;
                    background: linear-gradient(90deg, #0284c7, #06b6d4);
                    color: #fff !important;
                    font-size: 14px;
                    font-weight: 700;
                    text-align: center;
                    text-decoration: none !important;
                    transition: filter .2s;
                }

                /* WARNA TOMBOL REGISTER GURU */
                .pilih-pemilih-button.guru {
                    background: linear-gradient(90deg, #102f68, #2860a5);
                }

                .pilih-pemilih-button:hover {
                    filter: brightness(.94);
                }

                .pilih-pemilih-login {
                    display: inline-block;
                    margin-top: 20px;
                    color: #0284c7 !important;
                    font-size: 13px;
                    font-weight: 600;
                    text-decoration: none !important;
                }

                /* WARNA LINK LOGIN GURU */
                .pilih-pemilih-card-top.guru + .pilih-pemilih-card-body .pilih-pemilih-login {
                    color: #1e4f91 !important;
                }

                .pilih-pemilih-login:hover {
                    text-decoration: underline !important;
                }

                .pilih-pemilih-back {
                    display: block;
                    width: fit-content;
                    margin: 32px auto 0;
                    color: #0284c7 !important;
                    font-size: 14px;
                    font-weight: 700;
                    text-decoration: none !important;
                }

                .pilih-pemilih-back:hover {
                    text-decoration: underline !important;
                }

                @media (max-width: 650px) {
                    .pilih-pemilih-page {
                        padding: 35px 15px 45px;
                    }

                    .pilih-pemilih-grid {
                        grid-template-columns: 1fr;
                        gap: 20px;
                    }

                    .pilih-pemilih-heading h2 {
                        font-size: 27px;
                    }

                    .pilih-pemilih-card-body {
                        padding: 22px;
                    }
                }
            </style>

            <section class="pilih-pemilih-page">
                <div class="pilih-pemilih-container">

                    <div class="pilih-pemilih-heading">
                        <span class="pilih-pemilih-badge">
                            E-VOTING OSIS NURUL
                        </span>

                        <h2>Daftar Pemilih</h2>

                        <p>
                            Pilih jenis pemilih untuk melanjutkan pendaftaran.
                            Identitas harus sudah terdaftar di database sekolah.
                        </p>
                    </div>

                    <div class="pilih-pemilih-grid">

                        <div class="pilih-pemilih-card">
                            <div class="pilih-pemilih-card-top">
                                <div class="pilih-pemilih-icon">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                                <h3>Register Siswa</h3>
                            </div>

                            <div class="pilih-pemilih-card-body">
                                <p>
                                    Daftar menggunakan identitas siswa
                                    yang telah terdaftar di sekolah.
                                </p>

                                <a
                                    href="index.php?halaman=registersiswa"
                                    class="pilih-pemilih-button">
                                    Daftar Siswa &rarr;
                                </a>

                                <a
                                    href="index.php?halaman=loginsiswa"
                                    class="pilih-pemilih-login">
                                    Sudah terdaftar? Login Siswa
                                </a>
                            </div>
                        </div>

                        <div class="pilih-pemilih-card">
                            <div class="pilih-pemilih-card-top guru">
                                <div class="pilih-pemilih-icon">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                </div>
                                <h3>Register Guru</h3>
                            </div>

                            <div class="pilih-pemilih-card-body">
                                <p>
                                    Daftar menggunakan identitas guru
                                    yang telah terdaftar di sekolah.
                                </p>

                                <a
                                    href="index.php?halaman=registerguru"
                                    class="pilih-pemilih-button guru">
                                    Daftar Guru &rarr;
                                </a>

                                <a
                                    href="index.php?halaman=loginguru"
                                    class="pilih-pemilih-login">
                                    Sudah terdaftar? Login Guru
                                </a>
                            </div>
                        </div>

                    </div>

                    <a
                        href="index.php?halaman=home"
                        class="pilih-pemilih-back">
                        &larr; Kembali ke Beranda
                    </a>

                </div>
            </section>

        <?php elseif (isset($authRoutes[$halaman])): ?>

            <?php include __DIR__ . '/' . $authRoutes[$halaman]; ?>

        <?php else: ?>

            <?php
            $fileHalaman = __DIR__ . '/views/landing/' . $halaman . '.php';

            if (is_file($fileHalaman)) {
                include $fileHalaman;
            } else {
                tampilkan404();
            }
            ?>

        <?php endif; ?>

        <?php include __DIR__ . '/views/component/tamu/footer.php'; ?>

    </div>

    <?php include __DIR__ . '/views/component/footerjs.php'; ?>

</body>
</html>

<?php
    exit;
}

/*
|--------------------------------------------------------------------------
| HALAMAN TIDAK DITEMUKAN
|--------------------------------------------------------------------------
*/

http_response_code(404);
include __DIR__ . '/views/errors/404.php';