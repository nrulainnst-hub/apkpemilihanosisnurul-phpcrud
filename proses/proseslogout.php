
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kosongkan semua data session
$_SESSION = [];

// Hapus cookie session jika digunakan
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

// Hancurkan session
session_destroy();

// Kembali ke halaman utama
header('Location: ../index.php?halaman=home&pesan=logout');
exit;
?>
