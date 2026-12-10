<?php
if (!isset($koneksi)) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}

$role = strtolower($_SESSION['role'] ?? '');
if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    echo '<div class="alert alert-danger m-3">Akses ditolak. Silakan login kembali.</div>';
    return;
}

$pesan = $_GET['pesan'] ?? '';
?>

<style>
.guru-form-page,.guru-form-page *{box-sizing:border-box}
.guru-form-page{width:100%;min-height:65vh;padding:28px 20px;display:flex;justify-content:center;align-items:center;font:14px Arial,Helvetica,sans-serif;color:#334155}
.guru-form-card{width:100%;max-width:620px;overflow:hidden;background:#fff;border:1px solid #e2e8f0;border-radius:8px;box-shadow:0 3px 12px #0f172a0d}
.guru-form-head{padding:24px 25px 20px;text-align:center;border-bottom:1px solid #edf2f7}
.guru-form-icon{width:52px;height:52px;margin:0 auto 12px;display:flex;align-items:center;justify-content:center;border-radius:8px;background:#e0f2fe;color:#0284c7;font-size:22px}
.guru-form-head h4{margin:0 0 8px;color:#0f172a;font-size:22px;font-weight:700}
.guru-form-head p{margin:0;color:#64748b;font-size:13px;line-height:1.6}
.guru-form-body{padding:26px 28px}
.guru-field{margin-bottom:20px}
.guru-field label{display:block;margin-bottom:8px;color:#334155;font-size:13px;font-weight:700}
.guru-field input{display:block;width:100%;height:42px;padding:10px 12px;border:1px solid #cbd5e1;border-radius:5px;outline:none;background:#fff;color:#1e293b;font:14px Arial,Helvetica,sans-serif;transition:border-color .2s,box-shadow .2s}
.guru-field input:focus{border-color:#0284c7;box-shadow:0 0 0 3px #0284c71c}
.guru-field input::placeholder{color:#94a3b8}
.guru-form-alert{margin-bottom:18px;padding:12px 14px;border:1px solid #fecaca;border-radius:5px;background:#fef2f2;color:#991b1b;font-size:13px;line-height:1.6}
.guru-form-actions{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:26px;padding-top:20px;border-top:1px solid #e2e8f0}
.guru-form-actions .guru-btn-back,.guru-form-actions .guru-btn-save{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-width:130px;height:36px;padding:0 13px;border-radius:5px;font:600 12px Arial,Helvetica,sans-serif;line-height:1;text-decoration:none!important;white-space:nowrap;box-sizing:border-box;cursor:pointer;transition:background .2s,border-color .2s,color .2s}
.guru-form-actions .guru-btn-back{color:#475569!important;background:#fff!important;border:1px solid #cbd5e1!important}
.guru-form-actions .guru-btn-back:hover{color:#0369a1!important;background:#f0f9ff!important;border-color:#7dd3fc!important}
.guru-form-actions .guru-btn-save{color:#fff!important;background:#0284c7!important;border:1px solid #0284c7!important}
.guru-form-actions .guru-btn-save:hover{color:#fff!important;background:#0369a1!important;border-color:#0369a1!important;box-shadow:0 3px 8px #0284c72b}
.guru-form-actions .guru-btn-back:active,.guru-form-actions .guru-btn-save:active{transform:scale(.98)}
.guru-form-actions .guru-btn-back:focus-visible,.guru-form-actions .guru-btn-save:focus-visible{outline:3px solid #7dd3fc;outline-offset:2px}
@media(max-width:575px){.guru-form-page{padding:16px 10px;align-items:flex-start}.guru-form-head{padding:22px 16px}.guru-form-body{padding:20px 16px}.guru-form-head h4{font-size:20px}.guru-form-actions{flex-direction:row;align-items:center;justify-content:space-between;gap:8px}.guru-form-actions .guru-btn-back,.guru-form-actions .guru-btn-save{width:auto;min-width:0;flex:1;padding:0 8px;font-size:11px}}
</style>

<div class="guru-form-page">
    <div class="guru-form-card">
        <div class="guru-form-head">
            <div class="guru-form-icon"><i class="fas fa-user-plus"></i></div>
            <h4>Tambah Data Guru</h4>
            <p>Lengkapi identitas guru untuk menambah data pemilih.</p>
        </div>

        <div class="guru-form-body">
            <?php if ($pesan === 'nip sudah digunakan'): ?>
                <div class="guru-form-alert"><i class="fas fa-exclamation-circle"></i> NIP sudah digunakan oleh guru lain. Silakan periksa kembali.</div>
            <?php elseif ($pesan === 'kosong'): ?>
                <div class="guru-form-alert">Nama guru dan NIP wajib diisi.</div>
            <?php elseif ($pesan === 'gagal'): ?>
                <div class="guru-form-alert">Data guru gagal disimpan. Silakan coba kembali.</div>
            <?php elseif ($pesan === 'data terlalu panjang'): ?>
                <div class="guru-form-alert">Nama guru atau NIP terlalu panjang.</div>
            <?php elseif ($pesan === 'data tidak valid'): ?>
                <div class="guru-form-alert">Data tidak valid. Periksa kembali nama guru dan NIP.</div>
            <?php endif; ?>

            <form action="proses/prosesguru.php?aksi=tambah" method="POST" accept-charset="UTF-8">
                <div class="guru-field">
                    <label for="namaguru">Nama Lengkap Guru</label>
                    <input type="text" id="namaguru" name="namaguru" maxlength="50" placeholder="Masukkan nama lengkap guru" autocomplete="name" required>
                </div>

                <div class="guru-field">
                    <label for="nip">Nomor Induk Pegawai (NIP)</label>
                    <input type="text" id="nip" name="nip" maxlength="30" inputmode="numeric" placeholder="Masukkan NIP guru" required>
                </div>

                <div class="guru-form-actions">
                    <a href="index.php?halaman=guru" class="guru-btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <button type="submit" name="simpan" value="1" class="guru-btn-save"><i class="fas fa-save"></i> Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>