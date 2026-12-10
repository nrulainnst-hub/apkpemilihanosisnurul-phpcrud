
<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?halaman=loginsiswa');
    exit;
}

$nisn = trim($_POST['nisn'] ?? '');

if ($nisn === '') {
    header('Location: ../index.php?halaman=loginsiswa&pesan=kosong');
    exit;
}

// Cari siswa berdasarkan NISN
$stmt = mysqli_prepare(
    $koneksi,
    'SELECT idsiswa, namasiswa, nisn, kelas, statuspemilih
     FROM siswa
     WHERE nisn = ?
     LIMIT 1'
);

if (!$stmt) {
    error_log('Gagal menyiapkan query login siswa: ' . mysqli_error($koneksi));
    header('Location: ../index.php?halaman=loginsiswa&pesan=error');
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $nisn);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$siswa = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

if (!$siswa) {
    header('Location: ../index.php?halaman=loginsiswa&pesan=tidakditemukan');
    exit;
}

// Periksa status kelayakan siswa.
// Sesuaikan jika aplikasi memakai kolom status terpisah untuk keaktifan.
if (strtolower(trim($siswa['statuspemilih'] ?? '')) === 'nonaktif') {
    header('Location: ../index.php?halaman=loginsiswa&pesan=tidakaktif');
    exit;
}

// Perbarui ID session setelah autentikasi berhasil
session_regenerate_id(true);

// Gunakan session yang dikenali router dan dashboard
$_SESSION['idsiswa'] = (int) $siswa['idsiswa'];
$_SESSION['idpemilih'] = (int) $siswa['idsiswa'];
$_SESSION['namasiswa'] = $siswa['namasiswa'];
$_SESSION['namapelanggan'] = $siswa['namasiswa'];
$_SESSION['kelas'] = $siswa['kelas'];

$_SESSION['jenis_pemilih'] = 'siswa';
$_SESSION['role_pemilih'] = 'siswa';
$_SESSION['last_activity'] = time();

// Arahkan ke dashboard siswa
header('Location: ../index.php?halaman=dashboardpemilih');
exit;
?>
