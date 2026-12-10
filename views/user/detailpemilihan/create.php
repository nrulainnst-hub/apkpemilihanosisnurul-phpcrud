<?php
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}

$role = strtolower($_SESSION['role'] ?? '');

if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    exit('403 - Anda tidak memiliki hak akses ke halaman ini.');
}
?>

<style>
.detail-info-page{padding:20px 24px 28px;font-family:Arial,Helvetica,sans-serif;color:#343a40}
.detail-info-card{background:#fff;border:1px solid #e3eaf2;border-radius:10px;box-shadow:0 2px 8px #1e375a08;overflow:hidden}
.detail-info-header{padding:16px 20px;border-bottom:1px solid #e9eef5}
.detail-info-header h5{margin:0;color:#000;font-size:17px;font-weight:600}
.detail-info-body{padding:40px 24px;text-align:center}
.detail-info-icon{display:inline-flex;align-items:center;justify-content:center;width:72px;height:72px;margin-bottom:18px;border-radius:50%;background:#eff8ff;color:#2878f0;font-size:30px}
.detail-info-body h5{margin:0 0 12px;color:#222;font-size:20px;font-weight:600}
.detail-info-body p{max-width:650px;margin:0 auto 24px;color:#718096;font-size:14px;line-height:1.8}
.detail-info-btn{display:inline-block;padding:10px 17px;border-radius:6px;background:#2878f0;color:#fff!important;text-decoration:none!important;font-size:13px;font-weight:600}
.detail-info-btn:hover{background:#1769d2}
@media(max-width:768px){.detail-info-page{padding:16px 12px 24px}.detail-info-header{padding:15px}.detail-info-body{padding:30px 16px}.detail-info-body h5{font-size:18px}}
</style>

<div class="detail-info-page">
    <div class="detail-info-card">
        <div class="detail-info-header">
            <h5><i class="fas fa-info-circle mr-2" style="color:#2878f0"></i>Informasi Detail Pemilihan</h5>
        </div>

        <div class="detail-info-body">
            <div class="detail-info-icon">
                <i class="fas fa-clipboard-check"></i>
            </div>

            <h5>Detail Dibuat Otomatis</h5>

            <p>
                Data detail pemilihan akan tersimpan secara otomatis setelah
                siswa atau guru berhasil memilih kandidat Ketua dan Wakil Ketua OSIS.
                Data ini tidak perlu ditambahkan secara manual.
            </p>

            <a href="index.php?halaman=detailpemilihan" class="detail-info-btn">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Detail Pemilihan
            </a>
        </div>
    </div>
</div>
