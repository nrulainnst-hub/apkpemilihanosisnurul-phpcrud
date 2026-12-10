
<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?halaman=registersiswa');
    exit;
}

$namasiswa = trim($_POST['namasiswa'] ?? '');
$nisn = trim($_POST['nisn'] ?? '');
$kelas = trim($_POST['kelas'] ?? '');

if ($namasiswa === '' || $nisn === '' || $kelas === '') {
    header('Location: ../index.php?halaman=registersiswa&pesan=kosong');
    exit;
}

// Periksa apakah NISN sudah terdaftar
$stmt = mysqli_prepare(
    $koneksi,
    'SELECT idsiswa FROM siswa WHERE nisn = ? LIMIT 1'
);

if (!$stmt) {
    error_log('Gagal menyiapkan pemeriksaan NISN: ' . mysqli_error($koneksi));
    header('Location: ../index.php?halaman=registersiswa&pesan=error');
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $nisn);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$siswaLama = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if ($siswaLama) {
    header('Location: ../index.php?halaman=loginsiswa&pesan=terdaftar');
    exit;
}

// Daftarkan siswa dengan status awal Belum memilih
$stmt = mysqli_prepare(
    $koneksi,
    'INSERT INTO siswa (namasiswa, nisn, kelas, statuspemilih)
     VALUES (?, ?, ?, ?)'
);

if (!$stmt) {
    error_log('Gagal menyiapkan pendaftaran siswa: ' . mysqli_error($koneksi));
    header('Location: ../index.php?halaman=registersiswa&pesan=error');
    exit;
}

$statuspemilih = 'Belum';

mysqli_stmt_bind_param(
    $stmt,
    'ssss',
    $namasiswa,
    $nisn,
    $kelas,
    $statuspemilih
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    // Registrasi tidak otomatis membuat siswa login.
    // Siswa harus login menggunakan data yang baru didaftarkan.
    header('Location: ../index.php?halaman=loginsiswa&pesan=registrasiberhasil');
    exit;
}

error_log('Gagal mendaftarkan siswa: ' . mysqli_stmt_error($stmt));
mysqli_stmt_close($stmt);

header('Location: ../index.php?halaman=registersiswa&pesan=gagal');
exit;
?>
