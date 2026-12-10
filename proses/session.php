<?php
/*
|--------------------------------------------------------------------------
| SESSION E-VOTING OSIS NURUL
|--------------------------------------------------------------------------
| Mengatur sesi login dan batas waktu tidak aktif.
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| PENGATURAN WAKTU SESSION
|--------------------------------------------------------------------------
*/

$timeout = 60 * 60; // 60 menit

/*
|--------------------------------------------------------------------------
| PERIKSA SESSION KEDALUWARSA
|--------------------------------------------------------------------------
*/

if (isset($_SESSION['last_activity'])) {
    $selisihWaktu = time() - (int) $_SESSION['last_activity'];

    if ($selisihWaktu > $timeout) {

        if (isset($_SESSION['iduser'])) {
            $halamanLogin = 'loginuser';
        } elseif (isset($_SESSION['idsiswa'])) {
            $halamanLogin = 'loginsiswa';
        } elseif (isset($_SESSION['idguru'])) {
            $halamanLogin = 'loginguru';
        } else {
            $halamanLogin = 'loginuser';
        }

        // Hapus data sesi.
        $_SESSION = [];

        // Hapus cookie sesi jika cookie digunakan.
        if (ini_get('session.use_cookies')) {
            $parameterCookie = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $parameterCookie['path'],
                $parameterCookie['domain'],
                $parameterCookie['secure'],
                $parameterCookie['httponly']
            );
        }

        session_destroy();

        /*
         * File ini berada di folder proses.
         * Router index.php berada satu folder di atasnya.
         */
        header(
            'Location: ../index.php?halaman=' .
            $halamanLogin .
            '&pesan=sesi'
        );
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| CATAT AKTIVITAS TERAKHIR
|--------------------------------------------------------------------------
*/

$_SESSION['last_activity'] = time();
