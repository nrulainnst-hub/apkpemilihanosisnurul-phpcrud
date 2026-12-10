
<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helper.php';

cekAdmin(true);

$aksi = $_GET['aksi'] ?? '';

/*
|--------------------------------------------------------------------------
| REDIRECT
|--------------------------------------------------------------------------
*/
function redirectUser($halaman, $pesan, $iduser = null)
{
    $url = '../index.php?halaman=' . urlencode($halaman);

    if ($iduser !== null && (int)$iduser > 0) {
        $url .= '&id=' . (int)$iduser;
    }

    $url .= '&pesan=' . urlencode($pesan);

    header('Location: ' . $url);
    exit;
}

/*
|--------------------------------------------------------------------------
| VALIDASI DAN UPLOAD FOTO
|--------------------------------------------------------------------------
*/
function uploadFotoUser()
{
    if (
        !isset($_FILES['foto']) ||
        $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload foto gagal.');
    }

    if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran foto maksimal 2 MB.');
    }

    $tmpName = $_FILES['foto']['tmp_name'];
    $info = @getimagesize($tmpName);

    if ($info === false) {
        throw new RuntimeException('File harus berupa gambar.');
    }

    $mime = $info['mime'] ?? '';

    $ekstensiDiizinkan = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($ekstensiDiizinkan[$mime])) {
        throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
    }

    $folder = dirname(__DIR__) . '/assets/images/user/';

    if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
        throw new RuntimeException('Folder foto tidak tersedia.');
    }

    $namaFoto = bin2hex(random_bytes(16)) . '.' . $ekstensiDiizinkan[$mime];

    if (!move_uploaded_file($tmpName, $folder . $namaFoto)) {
        throw new RuntimeException('Foto gagal disimpan.');
    }

    return $namaFoto;
}

/*
|--------------------------------------------------------------------------
| TAMBAH USER
|--------------------------------------------------------------------------
*/
if ($aksi === 'tambah') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectUser('user', 'aksesditolak');
    }

    $namauser = trim($_POST['namauser'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $nohp = trim($_POST['nohp'] ?? '');

    if (
        $namauser === '' ||
        $username === '' ||
        $password === '' ||
        $alamat === '' ||
        $nohp === '' ||
        !in_array($role, ['admin', 'petugas'], true)
    ) {
        redirectUser('createuser', 'data tidak lengkap');
    }

    if (
        strlen($namauser) > 50 ||
        strlen($username) > 50 ||
        strlen($alamat) > 100 ||
        strlen($nohp) > 15
    ) {
        redirectUser('createuser', 'data terlalu panjang');
    }

    if (strlen($password) < 8) {
        redirectUser('createuser', 'password minimal 8 karakter');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT iduser FROM user WHERE username = ? LIMIT 1'
    );

    if (!$stmt) {
        redirectUser('createuser', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $sudahAda = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    if ($sudahAda) {
        redirectUser('createuser', 'username sudah digunakan');
    }

    $foto = 'default.png';

    try {
        $fotoUpload = uploadFotoUser();

        if ($fotoUpload !== null) {
            $foto = $fotoUpload;
        }
    } catch (Throwable $e) {
        redirectUser('createuser', $e->getMessage());
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare(
        $koneksi,
        'INSERT INTO user
         (namauser, username, password, role, alamat, nohp, foto)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );

    if (!$stmt) {
        redirectUser('createuser', 'gagal');
    }

    mysqli_stmt_bind_param(
        $stmt,
        'sssssss',
        $namauser,
        $username,
        $passwordHash,
        $role,
        $alamat,
        $nohp,
        $foto
    );

    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($berhasil) {
        redirectUser('user', 'berhasil');
    }

    redirectUser('createuser', 'gagal');
}

/*
|--------------------------------------------------------------------------
| EDIT USER
|--------------------------------------------------------------------------
*/ elseif ($aksi === 'edit') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectUser('user', 'aksesditolak');
    }

    $iduser = (int)($_POST['iduser'] ?? 0);
    $namauser = trim($_POST['namauser'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $nohp = trim($_POST['nohp'] ?? '');

    if (
        $iduser <= 0 ||
        $namauser === '' ||
        $username === '' ||
        $alamat === '' ||
        $nohp === '' ||
        !in_array($role, ['admin', 'petugas'], true)
    ) {
        redirectUser('edituser', 'data tidak valid', $iduser);
    }

    if (
        strlen($namauser) > 50 ||
        strlen($username) > 50 ||
        strlen($alamat) > 100 ||
        strlen($nohp) > 15
    ) {
        redirectUser('edituser', 'data terlalu panjang', $iduser);
    }

    if ($password !== '' && strlen($password) < 8) {
        redirectUser('edituser', 'password minimal 8 karakter', $iduser);
    }

    // Periksa username agar tidak digunakan akun lain.
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT iduser
         FROM user
         WHERE username = ? AND iduser <> ?
         LIMIT 1'
    );

    if (!$stmt) {
        redirectUser('edituser', 'gagal', $iduser);
    }

    mysqli_stmt_bind_param($stmt, 'si', $username, $iduser);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $duplikat = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    if ($duplikat) {
        redirectUser('edituser', 'username sudah digunakan', $iduser);
    }

    // Upload foto baru jika dipilih.
    $fotoBaru = null;

    try {
        $fotoBaru = uploadFotoUser();
    } catch (Throwable $e) {
        redirectUser('edituser', $e->getMessage(), $iduser);
    }

    // Siapkan password jika diganti.
    if ($password !== '') {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }

    // UPDATE DATA USER
    if ($password !== '' && $fotoBaru !== null) {

        $stmt = mysqli_prepare(
            $koneksi,
            'UPDATE user
             SET namauser = ?, username = ?, password = ?,
                 role = ?, alamat = ?, nohp = ?, foto = ?
             WHERE iduser = ?'
        );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                'sssssssi',
                $namauser,
                $username,
                $passwordHash,
                $role,
                $alamat,
                $nohp,
                $fotoBaru,
                $iduser
            );
        }
    } elseif ($password !== '') {

        $stmt = mysqli_prepare(
            $koneksi,
            'UPDATE user
             SET namauser = ?, username = ?, password = ?,
                 role = ?, alamat = ?, nohp = ?
             WHERE iduser = ?'
        );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                'ssssssi',
                $namauser,
                $username,
                $passwordHash,
                $role,
                $alamat,
                $nohp,
                $iduser
            );
        }
    } elseif ($fotoBaru !== null) {

        $stmt = mysqli_prepare(
            $koneksi,
            'UPDATE user
             SET namauser = ?, username = ?, role = ?,
                 alamat = ?, nohp = ?, foto = ?
             WHERE iduser = ?'
        );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                'ssssssi',
                $namauser,
                $username,
                $role,
                $alamat,
                $nohp,
                $fotoBaru,
                $iduser
            );
        }
    } else {

        $stmt = mysqli_prepare(
            $koneksi,
            'UPDATE user
             SET namauser = ?, username = ?, role = ?,
                 alamat = ?, nohp = ?
             WHERE iduser = ?'
        );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                'sssssi',
                $namauser,
                $username,
                $role,
                $alamat,
                $nohp,
                $iduser
            );
        }
    }

    if (!isset($stmt) || !$stmt) {
        redirectUser('edituser', 'gagal', $iduser);
    }

    $berhasil = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($berhasil) {

        // Perbarui sesi jika Admin mengedit akunnya sendiri.
        if ((int)($_SESSION['iduser'] ?? 0) === $iduser) {
            $_SESSION['nama'] = $namauser;
            $_SESSION['namauser'] = $namauser;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;
            $_SESSION['alamat'] = $alamat;
            $_SESSION['nohp'] = $nohp;

            if ($fotoBaru !== null) {
                $_SESSION['foto'] = $fotoBaru;
            }
        }

        redirectUser('user', 'berhasil');
    }

    redirectUser('edituser', 'gagal', $iduser);
}

/*
|--------------------------------------------------------------------------
| HAPUS USER
|--------------------------------------------------------------------------
*/ elseif ($aksi === 'hapus') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirectUser('user', 'aksesditolak');
    }

    $iduser = (int)($_POST['iduser'] ?? 0);
    $idLogin = (int)($_SESSION['iduser'] ?? 0);

    if ($iduser <= 0) {
        redirectUser('user', 'data tidak valid');
    }

    if ($iduser === $idLogin) {
        redirectUser('user', 'tidak bisa menghapus akun sendiri');
    }

    $stmt = mysqli_prepare(
        $koneksi,
        'DELETE FROM user WHERE iduser = ?'
    );

    if (!$stmt) {
        redirectUser('user', 'gagal');
    }

    mysqli_stmt_bind_param($stmt, 'i', $iduser);

    $berhasil = mysqli_stmt_execute($stmt);
    $jumlahDihapus = mysqli_stmt_affected_rows($stmt);

    mysqli_stmt_close($stmt);

    if ($berhasil && $jumlahDihapus > 0) {
        redirectUser('user', 'berhasilhapus');
    }

    redirectUser('user', 'gagalhapus');
} else {
    redirectUser('user', 'aksitidakdikenal');
}
