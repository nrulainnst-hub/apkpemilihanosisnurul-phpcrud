<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($koneksi)) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}
require_once __DIR__ . '/../../../proses/session.php';

$role = strtolower($_SESSION['role'] ?? '');
if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    exit('403 - Anda tidak memiliki hak akses ke halaman ini.');
}
?>

<style>
.create-pemilihan-page{width:100%;padding:24px 20px;font-family:Arial,Helvetica,sans-serif;color:#263238;box-sizing:border-box}
.create-pemilihan-card{width:100%;max-width:760px;margin:10px auto;background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 4px 18px #0f172a0a;overflow:hidden}
.create-pemilihan-line{height:5px;background:linear-gradient(90deg,#0284c7,#38bdf8,#22d3ee)}
.create-pemilihan-body{padding:32px 30px;text-align:center}
.create-pemilihan-icon{display:flex;align-items:center;justify-content:center;width:68px;height:68px;margin:0 auto 18px;border-radius:50%;background:#e0f2fe;color:#0284c7;font-size:29px}
.create-pemilihan-body h4{margin:0 0 12px;font-size:21px;font-weight:700;line-height:1.5}
.create-pemilihan-body p{max-width:560px;margin:0 auto 24px;color:#64748b;font-size:14px;line-height:1.8}
.create-pemilihan-note{max-width:560px;margin:0 auto 24px;padding:13px 16px;background:#f0f9ff;border:1px solid #bae6fd;border-radius:8px;color:#075985;font-size:13px;line-height:1.7;text-align:left}
.create-pemilihan-actions{display:flex;justify-content:center;gap:10px;flex-wrap:wrap}
.create-pemilihan-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:40px;padding:10px 18px;border-radius:7px;background:#0284c7;color:#fff!important;text-decoration:none!important;font-size:13px;font-weight:600;box-sizing:border-box}
.create-pemilihan-btn:hover{background:#0369a1}
@media(max-width:600px){.create-pemilihan-page{padding:14px 8px}.create-pemilihan-body{padding:25px 17px}.create-pemilihan-body h4{font-size:19px}.create-pemilihan-body p{font-size:13px}.create-pemilihan-actions{flex-direction:column}.create-pemilihan-btn{width:100%}}
</style>

<div class="create-pemilihan-page">
    <section class="create-pemilihan-card">
        <div class="create-pemilihan-line"></div>

        <div class="create-pemilihan-body">
            <div class="create-pemilihan-icon">
                <i class="fas fa-vote-yea"></i>
            </div>

            <h4>Entri Pemilihan Manual Dinonaktifkan</h4>

            <p>
                Data suara tidak dapat ditambahkan secara manual melalui halaman ini.
                Pemilih harus masuk menggunakan akun siswa atau guru masing-masing.
                Data pemilihan akan tersimpan melalui proses voting.
            </p>

            <div class="create-pemilihan-note">
                <i class="fas fa-info-circle"></i>
                <strong> Informasi:</strong> Gunakan halaman ini untuk melihat keterangan.
                Untuk memeriksa suara yang masuk, silakan kembali ke Data Pemilihan.
            </div>

            <div class="create-pemilihan-actions">
                <a href="index.php?halaman=pemilihan" class="create-pemilihan-btn">
                    <i class="fas fa-arrow-left"></i> Kembali ke Data Pemilihan
                </a>
            </div>
        </div>
    </section>
</div>
