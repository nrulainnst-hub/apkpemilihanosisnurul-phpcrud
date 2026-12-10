
<?php
/*
|--------------------------------------------------------------------------
| HEADER UTAMA E-VOTING OSIS NURUL
|--------------------------------------------------------------------------
*/

if (!isset($halaman)) {
    $halaman = 'home';
}

$judulHalaman = [
    'home' => 'Beranda',
    'kandidat' => 'Kandidat OSIS',
    'detailkandidat' => 'Detail Kandidat',
    'kategori' => 'Kategori Kandidat',
    'detailkategori' => 'Detail Kategori',
    'tentang' => 'Tentang Kami',
    'kontak' => 'Kontak',
    'loginuser' => 'Login User',
    'loginpemilih' => 'Login Pemilih',
    'loginsiswa' => 'Login Siswa',
    'loginguru' => 'Login Guru',
    'registersiswa' => 'Registrasi Siswa',
    'registerguru' => 'Registrasi Guru',
    'dashboardadmin' => 'Dashboard Admin',
    'dashboardpetugas' => 'Dashboard Petugas',
    'dashboardpemilih' => 'Dashboard Pemilih',
    'user' => 'Kelola User',
    'siswa' => 'Kelola Siswa',
    'guru' => 'Kelola Guru',
    'kandidatadmin' => 'Kelola Kandidat',
    'kategoriadmin' => 'Kelola Kategori',
    'pemilihan' => 'Data Pemilihan',
    'detailpemilihan' => 'Detail Pemilihan',
    'hasilpemilihan' => 'Hasil Pemilihan'
];

$namaJudul = $judulHalaman[$halaman] ?? 'E-Voting OSIS';

if (!function_exists('amanHeader')) {
    function amanHeader($teks)
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="E-Voting OSIS Nurul, aplikasi pemilihan ketua dan wakil ketua OSIS.">

    <title><?= amanHeader($namaJudul); ?> | E-Voting OSIS Nurul</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="assets/plugins/adminlte/css/adminlte.min.css">

    <style>
    /* ===== LAYOUT GLOBAL ADMIN DAN PETUGAS ===== */
    body.hold-transition.sidebar-mini .wrapper { min-height:100vh; }
    body.hold-transition.sidebar-mini .content-wrapper { min-height:100vh; margin-left:260px; width:calc(100% - 260px); max-width:calc(100% - 260px); overflow-x:clip; }
    body.hold-transition.sidebar-mini .main-header,
    body.hold-transition.sidebar-mini .main-footer { margin-left:260px; }
    body.hold-transition.sidebar-mini .sidebar-workspace { width:260px; }
    body.hold-transition.sidebar-mini .petugas-dashboard { width:100%; max-width:100%; min-width:0; margin:0; }
    body.hold-transition.sidebar-mini .content-wrapper > * { min-width:0; }
    body.hold-transition.sidebar-mini .content-wrapper .container,
    body.hold-transition.sidebar-mini .content-wrapper .container-fluid { width:100%; max-width:100%; }

    /* ===== NAVBAR DAN TOMBOL MENU ===== */
    .fixed-top-navbar { position:fixed; top:0; z-index:10050; }
    #navbarMenuToggle { cursor:pointer; touch-action:manipulation; -webkit-tap-highlight-color:transparent; }
    .sidebar-mobile-overlay { display:none; }

    /* ===== TABLET DAN HP ===== */
    @media (max-width:767px) {
        body.hold-transition.sidebar-mini .content-wrapper {
            margin-left:0 !important;
            width:100% !important;
            max-width:100% !important;
            min-height:100vh;
            overflow-x:clip;
        }

        body.hold-transition.sidebar-mini .main-header,
        body.hold-transition.sidebar-mini .main-footer {
            margin-left:0 !important;
        }

        body.hold-transition.sidebar-mini .petugas-dashboard {
            padding:14px 10px;
        }

        /* Navbar selalu berada di atas halaman */
        .fixed-top-navbar {
            position:fixed !important;
            top:0 !important;
            left:0 !important;
            right:0 !important;
            width:100% !important;
            z-index:10050 !important;
            pointer-events:auto !important;
        }

        #navbarMenuToggle {
            display:flex !important;
            align-items:center;
            justify-content:center;
            position:relative !important;
            z-index:10070 !important;
            min-width:44px;
            min-height:44px;
            padding:8px;
            pointer-events:auto !important;
        }

        /* Sidebar menjadi panel geser */
        body.hold-transition.sidebar-mini .sidebar-workspace,
        body.hold-transition.sidebar-mini #sidebarPetugas,
        body.hold-transition.sidebar-mini #sidebarAdmin,
        body.hold-transition.sidebar-mini .main-sidebar {
            position:fixed !important;
            top:0 !important;
            bottom:0 !important;
            left:0 !important;
            width:260px !important;
            max-width:85vw !important;
            height:100vh !important;
            height:100dvh !important;
            margin:0 !important;
            overflow-x:hidden !important;
            overflow-y:auto !important;
            background:#fff;
            z-index:10060 !important;
            transform:translateX(-105%);
            visibility:hidden;
            transition:transform .25s ease, visibility .25s ease;
            touch-action:pan-y;
            -webkit-overflow-scrolling:touch;
        }

        /* Sidebar ketika dibuka */
        body.sidebar-open .sidebar-workspace,
        body.sidebar-open #sidebarPetugas,
        body.sidebar-open #sidebarAdmin,
        body.sidebar-open .main-sidebar {
            transform:translateX(0) !important;
            visibility:visible !important;
        }

        /* Latar gelap di belakang sidebar */
        .sidebar-mobile-overlay {
            display:block;
            position:fixed !important;
            inset:0 !important;
            z-index:10040 !important;
            background:rgba(15,23,42,.55);
            opacity:0;
            visibility:hidden;
            pointer-events:none;
            transition:opacity .25s ease, visibility .25s ease;
        }

        body.sidebar-open .sidebar-mobile-overlay {
            opacity:1;
            visibility:visible;
            pointer-events:auto;
        }

        body.sidebar-open {
            overflow:hidden !important;
        }

        /* Pastikan konten tidak menutupi tombol navbar */
        body.hold-transition.sidebar-mini .wrapper {
            overflow-x:clip;
        }
    }

    @media (max-width:430px) {
        body.hold-transition.sidebar-mini .petugas-dashboard {
            padding:10px 8px;
        }
    }

    @media (prefers-reduced-motion:reduce) {
        .sidebar-mobile-overlay,
        body.hold-transition.sidebar-mini .sidebar-workspace,
        body.hold-transition.sidebar-mini #sidebarPetugas,
        body.hold-transition.sidebar-mini #sidebarAdmin,
        body.hold-transition.sidebar-mini .main-sidebar {
            transition:none !important;
        }
    }
    </style>
</head>
