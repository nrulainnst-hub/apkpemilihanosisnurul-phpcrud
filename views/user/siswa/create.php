<?php
if (!isset($koneksi) || !$koneksi) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}

$role = strtolower($_SESSION['role'] ?? '');
if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    echo '<div class="alert alert-danger m-3">Akses ditolak.</div>';
    return;
}
?>

<style>
.create-siswa-page,.create-siswa-page *{box-sizing:border-box}.create-siswa-page{width:100%;padding:22px;font:14px Arial,Helvetica,sans-serif;color:#334155}.create-siswa-card{width:100%;max-width:650px;margin:0 auto;overflow:hidden;background:#fff;border:1px solid #e2e8f0;border-radius:10px;box-shadow:0 3px 12px #0f172a0a}.create-siswa-head{padding:19px 22px;border-bottom:1px solid #e2e8f0;background:#f8fbff}.create-siswa-head h4{margin:0 0 5px;color:#1e293b;font-size:20px;font-weight:600}.create-siswa-head p{margin:0;color:#64748b;font-size:13px;line-height:1.5}.create-siswa-body{padding:22px}.create-siswa-field{margin-bottom:16px}.create-siswa-field label{display:block;margin-bottom:7px;color:#334155;font-size:13px;font-weight:600}.create-siswa-field input{width:100%;height:41px;padding:9px 11px;border:1px solid #cbd5e1;border-radius:5px;background:#fff;color:#334155;font:14px Arial,sans-serif;outline:none}.create-siswa-field input:focus{border-color:#0284c7;box-shadow:0 0 0 2px #0284c71c}.create-siswa-field input::placeholder{color:#94a3b8}.create-siswa-actions{display:flex;justify-content:flex-end;flex-wrap:wrap;gap:8px;margin-top:21px;padding-top:16px;border-top:1px solid #e2e8f0}.create-siswa-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:9px 13px;border:1px solid transparent;border-radius:5px;font:600 13px Arial,sans-serif;text-decoration:none!important;cursor:pointer}.create-siswa-back{border-color:#cbd5e1;background:#fff;color:#475569!important}.create-siswa-save{border-color:#0284c7;background:#0284c7;color:#fff!important}.create-siswa-back:hover{background:#f1f5f9}.create-siswa-save:hover{background:#0369a1}
@media(max-width:575px){.create-siswa-page{padding:12px}.create-siswa-head{padding:16px}.create-siswa-body{padding:16px}.create-siswa-actions{flex-direction:column-reverse}.create-siswa-btn{width:100%}}
</style>

<div class="create-siswa-page">
    <div class="create-siswa-card">
        <div class="create-siswa-head">
            <h4><i class="fas fa-user-plus mr-2" style="color:#0284c7"></i>Tambah Data Siswa</h4>
            <p>Lengkapi identitas siswa untuk menambah data pemilih.</p>
        </div>
        <div class="create-siswa-body">
            <form action="proses/prosessiswa.php?aksi=tambah" method="POST" accept-charset="UTF-8">
                <div class="create-siswa-field">
                    <label for="namasiswa">Nama Lengkap Siswa</label>
                    <input type="text" id="namasiswa" name="namasiswa" maxlength="50" placeholder="Masukkan nama lengkap siswa" autocomplete="name" required>
                </div>
                <div class="create-siswa-field">
                    <label for="nisn">Nomor Induk Siswa Nasional (NISN)</label>
                    <input type="text" id="nisn" name="nisn" maxlength="14" inputmode="numeric" placeholder="Masukkan NISN" required>
                </div>
                <div class="create-siswa-field">
                    <label for="kelas">Kelas</label>
                    <input type="text" id="kelas" name="kelas" maxlength="30" placeholder="Contoh: XI RPL 2" required>
                </div>
                <div class="create-siswa-actions">
                    <a href="index.php?halaman=siswa" class="create-siswa-btn create-siswa-back"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <button type="submit" class="create-siswa-btn create-siswa-save"><i class="fas fa-save"></i> Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>