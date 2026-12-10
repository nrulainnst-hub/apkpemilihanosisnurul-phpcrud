<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helper.php';

cekPetugas();

function redirectKandidat($halaman, $pesan)
{
    header(
        'Location: ../index.php?halaman=' . urlencode($halaman) .
        '&pesan=' . urlencode($pesan)
    );
    exit;
}

/**
 * Mengunggah foto kandidat.
 * Mengembalikan:
 * - null jika tidak ada foto baru
 * - false jika foto tidak valid atau gagal diunggah
 * - string nama file jika berhasil
 */
function uploadFotoKandidat()
{
    if (
        !isset($_FILES['foto']) ||
        $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        return false;
    }

    $tmpName = $_FILES['foto']['tmp_name'];

    if (!is_uploaded_file($tmpName)) {
        return false;
    }

    $info = @getimagesize($tmpName);

    if ($info === false) {
        return false;
    }

    $mime = $info['mime'] ?? '';
    $ekstensiValid = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($ekstensiValid[$mime])) {
        return false;
    }

    $namaFoto = bin2hex(random_bytes(16)) . '.' . $ekstensiValid[$mime];
    $direktori = __DIR__ . '/../assets/images/kandidat/';

    if (!is_dir($direktori) && !mkdir($direktori, 0755, true)) {
        return false;
    }

    if (!is_writable($direktori)) {
        return false;
    }

    if (!move_uploaded_file($tmpName, $direktori . $namaFoto)) {
        return false;
    }

    return $namaFoto;
}

function hapusFotoKandidat($namaFoto)
{
    if ($namaFoto === '') {
        return;
    }

    // Hanya izinkan nama file, bukan path dari input pengguna.
    if (basename($namaFoto) !== $namaFoto) {
        return;
    }

    $path = __DIR__ . '/../assets/images/kandidat/' . $namaFoto;

    if (is_file($path)) {
        @unlink($path);
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectKandidat('kandidatadmin', 'aksesditolak');
}

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

if (isset($_POST['simpan'])) {
    $aksi = 'tambah';
} elseif (isset($_POST['update'])) {
    $aksi = 'edit';
} elseif (isset($_POST['hapus'])) {
    $aksi = 'hapus';
}

/*
|--------------------------------------------------------------------------
| TAMBAH KANDIDAT
|--------------------------------------------------------------------------
*/
if ($aksi === 'tambah') {
    $idkategori = (int) ($_POST['idkategori'] ?? 0);
    $nomorurut = (int) ($_POST['nomorurut'] ?? $_POST['no_urut'] ?? 0);
    $nama = trim($_POST['nama'] ?? $_POST['nama_kandidat'] ?? '');
    $visi = trim($_POST['visi'] ?? '');
    $misi = trim($_POST['misi'] ?? '');

    if (
        $idkategori <= 0 ||
        $nomorurut <= 0 ||
        $nama === '' ||
        $visi === '' ||
        $misi === '' ||
        strlen($nama) > 50 ||
        strlen($visi) > 500 ||
        strlen($misi) > 500
    ) {
        redirectKandidat('createkandidat', 'data tidak valid');
    }

    // Pastikan kategori benar-benar tersedia.
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idkategori FROM kategori WHERE idkategori = ? LIMIT 1'
    );

    if (!$stmt) {
        redirectKandidat('createkandidat', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idkategori);
    mysqli_stmt_execute($stmt);
    $kategoriAda = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$kategoriAda) {
        redirectKandidat('createkandidat', 'kategori tidak ditemukan');
    }

    // Nomor urut tidak boleh sama dalam kategori yang sama.
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idkandidat FROM kandidat
         WHERE idkategori = ? AND nomorurut = ? LIMIT 1'
    );

    if (!$stmt) {
        redirectKandidat('createkandidat', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'ii', $idkategori, $nomorurut);
    mysqli_stmt_execute($stmt);
    $nomorAda = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($nomorAda) {
        redirectKandidat('createkandidat', 'nomor urut sudah digunakan');
    }

    $foto = uploadFotoKandidat();

    if ($foto === false) {
        redirectKandidat('createkandidat', 'foto tidak valid');
    }

    $foto = $foto ?? '';

    $stmt = mysqli_prepare(
        $koneksi,
        'INSERT INTO kandidat (idkategori, nomorurut, nama, visi, misi, foto)
         VALUES (?, ?, ?, ?, ?, ?)'
    );

    if (!$stmt) {
        hapusFotoKandidat($foto);
        redirectKandidat('createkandidat', 'gagal');
    }

    mysqli_stmt_bind_param(
        $stmt,
        'iissss',
        $idkategori,
        $nomorurut,
        $nama,
        $visi,
        $misi,
        $foto
    );

    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if (!$berhasil) {
        hapusFotoKandidat($foto);
    }

    redirectKandidat('kandidatadmin', $berhasil ? 'tambahberhasil' : 'gagal');
}

/*
|--------------------------------------------------------------------------
| EDIT KANDIDAT
|--------------------------------------------------------------------------
*/
if ($aksi === 'edit') {
    $idkandidat = (int) ($_POST['idkandidat'] ?? $_POST['id'] ?? 0);
    $idkategori = (int) ($_POST['idkategori'] ?? 0);
    $nomorurut = (int) ($_POST['nomorurut'] ?? $_POST['no_urut'] ?? 0);
    $nama = trim($_POST['nama'] ?? $_POST['nama_kandidat'] ?? '');
    $visi = trim($_POST['visi'] ?? '');
    $misi = trim($_POST['misi'] ?? '');

    if (
        $idkandidat <= 0 ||
        $idkategori <= 0 ||
        $nomorurut <= 0 ||
        $nama === '' ||
        $visi === '' ||
        $misi === '' ||
        strlen($nama) > 50 ||
        strlen($visi) > 500 ||
        strlen($misi) > 500
    ) {
        redirectKandidat('kandidatadmin', 'data tidak valid');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT foto FROM kandidat WHERE idkandidat = ? LIMIT 1'
    );

    if (!$stmt) {
        redirectKandidat('kandidatadmin', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idkandidat);
    mysqli_stmt_execute($stmt);
    $kandidatLama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$kandidatLama) {
        redirectKandidat('kandidatadmin', 'kandidat tidak ditemukan');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idkategori FROM kategori WHERE idkategori = ? LIMIT 1'
    );

    if (!$stmt) {
        redirectKandidat('kandidatadmin', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idkategori);
    mysqli_stmt_execute($stmt);
    $kategoriAda = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$kategoriAda) {
        redirectKandidat('kandidatadmin', 'kategori tidak ditemukan');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idkandidat FROM kandidat
         WHERE idkategori = ? AND nomorurut = ? AND idkandidat <> ?
         LIMIT 1'
    );

    if (!$stmt) {
        redirectKandidat('kandidatadmin', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'iii', $idkategori, $nomorurut, $idkandidat);
    mysqli_stmt_execute($stmt);
    $nomorAda = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($nomorAda) {
        redirectKandidat('editkandidat', 'nomor urut sudah digunakan');
    }

    $fotoBaru = uploadFotoKandidat();

    if ($fotoBaru === false) {
        redirectKandidat('editkandidat', 'foto tidak valid');
    }

    $foto = $fotoBaru ?? ($kandidatLama['foto'] ?? '');

    $stmt = mysqli_prepare(
        $koneksi,
        'UPDATE kandidat
         SET idkategori = ?, nomorurut = ?, nama = ?, visi = ?, misi = ?, foto = ?
         WHERE idkandidat = ?'
    );

    if (!$stmt) {
        if ($fotoBaru !== null) {
            hapusFotoKandidat($fotoBaru);
        }
        redirectKandidat('kandidatadmin', 'gagal');
    }

    mysqli_stmt_bind_param(
        $stmt,
        'iissssi',
        $idkategori,
        $nomorurut,
        $nama,
        $visi,
        $misi,
        $foto,
        $idkandidat
    );

    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if (!$berhasil && $fotoBaru !== null) {
        hapusFotoKandidat($fotoBaru);
    } elseif ($berhasil && $fotoBaru !== null) {
        hapusFotoKandidat($kandidatLama['foto'] ?? '');
    }

    redirectKandidat('kandidatadmin', $berhasil ? 'editberhasil' : 'gagal');
}

/*
|--------------------------------------------------------------------------
| HAPUS KANDIDAT
|--------------------------------------------------------------------------
*/
if ($aksi === 'hapus') {
    $idkandidat = (int) ($_POST['idkandidat'] ?? $_POST['id'] ?? 0);

    if ($idkandidat <= 0) {
        redirectKandidat('kandidatadmin', 'data tidak valid');
    }

    // Jangan hapus kandidat yang sudah memiliki riwayat suara.
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT idpemilihan FROM pemilihan WHERE idkandidat = ? LIMIT 1'
    );

    if (!$stmt) {
        redirectKandidat('kandidatadmin', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idkandidat);
    mysqli_stmt_execute($stmt);
    $punyaRiwayat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($punyaRiwayat) {
        redirectKandidat('kandidatadmin', 'memiliki riwayat pemilihan');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT foto FROM kandidat WHERE idkandidat = ? LIMIT 1'
    );

    if (!$stmt) {
        redirectKandidat('kandidatadmin', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idkandidat);
    mysqli_stmt_execute($stmt);
    $kandidatLama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$kandidatLama) {
        redirectKandidat('kandidatadmin', 'kandidat tidak ditemukan');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'DELETE FROM kandidat WHERE idkandidat = ?'
    );

    if (!$stmt) {
        redirectKandidat('kandidatadmin', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $idkandidat);
    $berhasil = mysqli_stmt_execute($stmt);
    $jumlahDihapus = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($berhasil && $jumlahDihapus > 0) {
        hapusFotoKandidat($kandidatLama['foto'] ?? '');
        redirectKandidat('kandidatadmin', 'hapusberhasil');
    }

    redirectKandidat('kandidatadmin', 'gagal');
}

redirectKandidat('kandidatadmin', 'aksitidakdikenal');
?>