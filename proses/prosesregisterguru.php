
<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?halaman=registerguru');
    exit;
}

$namaguru = trim($_POST['namaguru'] ?? '');
$nip = trim($_POST['nip'] ?? '');

if ($namaguru === '' || $nip === '') {
    header('Location: ../index.php?halaman=registerguru&pesan=kosong');
    exit;
}

// Periksa apakah NIP sudah terdaftar
$stmt = mysqli_prepare(
    $koneksi,
    'SELECT idguru FROM guru WHERE nip = ? LIMIT 1'
);

if (!$stmt) {
    error_log('Gagal menyiapkan pemeriksaan NIP: ' . mysqli_error($koneksi));
    header('Location: ../index.php?halaman=registerguru&pesan=error');
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $nip);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$guruLama = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

if ($guruLama) {
    header('Location: ../index.php?halaman=loginguru&pesan=terdaftar');
    exit;
}

// Simpan guru dengan status awal Belum memilih
$statuspemilih = 'Belum';

$stmt = mysqli_prepare(
    $koneksi,
    'INSERT INTO guru (namaguru, nip, statuspemilih)
     VALUES (?, ?, ?)'
);

if (!$stmt) {
    error_log('Gagal menyiapkan pendaftaran guru: ' . mysqli_error($koneksi));
    header('Location: ../index.php?halaman=registerguru&pesan=error');
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    'sss',
    $namaguru,
    $nip,
    $statuspemilih
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    // Guru login melalui halaman login guru
    header('Location: ../index.php?halaman=loginguru&pesan=registrasiberhasil');
    exit;
}

error_log('Gagal mendaftarkan guru: ' . mysqli_stmt_error($stmt));
mysqli_stmt_close($stmt);

header('Location: ../index.php?halaman=registerguru&pesan=gagal');
exit;
?>
