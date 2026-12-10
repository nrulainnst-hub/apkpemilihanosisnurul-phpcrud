<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_input = mysqli_real_escape_string($koneksi, trim($_POST['username'] ?? $_POST['nisn'] ?? $_POST['nip'] ?? ''));
    $password_input = trim($_POST['password'] ?? '');

    if (empty($username_input)) {
        echo "<script>
            alert('Input tidak boleh kosong!');
            window.location.href='../index.php?halaman=home';
        </script>";
        exit();
    }

    // 1. Cek Login Admin / Petugas (Tabel user)
    $queryUser = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username_input'");
    if ($queryUser && mysqli_num_rows($queryUser) > 0) {
        $user = mysqli_fetch_assoc($queryUser);
        if (password_verify($password_input, $user['password']) || $password_input === $user['password']) {
            $_SESSION['iduser']   = $user['iduser'];
            $_SESSION['namauser'] = $user['namauser'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];
            $_SESSION['foto']     = $user['foto'];

            if ($user['role'] === 'admin') {
                echo "<script>alert('Login Admin Berhasil!'); window.location.href='../index.php?halaman=dashboardadmin';</script>";
            } else {
                echo "<script>alert('Login Petugas Berhasil!'); window.location.href='../index.php?halaman=dashboardpetugas';</script>";
            }
            exit();
        }
    }

    // 2. Cek Login Siswa (Tabel siswa berdasarkan NISN)
    $querySiswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nisn = '$username_input'");
    if ($querySiswa && mysqli_num_rows($querySiswa) > 0) {
        $siswa = mysqli_fetch_assoc($querySiswa);
        $_SESSION['idpemilih']     = $siswa['idsiswa'];
        $_SESSION['namapelanggan'] = $siswa['namasiswa'];
        $_SESSION['role_pemilih']  = 'siswa';

        echo "<script>alert('Login Siswa Berhasil!'); window.location.href='../index.php?halaman=dashboardpemilih';</script>";
        exit();
    }

    // 3. Cek Login Guru (Tabel guru berdasarkan NIP)
    $queryGuru = mysqli_query($koneksi, "SELECT * FROM guru WHERE nip = '$username_input'");
    if ($queryGuru && mysqli_num_rows($queryGuru) > 0) {
        $guru = mysqli_fetch_assoc($queryGuru);
        $_SESSION['idpemilih']     = $guru['idguru'];
        $_SESSION['namapelanggan'] = $guru['namaguru'];
        $_SESSION['role_pemilih']  = 'guru';

        echo "<script>alert('Login Guru Berhasil!'); window.location.href='../index.php?halaman=dashboardpemilih';</script>";
        exit();
    }

    // Jika tidak ditemukan di tabel manapun
    echo "<script>
        alert('Data akun tidak ditemukan atau kredensial salah!');
        window.location.href='../index.php?halaman=home';
    </script>";
    exit();
}
?>