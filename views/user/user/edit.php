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
    echo '<div class="alert alert-danger m-3">ID user tidak valid. <a href="index.php?halaman=user">Kembali</a></div>';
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
    echo '<div class="alert alert-warning m-3">Data user tidak ditemukan. <a href="index.php?halaman=user">Kembali</a></div>';
    return;
}

if (!function_exists('editUserEscape')) {
    function editUserEscape($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

$foto = basename((string)($user['foto'] ?? ''));
$fotoPath = __DIR__ . '/../../../assets/images/user/' . $foto;
$fotoUrl = 'assets/images/user/' . rawurlencode($foto);

if ($foto === '' || !is_file($fotoPath)) {
    $fotoUrl = 'assets/images/user/default.png';
}
?>

<style>
    /* POPUP FOTO PROFIL */
    .foto-preview-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 99999;
        background: rgba(15, 23, 42, .85);
        align-items: center;
        justify-content: center;
        padding: 20px
    }

    .foto-preview-modal.aktif {
        display: flex
    }

    .foto-preview-content {
        position: relative;
        max-width: 90vw;
        max-height: 90vh
    }

    .foto-preview-content img {
        display: block;
        max-width: 90vw;
        max-height: 85vh;
        object-fit: contain;
        border-radius: 12px;
        border: 4px solid #fff;
        box-shadow: 0 10px 40px #0006
    }

    .foto-preview-close {
        position: absolute;
        top: -15px;
        right: -15px;
        width: 38px;
        height: 38px;
        border: 0;
        border-radius: 50%;
        background: #fff;
        color: #0f172a;
        font-size: 25px;
        font-weight: bold;
        cursor: pointer
    }

    .edit-user-photo img {
        cursor: zoom-in
    }

    .edit-user-page {
        width: 100%;
        padding: 24px 18px;
        font-family: Arial, Helvetica, sans-serif;
        color: #1e293b
    }

    .edit-user-card {
        width: 100%;
        max-width: 850px;
        margin: auto;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 5px 22px #0f172a0d;
        overflow: hidden
    }

    .edit-user-header {
        padding: 22px 28px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0
    }

    .edit-user-header h3 {
        margin: 0 0 6px;
        font-size: 23px;
        font-weight: 700
    }

    .edit-user-header p {
        margin: 0;
        color: #64748b;
        font-size: 13px
    }

    .edit-user-body {
        padding: 26px 28px
    }

    .edit-user-photo {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e2e8f0
    }

    .edit-user-photo img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #e0f2fe;
        background: #f1f5f9
    }

    .edit-user-photo strong {
        display: block;
        margin-bottom: 5px;
        font-size: 14px
    }

    .edit-user-photo span {
        font-size: 12px;
        color: #64748b
    }

    .edit-user-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 24px
    }

    .edit-user-field {
        min-width: 0
    }

    .edit-user-field label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #334155
    }

    .edit-user-field input,
    .edit-user-field select {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        font: 14px Arial, sans-serif;
        color: #1e293b;
        box-sizing: border-box
    }

    .edit-user-field input:focus,
    .edit-user-field select:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px #0284c720
    }

    .edit-user-field input[type=file] {
        padding: 7px;
        font-size: 13px
    }

    .edit-user-hint {
        display: block;
        margin-top: 6px;
        color: #64748b;
        font-size: 12px
    }

    .edit-user-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 26px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0
    }

    .edit-user-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 10px 20px;
        border: 0;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
        box-sizing: border-box
    }

    .edit-user-save {
        background: #0284c7;
        color: #fff !important
    }

    .edit-user-save:hover {
        background: #0369a1
    }

    .edit-user-cancel {
        background: #e2e8f0;
        color: #334155 !important
    }

    @media(max-width:600px) {
        .edit-user-page {
            padding: 12px 8px
        }

        .edit-user-header,
        .edit-user-body {
            padding: 20px 16px
        }

        .edit-user-grid {
            grid-template-columns: 1fr;
            gap: 16px
        }

        .edit-user-header h3 {
            font-size: 20px
        }

        .edit-user-actions {
            flex-direction: column-reverse
        }

        .edit-user-btn {
            width: 100%
        }
    }
</style>

<div class="edit-user-page">
    <section class="edit-user-card">
        <div class="edit-user-header">
            <h3>Edit Data User</h3>
            <p>Perbarui informasi akun administrator atau petugas.</p>
        </div>

        <div class="edit-user-body">
            <div class="edit-user-photo">
                <img src="<?= editUserEscape($fotoUrl); ?>"
                    alt="Foto user"
                    onclick="bukaFotoProfil(this.src)"
                    onerror="this.onerror=null;this.src='assets/images/user/default.png';">
                <div>
                    <strong><?= editUserEscape($user['namauser']); ?></strong>
                    <span>ID User: <?= (int)$user['iduser']; ?></span>
                </div>
            </div>

            <form action="proses/prosesuser.php?aksi=edit" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="iduser" value="<?= (int)$user['iduser']; ?>">

                <div class="edit-user-grid">
                    <div class="edit-user-field">
                        <label for="namauser">Nama User</label>
                        <input type="text" id="namauser" name="namauser" maxlength="50"
                            value="<?= editUserEscape($user['namauser']); ?>" required>
                    </div>

                    <div class="edit-user-field">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" maxlength="50" autocomplete="username"
                            value="<?= editUserEscape($user['username']); ?>" required>
                    </div>

                    <div class="edit-user-field">
                        <label for="password">Password Baru</label>
                        <input type="password" id="password" name="password" minlength="6" autocomplete="new-password">
                        <span class="edit-user-hint">Kosongkan jika password tidak ingin diganti.</span>
                    </div>

                    <div class="edit-user-field">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="petugas" <?= $user['role'] === 'petugas' ? 'selected' : ''; ?>>Petugas</option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>

                    <div class="edit-user-field">
                        <label for="alamat">Alamat</label>
                        <input type="text" id="alamat" name="alamat" maxlength="100"
                            value="<?= editUserEscape($user['alamat'] ?? ''); ?>" required>
                    </div>

                    <div class="edit-user-field">
                        <label for="nohp">No. HP</label>
                        <input type="tel" id="nohp" name="nohp" maxlength="15" pattern="[0-9+() -]{8,15}"
                            value="<?= editUserEscape($user['nohp'] ?? ''); ?>" required>
                    </div>

                    <div class="edit-user-field">
                        <label for="foto">Ganti Foto Profil (opsional)</label>
                        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <span class="edit-user-hint">JPG, PNG, atau WEBP. Kosongkan jika tetap memakai foto sekarang.</span>
                    </div>
                </div>

                <div class="edit-user-actions">
                    <a href="index.php?halaman=user" class="edit-user-btn edit-user-cancel">Kembali</a>
                    <button type="submit" class="edit-user-btn edit-user-save">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </section>
</div>
<div class="foto-preview-modal" id="fotoPreviewModal" onclick="tutupFotoProfil(event)">
    <div class="foto-preview-content">
        <button type="button" class="foto-preview-close" onclick="tutupFotoProfil(event)">×</button>
        <img id="fotoPreviewBesar" src="" alt="Foto profil ukuran besar">
    </div>
</div>

<script>
function bukaFotoProfil(src) {
    document.getElementById('fotoPreviewBesar').src = src;
    document.getElementById('fotoPreviewModal').classList.add('aktif');
}

function tutupFotoProfil(event) {
    if (
        event.target.id === 'fotoPreviewModal' ||
        event.target.classList.contains('foto-preview-close')
    ) {
        document.getElementById('fotoPreviewModal').classList.remove('aktif');
        document.getElementById('fotoPreviewBesar').src = '';
    }
}
</script>