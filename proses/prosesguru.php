<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helper.php';

/*
|--------------------------------------------------------------------------
| CEK LOGIN DAN HAK AKSES
|--------------------------------------------------------------------------
*/
cekLoginUser();

$role = strtolower($_SESSION['role'] ?? '');

if (!in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    include __DIR__ . '/../views/errors/403.php';
    exit;
}

$aksi = strtolower(trim($_GET['aksi'] ?? ''));

/*
|--------------------------------------------------------------------------
| FUNGSI REDIRECT
|--------------------------------------------------------------------------
*/
function redirectGuru($halaman, $pesan, $idguru = 0)
{
    $url = '../index.php?halaman=' . urlencode($halaman);

    if ((int) $idguru > 0) {
        $url .= '&id=' . (int) $idguru;
    }

    $url .= '&pesan=' . urlencode($pesan);

    header('Location: ' . $url);
    exit;
}

/*
|--------------------------------------------------------------------------
| TAMBAH GURU
|--------------------------------------------------------------------------
*/
if ($aksi === 'tambah' || isset($_POST['simpan'])) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectGuru('guru', 'aksesditolak');
    }

    $namaguru = trim($_POST['namaguru'] ?? $_POST['nama'] ?? '');
    $nip = trim($_POST['nip'] ?? '');

    if ($namaguru === '' || $nip === '') {
        redirectGuru('createguru', 'kosong');
    }

    if (mb_strlen($namaguru) > 50 || mb_strlen($nip) > 30) {
        redirectGuru('createguru', 'data terlalu panjang');
    }

    // Periksa NIP yang sudah terdaftar.
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idguru FROM guru WHERE nip = ? LIMIT 1'
    );

    if (!$stmt) {
        error_log('Gagal menyiapkan pemeriksaan NIP guru: ' . mysqli_error($koneksi));
        redirectGuru('createguru', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 's', $nip);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $duplikat = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if ($duplikat) {
        redirectGuru('createguru', 'nip sudah digunakan');
    }

    $statuspemilih = 'Belum';

    $stmt = mysqli_prepare(
        $koneksi,
        'INSERT INTO guru (namaguru, nip, statuspemilih)
         VALUES (?, ?, ?)'
    );

    if (!$stmt) {
        error_log('Gagal menyiapkan penambahan guru: ' . mysqli_error($koneksi));
        redirectGuru('createguru', 'gagal');
    }

    mysqli_stmt_bind_param(
        $stmt,
        'sss',
        $namaguru,
        $nip,
        $statuspemilih
    );

    $berhasil = mysqli_stmt_execute($stmt);

    if (!$berhasil) {
        $kodeError = mysqli_stmt_errno($stmt);
        error_log('Gagal menambahkan guru: ' . mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);

    if ($berhasil) {
        redirectGuru('guru', 'tambahberhasil');
    }

    if (isset($kodeError) && $kodeError === 1062) {
        redirectGuru('createguru', 'nip sudah digunakan');
    }

    redirectGuru('createguru', 'gagal');
}

/*
|--------------------------------------------------------------------------
| EDIT GURU
|--------------------------------------------------------------------------
*/
elseif ($aksi === 'edit' || isset($_POST['update'])) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectGuru('guru', 'aksesditolak');
    }

    $idguru = filter_var(
        $_POST['idguru'] ?? $_POST['id'] ?? 0,
        FILTER_VALIDATE_INT
    );

    $namaguru = trim($_POST['namaguru'] ?? $_POST['nama'] ?? '');
    $nip = trim($_POST['nip'] ?? '');

    // ID diperlukan untuk mempertahankan halaman edit.
    if (!$idguru || $idguru < 1) {
        redirectGuru('guru', 'data tidak valid');
    }

    if ($namaguru === '' || $nip === '') {
        redirectGuru('editguru', 'data tidak valid', $idguru);
    }

    if (mb_strlen($namaguru) > 50 || mb_strlen($nip) > 30) {
        redirectGuru('editguru', 'data terlalu panjang', $idguru);
    }

    // Pastikan guru yang akan diedit benar-benar ada.
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idguru FROM guru WHERE idguru = ? LIMIT 1'
    );

    if (!$stmt) {
        error_log('Gagal memeriksa data guru: ' . mysqli_error($koneksi));
        redirectGuru('editguru', 'gagal', $idguru);
    }

    mysqli_stmt_bind_param($stmt, 'i', $idguru);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $guruAda = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if (!$guruAda) {
        redirectGuru('guru', 'data tidak valid');
    }

    // Cek apakah NIP digunakan guru lain.
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idguru
         FROM guru
         WHERE nip = ? AND idguru <> ?
         LIMIT 1'
    );

    if (!$stmt) {
        error_log('Gagal memeriksa duplikasi NIP: ' . mysqli_error($koneksi));
        redirectGuru('editguru', 'gagal', $idguru);
    }

    mysqli_stmt_bind_param($stmt, 'si', $nip, $idguru);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $duplikat = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if ($duplikat) {
        redirectGuru('editguru', 'nip sudah digunakan', $idguru);
    }

    // Perbarui nama dan NIP saja.
    // Status pemilih tidak diubah melalui formulir edit.
    $stmt = mysqli_prepare(
        $koneksi,
        'UPDATE guru
         SET namaguru = ?, nip = ?
         WHERE idguru = ?'
    );

    if (!$stmt) {
        error_log('Gagal menyiapkan perubahan guru: ' . mysqli_error($koneksi));
        redirectGuru('editguru', 'gagal', $idguru);
    }

    mysqli_stmt_bind_param(
        $stmt,
        'ssi',
        $namaguru,
        $nip,
        $idguru
    );

    $berhasil = mysqli_stmt_execute($stmt);

    if (!$berhasil) {
        $kodeError = mysqli_stmt_errno($stmt);
        error_log('Gagal memperbarui guru: ' . mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);

    if ($berhasil) {
        // Kembali ke daftar guru setelah berhasil menyimpan.
        redirectGuru('guru', 'editberhasil');
    }

    if (isset($kodeError) && $kodeError === 1062) {
        redirectGuru('editguru', 'nip sudah digunakan', $idguru);
    }

    redirectGuru('editguru', 'gagal', $idguru);
}

/*
|--------------------------------------------------------------------------
| HAPUS GURU
|--------------------------------------------------------------------------
*/
elseif ($aksi === 'hapus') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metode tidak diizinkan. Gunakan formulir POST.');
    }

    $idguru = filter_var(
        $_POST['idguru'] ?? $_POST['id'] ?? 0,
        FILTER_VALIDATE_INT
    );

    if (!$idguru || $idguru < 1) {
        redirectGuru('guru', 'data tidak valid');
    }

    // Jangan hapus guru yang sudah memiliki riwayat pemilihan.
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idpemilihan
         FROM pemilihan
         WHERE idguru = ?
         LIMIT 1'
    );

    if (!$stmt) {
        error_log('Gagal memeriksa riwayat pemilihan guru: ' . mysqli_error($koneksi));
        redirectGuru('guru', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idguru);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $punyaRiwayat = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if ($punyaRiwayat) {
        redirectGuru('guru', 'memiliki riwayat pemilihan');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'DELETE FROM guru WHERE idguru = ?'
    );

    if (!$stmt) {
        error_log('Gagal menyiapkan penghapusan guru: ' . mysqli_error($koneksi));
        redirectGuru('guru', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idguru);
    $berhasil = mysqli_stmt_execute($stmt);
    $jumlahDihapus = mysqli_stmt_affected_rows($stmt);

    if (!$berhasil) {
        error_log('Gagal menghapus guru: ' . mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);

    if ($berhasil && $jumlahDihapus > 0) {
        redirectGuru('guru', 'hapusberhasil');
    }

    redirectGuru('guru', 'gagal');
}

/*
|--------------------------------------------------------------------------
| AKSI TIDAK DIKENAL
|--------------------------------------------------------------------------
*/
else {
    redirectGuru('guru', 'aksitidakdikenal');
}
