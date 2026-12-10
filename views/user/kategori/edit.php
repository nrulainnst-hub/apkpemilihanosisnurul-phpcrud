<?php
if (!isset($koneksi) || !$koneksi) require_once __DIR__ . '/../../../proses/koneksi.php';
if (session_status() === PHP_SESSION_NONE) require_once __DIR__ . '/../../../proses/session.php';

$role = strtolower($_SESSION['role'] ?? '');
if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    echo '<div class="alert alert-danger m-3">Akses ditolak.</div>';
    return;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    echo '<div class="alert alert-warning m-3">ID kategori tidak valid. <a href="index.php?halaman=kategoriadmin">Kembali</a></div>';
    return;
}

$stmt = mysqli_prepare($koneksi, "SELECT idkategori, namakategori FROM kategori WHERE idkategori=? LIMIT 1");
if (!$stmt) {
    echo '<div class="alert alert-danger m-3">Data kategori gagal diproses.</div>';
    return;
}
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$kat = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if (!$kat) {
    echo '<div class="alert alert-warning m-3">Kategori tidak ditemukan. <a href="index.php?halaman=kategoriadmin">Kembali</a></div>';
    return;
}

$namaInput = $kat['namakategori'];
$errorKategori = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaInput = trim($_POST['namakategori'] ?? '');

    if ($namaInput === '') {
        $errorKategori = 'Nama kategori wajib diisi.';
    } elseif (mb_strlen($namaInput) > 50) {
        $errorKategori = 'Nama kategori maksimal 50 karakter.';
    } else {
        $cek = mysqli_prepare($koneksi, "SELECT idkategori FROM kategori WHERE namakategori=? AND idkategori<>? LIMIT 1");
        if ($cek) {
            mysqli_stmt_bind_param($cek, 'si', $namaInput, $id);
            mysqli_stmt_execute($cek);
            $duplikat = mysqli_stmt_get_result($cek);
            $adaDuplikat = mysqli_fetch_assoc($duplikat);
            mysqli_stmt_close($cek);

            if ($adaDuplikat) $errorKategori = 'Nama kategori tersebut sudah digunakan.';
        } else {
            $errorKategori = 'Kategori gagal diperiksa.';
        }
    }

    if ($errorKategori === '') {
        $update = mysqli_prepare($koneksi, "UPDATE kategori SET namakategori=? WHERE idkategori=?");
        if ($update) {
            mysqli_stmt_bind_param($update, 'si', $namaInput, $id);
            if (mysqli_stmt_execute($update)) {
                mysqli_stmt_close($update);
                header('Location: index.php?halaman=kategoriadmin&pesan=editberhasil');
                exit;
            }
            mysqli_stmt_close($update);
            $errorKategori = 'Kategori gagal diperbarui.';
        } else {
            $errorKategori = 'Data gagal diproses oleh database.';
        }
    }
}
?>

<style>
.kat-form-page,.kat-form-page *{box-sizing:border-box}
.kat-form-page{width:100%;padding:22px 24px;color:#334155;font:14px Arial,Helvetica,sans-serif}
.kat-form-card{width:100%;max-width:700px;margin:0 auto;overflow:hidden;border:1px solid #e2e8f0;border-radius:8px;background:#fff;box-shadow:0 3px 12px #0f172a08}
.kat-form-head{padding:17px 20px;border-bottom:1px solid #e5eaf0;background:#f8fafc}
.kat-form-head h4{margin:0;color:#334155;font-size:20px;font-weight:700}
.kat-form-head i{margin-right:8px;color:#0789c9}
.kat-form-body{padding:22px}
.kat-form-label{display:block;margin-bottom:7px;color:#334155;font-weight:600}
.kat-form-input{display:block;width:100%;min-height:39px;padding:9px 11px;border:1px solid #cbd5e1;border-radius:5px;background:#fff;color:#334155;font:14px Arial,Helvetica,sans-serif;outline:none}
.kat-form-input:focus{border-color:#0284c7;box-shadow:0 0 0 3px #0284c71a}
.kat-form-help{margin-top:6px;color:#64748b;font-size:12px}
.kat-form-error{margin-bottom:16px;padding:10px 12px;border:1px solid #fecaca;border-radius:5px;background:#fef2f2;color:#991b1b;line-height:1.5}
.kat-form-actions{display:flex;justify-content:flex-end;align-items:center;gap:8px;margin-top:22px;padding-top:16px;border-top:1px solid #edf2f7}
.kat-form-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:35px;padding:8px 12px;border:1px solid transparent;border-radius:5px;font:600 12px Arial,Helvetica,sans-serif;text-decoration:none!important;cursor:pointer;white-space:nowrap}
.kat-form-back{background:#f1f5f9;border-color:#cbd5e1;color:#475569!important}
.kat-form-save{background:#0789c9;border-color:#0789c9;color:#fff!important}
.kat-form-back:hover{background:#e2e8f0}
.kat-form-save:hover{background:#0675ad}
@media(max-width:600px){.kat-form-page{padding:12px}.kat-form-body{padding:17px}.kat-form-actions{justify-content:stretch}.kat-form-btn{flex:1}}
</style>

<div class="kat-form-page">
    <div class="kat-form-card">
        <div class="kat-form-head"><h4><i class="fas fa-edit"></i>Edit Kategori</h4></div>
        <div class="kat-form-body">
            <?php if ($errorKategori !== ''): ?>
                <div class="kat-form-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($errorKategori, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form action="index.php?halaman=editkategori&id=<?= (int)$id; ?>" method="POST">
                <label class="kat-form-label" for="namakategori">Nama Kategori</label>
                <input type="text" id="namakategori" name="namakategori" class="kat-form-input" value="<?= htmlspecialchars($namaInput, ENT_QUOTES, 'UTF-8'); ?>" maxlength="50" placeholder="Masukkan nama kategori" required>
                <div class="kat-form-help">Maksimal 50 karakter.</div>

                <div class="kat-form-actions">
                    <a href="index.php?halaman=kategoriadmin" class="kat-form-btn kat-form-back"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <button type="submit" class="kat-form-btn kat-form-save"><i class="fas fa-save"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
