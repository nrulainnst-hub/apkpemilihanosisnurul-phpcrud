
<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helper.php';

cekPetugas(true);

$aksi = $_GET['aksi'] ?? '';

function redirectDetail($halaman, $pesan)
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
| TAMBAH DETAIL PEMILIHAN
|--------------------------------------------------------------------------
*/
if ($aksi === 'tambah') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectDetail('detailpemilihan', 'aksesditolak');
    }

    $idpemilihan = (int) ($_POST['idpemilihan'] ?? 0);

    if ($idpemilihan <= 0) {
        redirectDetail('createdetailpemilihan', 'data tidak valid');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idpemilihan
         FROM pemilihan
         WHERE idpemilihan = ?
         LIMIT 1'
    );

    if (!$stmt) {
        redirectDetail('createdetailpemilihan', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idpemilihan);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if (!$data) {
        redirectDetail('createdetailpemilihan', 'pemilihan tidak ditemukan');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'INSERT INTO detailpemilihan (idpemilihan) VALUES (?)'
    );

    if (!$stmt) {
        redirectDetail('createdetailpemilihan', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idpemilihan);
    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($berhasil) {
        redirectDetail('detailpemilihan', 'berhasil');
    }

    redirectDetail('createdetailpemilihan', 'gagal');
}

/*
|--------------------------------------------------------------------------
| EDIT DETAIL PEMILIHAN
|--------------------------------------------------------------------------
*/
elseif ($aksi === 'edit') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectDetail('detailpemilihan', 'aksesditolak');
    }

    $iddetailpemilihan = (int) ($_POST['iddetailpemilihan'] ?? 0);
    $idpemilihan = (int) ($_POST['idpemilihan'] ?? 0);

    if ($iddetailpemilihan <= 0 || $idpemilihan <= 0) {
        redirectDetail('detailpemilihan', 'data tidak valid');
    }

    // Pastikan data pemilihan tujuan tersedia.
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idpemilihan
         FROM pemilihan
         WHERE idpemilihan = ?
         LIMIT 1'
    );

    if (!$stmt) {
        redirectDetail('editdetailpemilihan', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idpemilihan);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if (!$data) {
        redirectDetail('detailpemilihan', 'pemilihan tidak ditemukan');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'UPDATE detailpemilihan
         SET idpemilihan = ?
         WHERE iddetailpemilihan = ?'
    );

    if (!$stmt) {
        redirectDetail('detailpemilihan', 'gagal');
    }

    mysqli_stmt_bind_param(
        $stmt,
        'ii',
        $idpemilihan,
        $iddetailpemilihan
    );

    $berhasil = mysqli_stmt_execute($stmt);
    $jumlahBerubah = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($berhasil && $jumlahBerubah >= 0) {
        redirectDetail('detailpemilihan', 'berhasil');
    }

    redirectDetail('detailpemilihan', 'gagal');
}

/*
|--------------------------------------------------------------------------
| HAPUS DETAIL PEMILIHAN
|--------------------------------------------------------------------------
*/
elseif ($aksi === 'hapus') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectDetail('detailpemilihan', 'aksesditolak');
    }

    $iddetailpemilihan = (int) ($_POST['iddetailpemilihan'] ?? 0);

    if ($iddetailpemilihan <= 0) {
        redirectDetail('detailpemilihan', 'data tidak valid');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'DELETE FROM detailpemilihan
         WHERE iddetailpemilihan = ?'
    );

    if (!$stmt) {
        redirectDetail('detailpemilihan', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $iddetailpemilihan);
    $berhasil = mysqli_stmt_execute($stmt);
    $jumlahDihapus = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($berhasil && $jumlahDihapus > 0) {
        redirectDetail('detailpemilihan', 'berhasilhapus');
    }

    redirectDetail('detailpemilihan', 'gagalhapus');
}

else {
    redirectDetail('detailpemilihan', 'aksitidakdikenal');
}
?>
