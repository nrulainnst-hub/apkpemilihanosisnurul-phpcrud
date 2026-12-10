
<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?halaman=loginuser');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header('Location: ../index.php?halaman=loginuser&pesan=kosong');
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    'SELECT iduser, namauser, username, password, role
     FROM user
     WHERE LOWER(username) = LOWER(?)
     LIMIT 1'
);

if (!$stmt) {
    error_log('Gagal menyiapkan query login: ' . mysqli_error($koneksi));
    header('Location: ../index.php?halaman=loginuser&pesan=error');
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

if (!$user) {
    header('Location: ../index.php?halaman=loginuser&pesan=gagal');
    exit;
}

$passwordDatabase = (string) $user['password'];
$passwordCocok = false;

// Password hash modern dari password_hash()
if (password_verify($password, $passwordDatabase)) {
    $passwordCocok = true;
}
// Kompatibilitas password lama berupa teks biasa atau MD5
elseif (
    hash_equals($passwordDatabase, $password) ||
    hash_equals($passwordDatabase, md5($password))
) {
    $passwordCocok = true;
}

if (!$passwordCocok) {
    header('Location: ../index.php?halaman=loginuser&pesan=gagal');
    exit;
}

$roleUser = strtolower(trim((string) $user['role']));

if (!in_array($roleUser, ['admin', 'petugas'], true)) {
    header('Location: ../index.php?halaman=loginuser&pesan=gagal');
    exit;
}

// Perbarui session ID setelah login berhasil
session_regenerate_id(true);

$_SESSION['iduser']   = (int) $user['iduser'];
$_SESSION['nama']     = $user['namauser'];
$_SESSION['username'] = $user['username'];
$_SESSION['role']     = $roleUser;
$_SESSION['last_activity'] = time();

if ($roleUser === 'admin') {
    header('Location: ../index.php?halaman=dashboardadmin');
    exit;
}

header('Location: ../index.php?halaman=dashboardpetugas');
exit;
?>
