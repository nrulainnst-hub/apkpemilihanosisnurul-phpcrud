<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../../proses/koneksi.php';
require_once __DIR__ . '/../../../proses/session.php';

if (!function_exists('cekAdmin')) {
    die('Fungsi cekAdmin() tidak ditemukan.');
}
cekAdmin();

$iduser = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$iduser || $iduser < 1) {
    echo '<div class="alert alert-warning m-3">ID user tidak valid. <a href="index.php?halaman=user">Kembali ke daftar user</a></div>';
    return;
}

$stmt = mysqli_prepare($koneksi, "SELECT iduser,namauser,username,role,alamat,nohp,foto FROM user WHERE iduser=? LIMIT 1");

if (!$stmt) {
    echo '<div class="alert alert-danger m-3">Gagal menyiapkan data user.</div>';
    return;
}

mysqli_stmt_bind_param($stmt, 'i', $iduser);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    echo '<div class="alert alert-warning m-3">Data user tidak ditemukan. <a href="index.php?halaman=user">Kembali ke daftar user</a></div>';
    return;
}

$escape = static function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};

$namauser = $escape($user['namauser']);
$username = $escape($user['username']);
$role = $escape(ucfirst((string)$user['role']));
$alamat = trim((string)($user['alamat'] ?? '')) !== '' ? $escape($user['alamat']) : '-';
$nohp = trim((string)($user['nohp'] ?? '')) !== '' ? $escape($user['nohp']) : '-';

$foto = basename((string)($user['foto'] ?? ''));
$fotoPath = __DIR__ . '/../../../assets/images/user/' . $foto;
$fotoUrl = 'assets/images/user/' . rawurlencode($foto);

if ($foto === '' || !is_file($fotoPath)) {
    $fotoUrl = 'assets/images/user/default.png';
}
?>

<style>
.show-user-page{width:100%;padding:24px 18px;font-family:Arial,Helvetica,sans-serif;color:#1e293b}
.show-user-heading{width:100%;max-width:1100px;margin:0 auto 18px}
.show-user-heading h3{margin:0 0 6px;font-size:23px;font-weight:700}
.show-user-heading p{margin:0;color:#64748b;font-size:13px}
.show-user-card{width:100%;max-width:1100px;margin:auto;overflow:hidden;background:#fff;border:1px solid #e2e8f0;border-radius:14px;box-shadow:0 5px 20px #0f172a0d}
.show-user-banner{height:6px;background:linear-gradient(90deg,#0284c7,#38bdf8,#22d3ee)}
.show-user-profile{display:flex;align-items:center;gap:18px;padding:22px 26px;border-bottom:1px solid #e2e8f0}
.show-user-photo{width:76px;height:76px;flex-shrink:0;object-fit:cover;border:3px solid #e0f2fe;border-radius:50%;background:#f1f5f9}
.show-user-profile h4{margin:0 0 8px;font-size:20px;font-weight:700;overflow-wrap:anywhere}
.show-user-role{display:inline-block;padding:5px 12px;border-radius:20px;background:#e0f2fe;color:#0369a1;font-size:12px;font-weight:700}
.show-user-details{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0 28px;padding:12px 26px}
.show-user-row{min-width:0;padding:16px 0;border-bottom:1px solid #f1f5f9}
.show-user-label{margin-bottom:7px;color:#64748b;font-size:12px}
.show-user-value{font-size:14px;font-weight:600;overflow-wrap:anywhere}
.show-user-actions{display:flex;justify-content:flex-end;flex-wrap:wrap;gap:10px;padding:16px 26px;background:#f8fafc;border-top:1px solid #e2e8f0}
.show-user-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:38px;padding:9px 15px;border:1px solid transparent;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none!important;transition:.2s;box-sizing:border-box}
.show-user-btn-back{border-color:#cbd5e1;background:#fff;color:#475569!important}
.show-user-btn-back:hover{background:#f1f5f9}
.show-user-btn-edit{background:#0284c7;color:#fff!important}
.show-user-btn-edit:hover{background:#0369a1}
@media(max-width:768px){.show-user-page{padding:12px 8px}.show-user-details{grid-template-columns:repeat(2,minmax(0,1fr));gap:0 18px;padding:10px 18px}.show-user-profile{padding:18px}.show-user-actions{padding:14px 18px}}
@media(max-width:480px){.show-user-details{grid-template-columns:1fr}.show-user-photo{width:62px;height:62px}.show-user-profile h4{font-size:17px}.show-user-actions{flex-direction:column}.show-user-btn{width:100%}}
</style>

<div class="show-user-page">
    <div class="show-user-heading">
        <h3>Detail User</h3>
        <p>Informasi lengkap akun administrator atau petugas.</p>
    </div>

    <section class="show-user-card">
        <div class="show-user-banner"></div>

        <div class="show-user-profile">
            <img src="<?= $escape($fotoUrl); ?>" alt="Foto <?= $namauser; ?>"
                 class="show-user-photo"
                 onerror="this.onerror=null;this.src='assets/images/user/default.png';">

            <div>
                <h4><?= $namauser; ?></h4>
                <span class="show-user-role"><i class="fas fa-user-shield"></i> <?= $role; ?></span>
            </div>
        </div>

        <div class="show-user-details">
            <div class="show-user-row">
                <div class="show-user-label">ID User</div>
                <div class="show-user-value"><?= (int)$user['iduser']; ?></div>
            </div>

            <div class="show-user-row">
                <div class="show-user-label">Nama Lengkap</div>
                <div class="show-user-value"><?= $namauser; ?></div>
            </div>

            <div class="show-user-row">
                <div class="show-user-label">Username</div>
                <div class="show-user-value"><?= $username; ?></div>
            </div>

            <div class="show-user-row">
                <div class="show-user-label">Role / Hak Akses</div>
                <div class="show-user-value"><?= $role; ?></div>
            </div>

            <div class="show-user-row">
                <div class="show-user-label">Alamat</div>
                <div class="show-user-value"><?= $alamat; ?></div>
            </div>

            <div class="show-user-row">
                <div class="show-user-label">Nomor HP</div>
                <div class="show-user-value"><?= $nohp; ?></div>
            </div>
        </div>

        <div class="show-user-actions">
            <a href="index.php?halaman=user" class="show-user-btn show-user-btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

            <a href="index.php?halaman=edituser&id=<?= (int)$user['iduser']; ?>" class="show-user-btn show-user-btn-edit">
                <i class="fas fa-edit"></i> Edit User
            </a>
        </div>
    </section>
</div>
