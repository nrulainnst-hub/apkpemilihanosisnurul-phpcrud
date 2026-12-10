
<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?halaman=loginguru');
    exit;
}

$nip = trim($_POST['nip'] ?? '');

if ($nip === '') {
    header('Location: ../index.php?halaman=loginguru&pesan=kosong');
    exit;
}

// Cari guru berdasarkan NIP
$stmt = mysqli_prepare(
    $koneksi,
    'SELECT idguru, namaguru, nip, statuspemilih
     FROM guru
     WHERE nip = ?
     LIMIT 1'
);

if (!$stmt) {
    error_log('Gagal menyiapkan query login guru: ' . mysqli_error($koneksi));
    header('Location: ../index.php?halaman=loginguru&pesan=error');
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $nip);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$guru = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

if (!$guru) {
    header('Location: ../index.php?halaman=loginguru&pesan=tidakditemukan');
    exit;
}

// Tolak akun yang secara eksplisit berstatus nonaktif
if (strtolower(trim($guru['statuspemilih'] ?? '')) === 'nonaktif') {
    header('Location: ../index.php?halaman=loginguru&pesan=tidakaktif');
    exit;
}

// Perbarui session ID setelah login berhasil
session_regenerate_id(true);

// Gunakan session yang dikenali router dan dashboard guru
$_SESSION['idguru'] = (int) $guru['idguru'];
$_SESSION['idpemilih'] = (int) $guru['idguru'];
$_SESSION['namaguru'] = $guru['namaguru'];
$_SESSION['namapelanggan'] = $guru['namaguru'];

$_SESSION['jenis_pemilih'] = 'guru';
$_SESSION['role_pemilih'] = 'guru';
$_SESSION['last_activity'] = time();

header('Location: ../index.php?halaman=dashboardpemilih');
exit;
?>
