<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../../proses/koneksi.php';
require_once __DIR__ . '/../../../proses/session.php';

if (!function_exists('cekAdmin')) {
    die('Fungsi cekAdmin() tidak ditemukan.');
}
cekAdmin();
?>

<style>
.create-user-page{width:100%;padding:24px 18px;font-family:Arial,Helvetica,sans-serif;color:#1e293b}
.create-user-card{width:100%;max-width:850px;margin:auto;background:#fff;border:1px solid #e2e8f0;border-radius:14px;box-shadow:0 5px 22px #0f172a0d;overflow:hidden}
.create-user-header{padding:22px 28px;background:#f8fafc;border-bottom:1px solid #e2e8f0}
.create-user-header h3{margin:0 0 6px;font-size:23px;font-weight:700}
.create-user-header p{margin:0;color:#64748b;font-size:13px}
.create-user-body{padding:26px 28px}
.create-user-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px 24px}
.create-user-field{min-width:0}
.create-user-field label{display:block;margin-bottom:8px;font-size:14px;font-weight:600;color:#334155}
.create-user-field input,.create-user-field select{display:block;width:100%;min-height:42px;padding:9px 12px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;font:14px Arial,sans-serif;color:#1e293b;box-sizing:border-box}
.create-user-field input:focus,.create-user-field select:focus{outline:none;border-color:#0284c7;box-shadow:0 0 0 3px #0284c720}
.create-user-field input[type=file]{padding:7px;font-size:13px}
.create-user-hint{display:block;margin-top:6px;color:#64748b;font-size:12px}
.create-user-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:26px;padding-top:20px;border-top:1px solid #e2e8f0}
.create-user-btn{display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:10px 20px;border:0;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none;cursor:pointer;box-sizing:border-box}
.create-user-save{background:#0284c7;color:#fff}
.create-user-save:hover{background:#0369a1;color:#fff}
.create-user-cancel{background:#e2e8f0;color:#334155}
@media(max-width:600px){.create-user-page{padding:12px 8px}.create-user-header,.create-user-body{padding:20px 16px}.create-user-grid{grid-template-columns:1fr;gap:16px}.create-user-header h3{font-size:20px}.create-user-actions{flex-direction:column-reverse}.create-user-btn{width:100%}}
</style>

<div class="create-user-page">
    <section class="create-user-card">
        <div class="create-user-header">
            <h3>Tambah User Baru</h3>
            <p>Lengkapi data administrator atau petugas di bawah ini.</p>
        </div>

        <div class="create-user-body">
            <form action="proses/prosesuser.php?aksi=tambah" method="POST" enctype="multipart/form-data">
                <div class="create-user-grid">
                    <div class="create-user-field">
                        <label for="namauser">Nama User</label>
                        <input type="text" id="namauser" name="namauser" maxlength="50" required>
                    </div>

                    <div class="create-user-field">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" maxlength="50" autocomplete="username" required>
                    </div>

                    <div class="create-user-field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" minlength="6" autocomplete="new-password" required>
                        <span class="create-user-hint">Minimal 6 karakter.</span>
                    </div>

                    <div class="create-user-field">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="petugas">Petugas</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="create-user-field">
                        <label for="alamat">Alamat</label>
                        <input type="text" id="alamat" name="alamat" maxlength="100" required>
                    </div>

                    <div class="create-user-field">
                        <label for="nohp">No. HP</label>
                        <input type="tel" id="nohp" name="nohp" maxlength="15" pattern="[0-9+() -]{8,15}" required>
                    </div>

                    <div class="create-user-field">
                        <label for="foto">Foto Profil (opsional)</label>
                        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <span class="create-user-hint">Format JPG, PNG, atau WEBP.</span>
                    </div>
                </div>

                <div class="create-user-actions">
                    <a href="index.php?halaman=user" class="create-user-btn create-user-cancel">Kembali</a>
                    <button type="submit" class="create-user-btn create-user-save">Simpan User</button>
                </div>
            </form>
        </div>
    </section>
</div>
