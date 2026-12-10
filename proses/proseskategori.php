<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helper.php';

cekPetugas();

function redirectKategori($halaman, $pesan)
{
    header(
        'Location: ../index.php?halaman=' . urlencode($halaman) .
        '&pesan=' . urlencode($pesan)
    );
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectKategori('kategoriadmin', 'aksesditolak');
}

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

if (isset($_POST['simpan'])) {
    $aksi = 'tambah';
} elseif (isset($_POST['update'])) {
    $aksi = 'edit';
} elseif (isset($_POST['hapus'])) {
    $aksi = 'hapus';
}

if ($aksi === 'tambah') {
    $namakategori = trim($_POST['namakategori'] ?? '');

    if ($namakategori === '' || strlen($namakategori) > 50) {
        redirectKategori('createkategori', 'data tidak valid');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idkategori FROM kategori WHERE LOWER(namakategori) = LOWER(?) LIMIT 1'
    );

    if (!$stmt) {
        redirectKategori('createkategori', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 's', $namakategori);
    mysqli_stmt_execute($stmt);
    $duplikat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($duplikat) {
        redirectKategori('createkategori', 'kategori sudah ada');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'INSERT INTO kategori (namakategori) VALUES (?)'
    );

    if (!$stmt) {
        redirectKategori('createkategori', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 's', $namakategori);
    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    redirectKategori('kategoriadmin', $berhasil ? 'tambahberhasil' : 'gagal');
}

if ($aksi === 'edit') {
    $idkategori = (int) ($_POST['idkategori'] ?? $_POST['id'] ?? 0);
    $namakategori = trim($_POST['namakategori'] ?? '');

    if ($idkategori <= 0 || $namakategori === '' || strlen($namakategori) > 50) {
        redirectKategori('kategoriadmin', 'data tidak valid');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idkategori FROM kategori
         WHERE LOWER(namakategori) = LOWER(?) AND idkategori <> ?
         LIMIT 1'
    );

    if (!$stmt) {
        redirectKategori('kategoriadmin', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'si', $namakategori, $idkategori);
    mysqli_stmt_execute($stmt);
    $duplikat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($duplikat) {
        redirectKategori('editkategori', 'kategori sudah ada');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'UPDATE kategori SET namakategori = ? WHERE idkategori = ?'
    );

    if (!$stmt) {
        redirectKategori('kategoriadmin', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'si', $namakategori, $idkategori);
    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    redirectKategori('kategoriadmin', $berhasil ? 'editberhasil' : 'gagal');
}

if ($aksi === 'hapus') {
    $idkategori = (int) ($_POST['idkategori'] ?? $_POST['id'] ?? 0);

    if ($idkategori <= 0) {
        redirectKategori('kategoriadmin', 'data tidak valid');
    }

    // Jangan hapus kategori yang masih digunakan kandidat.
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idkandidat FROM kandidat WHERE idkategori = ? LIMIT 1'
    );

    if (!$stmt) {
        redirectKategori('kategoriadmin', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idkategori);
    mysqli_stmt_execute($stmt);
    $dipakai = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($dipakai) {
        redirectKategori('kategoriadmin', 'kategori masih digunakan');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'DELETE FROM kategori WHERE idkategori = ?'
    );

    if (!$stmt) {
        redirectKategori('kategoriadmin', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idkategori);
    $berhasil = mysqli_stmt_execute($stmt);
    $jumlahDihapus = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    redirectKategori(
        'kategoriadmin',
        ($berhasil && $jumlahDihapus > 0) ? 'hapusberhasil' : 'gagal'
    );
}

redirectKategori('kategoriadmin', 'aksitidakdikenal');
?>