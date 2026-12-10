
<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helper.php';

cekLoginUser();

$role = strtolower($_SESSION['role'] ?? '');

if (!in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    include __DIR__ . '/../views/errors/403.php';
    exit;
}

$aksi = $_GET['aksi'] ?? '';

function redirectSiswa($halaman, $pesan)
{
    header(
        'Location: ../index.php?halaman=' .
        urlencode($halaman) .
        '&pesan=' . urlencode($pesan)
    );
    exit;
}

/*
|--------------------------------------------------------------------------
| TAMBAH SISWA
|--------------------------------------------------------------------------
*/
if ($aksi === 'tambah' || isset($_POST['simpan'])) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectSiswa('siswa', 'aksesditolak');
    }

    $namasiswa = trim($_POST['namasiswa'] ?? $_POST['nama'] ?? '');
    $nisn = trim($_POST['nisn'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');

    if ($namasiswa === '' || $nisn === '' || $kelas === '') {
        redirectSiswa('createsiswa', 'kosong');
    }

    if (
        strlen($namasiswa) > 50 ||
        strlen($nisn) > 14 ||
        strlen($kelas) > 30
    ) {
        redirectSiswa('createsiswa', 'data terlalu panjang');
    }

    // Pastikan NISN belum digunakan.
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idsiswa FROM siswa WHERE nisn = ? LIMIT 1'
    );

    if (!$stmt) {
        redirectSiswa('createsiswa', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 's', $nisn);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $duplikat = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if ($duplikat) {
        redirectSiswa('createsiswa', 'nisn sudah digunakan');
    }

    /*
     * Status awal selalu Belum.
     * Status Sudah hanya diubah oleh proses voting.
     */
    $statuspemilih = 'Belum';

    $stmt = mysqli_prepare(
        $koneksi,
        'INSERT INTO siswa (namasiswa, nisn, kelas, statuspemilih)
         VALUES (?, ?, ?, ?)'
    );

    if (!$stmt) {
        redirectSiswa('createsiswa', 'gagal');
    }

    mysqli_stmt_bind_param(
        $stmt,
        'ssss',
        $namasiswa,
        $nisn,
        $kelas,
        $statuspemilih
    );

    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($berhasil) {
        redirectSiswa('siswa', 'tambahberhasil');
    }

    redirectSiswa('createsiswa', 'gagal');
}

/*
|--------------------------------------------------------------------------
| EDIT SISWA
|--------------------------------------------------------------------------
*/
elseif ($aksi === 'edit' || isset($_POST['update'])) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectSiswa('siswa', 'aksesditolak');
    }

    $idsiswa = (int) ($_POST['idsiswa'] ?? $_POST['id'] ?? 0);
    $namasiswa = trim($_POST['namasiswa'] ?? $_POST['nama'] ?? '');
    $nisn = trim($_POST['nisn'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');

    if (
        $idsiswa <= 0 ||
        $namasiswa === '' ||
        $nisn === '' ||
        $kelas === ''
    ) {
        redirectSiswa('siswa', 'data tidak valid');
    }

    if (
        strlen($namasiswa) > 50 ||
        strlen($nisn) > 14 ||
        strlen($kelas) > 30
    ) {
        redirectSiswa('editsiswa', 'data terlalu panjang');
    }

    // Cek NISN milik siswa lain.
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idsiswa
         FROM siswa
         WHERE nisn = ? AND idsiswa <> ?
         LIMIT 1'
    );

    if (!$stmt) {
        redirectSiswa('siswa', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'si', $nisn, $idsiswa);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $duplikat = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if ($duplikat) {
        redirectSiswa('editsiswa', 'nisn sudah digunakan');
    }

    /*
     * Status pemilih tidak diubah melalui formulir edit.
     * Status tetap mengikuti proses voting.
     */
    $stmt = mysqli_prepare(
        $koneksi,
        'UPDATE siswa
         SET namasiswa = ?, nisn = ?, kelas = ?
         WHERE idsiswa = ?'
    );

    if (!$stmt) {
        redirectSiswa('siswa', 'gagal');
    }

    mysqli_stmt_bind_param(
        $stmt,
        'sssi',
        $namasiswa,
        $nisn,
        $kelas,
        $idsiswa
    );

    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($berhasil) {
        redirectSiswa('siswa', 'editberhasil');
    }

    redirectSiswa('siswa', 'gagal');
}

/*
|--------------------------------------------------------------------------
| HAPUS SISWA
|--------------------------------------------------------------------------
*/
elseif ($aksi === 'hapus') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metode tidak diizinkan. Gunakan formulir POST.');
    }

    $idsiswa = (int) ($_POST['idsiswa'] ?? $_POST['id'] ?? 0);

    if ($idsiswa <= 0) {
        redirectSiswa('siswa', 'data tidak valid');
    }

    /*
     * Jangan hapus data siswa yang sudah memiliki riwayat suara.
     * Riwayat pemilihan harus tetap terjaga.
     */
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idpemilihan FROM pemilihan WHERE idsiswa = ? LIMIT 1'
    );

    if (!$stmt) {
        redirectSiswa('siswa', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idsiswa);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $punyaRiwayat = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if ($punyaRiwayat) {
        redirectSiswa('siswa', 'memiliki riwayat pemilihan');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'DELETE FROM siswa WHERE idsiswa = ?'
    );

    if (!$stmt) {
        redirectSiswa('siswa', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idsiswa);
    $berhasil = mysqli_stmt_execute($stmt);
    $jumlahDihapus = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($berhasil && $jumlahDihapus > 0) {
        redirectSiswa('siswa', 'hapusberhasil');
    }

    redirectSiswa('siswa', 'gagal');
}

else {
    redirectSiswa('siswa', 'aksitidakdikenal');
}
?>
