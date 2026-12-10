<?php
if (!isset($koneksi) || !$koneksi) require_once __DIR__ . '/../../../proses/koneksi.php';
if (session_status() === PHP_SESSION_NONE) require_once __DIR__ . '/../../../proses/session.php';

$role = strtolower($_SESSION['role'] ?? '');
if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    echo '<div class="alert alert-danger m-3">Akses ditolak. Silakan login sebagai admin atau petugas.</div>';
    return;
}

function createKandidatEscape($nilai) {
    return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
}

$hasilKategori = mysqli_query($koneksi, "SELECT idkategori,namakategori FROM kategori ORDER BY idkategori ASC");
if (!$hasilKategori) {
    echo '<div class="alert alert-danger m-3">Data kategori gagal dimuat.</div>';
    return;
}
$daftarKategori = [];
while ($baris = mysqli_fetch_assoc($hasilKategori)) $daftarKategori[] = $baris;

$pesan = $_GET['pesan'] ?? '';
$pesanTampil = '';
if ($pesan === 'data tidak valid') $pesanTampil = 'Periksa kembali data. Semua kolom wajib diisi.';
elseif ($pesan === 'foto tidak valid') $pesanTampil = 'Foto tidak valid. Gunakan JPG, PNG, atau WEBP maksimal 2 MB.';
elseif ($pesan === 'nomor urut sudah digunakan') $pesanTampil = 'Nomor urut tersebut sudah digunakan pada kategori yang sama.';
elseif ($pesan === 'kategori tidak ditemukan') $pesanTampil = 'Kategori yang dipilih tidak ditemukan.';
elseif ($pesan === 'gagal') $pesanTampil = 'Data kandidat gagal disimpan. Silakan coba kembali.';
?>

<style>
.create-kandidat-page,.create-kandidat-page *{box-sizing:border-box}
.create-kandidat-page{width:100%;padding:24px;font:14px Arial,Helvetica,sans-serif;color:#334155}
.create-kandidat-card{width:100%;max-width:760px;margin:0 auto;overflow:hidden;border:1px solid #e2e8f0;border-radius:8px;background:#fff;box-shadow:0 3px 12px #0f172a08}
.create-kandidat-header{padding:22px 20px;text-align:center;color:#fff;background:linear-gradient(120deg,#0284c7,#06b6d4)}
.create-kandidat-header .header-icon{display:flex;align-items:center;justify-content:center;width:45px;height:45px;margin:0 auto 10px;border:1px solid #ffffff40;border-radius:6px;background:#ffffff20;font-size:20px}
.create-kandidat-header h4{margin:0 0 7px;font-size:21px;font-weight:700}
.create-kandidat-header p{margin:0;color:#e0f2fe;font-size:13px;line-height:1.6}
.create-kandidat-body{padding:26px 30px}
.create-kandidat-form .form-group{margin-bottom:18px}
.create-kandidat-form label{display:block;margin-bottom:7px;color:#334155;font-size:13px;font-weight:600}
.create-kandidat-form .form-control{display:block;width:100%;min-height:41px;padding:10px 12px;border:1px solid #cbd5e1;border-radius:5px;background:#fff;color:#334155;font:14px Arial,Helvetica,sans-serif;box-shadow:none}
.create-kandidat-form .form-control:focus{border-color:#0284c7;outline:0;box-shadow:0 0 0 3px #0284c71a}
.create-kandidat-form textarea.form-control{min-height:110px;resize:vertical;line-height:1.6}
.create-kandidat-form input[type=file].form-control{height:auto;padding:9px;background:#f8fafc}
.create-kandidat-help{display:block;margin-top:7px;color:#64748b;font-size:12px;line-height:1.6}
.create-kandidat-preview{display:none;width:120px;height:145px;margin:13px auto 0;object-fit:cover;border:1px solid #e2e8f0;border-radius:5px}
.create-kandidat-actions{display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:10px;margin-top:24px;padding-top:20px;border-top:1px solid #edf2f7}
.create-kandidat-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:150px;min-height:40px;padding:10px 16px;border:1px solid transparent;border-radius:5px;font:600 13px Arial,Helvetica,sans-serif;text-decoration:none!important;white-space:nowrap;cursor:pointer}
.create-kandidat-btn-cancel{background:#f1f5f9;border-color:#e2e8f0;color:#475569!important}
.create-kandidat-btn-save{background:#0284c7;border-color:#0284c7;color:#fff!important}
.create-kandidat-btn-cancel:hover{background:#e2e8f0}
.create-kandidat-btn-save:hover{background:#0369a1}
.create-kandidat-btn:focus-visible{outline:3px solid #7dd3fc;outline-offset:2px}
@media(max-width:600px){.create-kandidat-page{padding:12px}.create-kandidat-body{padding:20px 15px}.create-kandidat-actions{align-items:stretch;flex-direction:column}.create-kandidat-btn{width:100%}}
</style>

<div class="create-kandidat-page">
    <div class="create-kandidat-card">
        <div class="create-kandidat-header">
            <div class="header-icon"><i class="fas fa-user-plus"></i></div>
            <h4>Tambah Kandidat Baru</h4>
            <p>Lengkapi informasi kandidat E-Voting OSIS Nurul.</p>
        </div>
        <div class="create-kandidat-body">
            <?php if ($pesanTampil !== ''): ?>
                <div class="alert alert-warning"><?= createKandidatEscape($pesanTampil); ?></div>
            <?php endif; ?>

            <form action="proses/proseskandidat.php?aksi=tambah" method="POST" enctype="multipart/form-data" class="create-kandidat-form">
                <div class="form-group">
                    <label for="idkategori">Kategori Kandidat</label>
                    <select name="idkategori" id="idkategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($daftarKategori as $kategori): ?>
                            <option value="<?= (int)$kategori['idkategori']; ?>" <?= (int)($_POST['idkategori'] ?? 0) === (int)$kategori['idkategori'] ? 'selected' : ''; ?>><?= createKandidatEscape($kategori['namakategori']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="nomorurut">Nomor Urut</label>
                    <input type="number" name="nomorurut" id="nomorurut" class="form-control" min="1" placeholder="Contoh: 1" required value="<?= createKandidatEscape($_POST['nomorurut'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="nama">Nama Kandidat</label>
                    <input type="text" name="nama" id="nama" class="form-control" maxlength="50" placeholder="Masukkan nama kandidat" required value="<?= createKandidatEscape($_POST['nama'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="visi">Visi Kandidat</label>
                    <textarea name="visi" id="visi" class="form-control" maxlength="500" placeholder="Tuliskan visi kandidat..." required><?= createKandidatEscape($_POST['visi'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="misi">Misi Kandidat</label>
                    <textarea name="misi" id="misi" class="form-control" maxlength="500" placeholder="Tuliskan misi kandidat..." required><?= createKandidatEscape($_POST['misi'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="foto">Foto Kandidat</label>
                    <input type="file" name="foto" id="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                    <small class="create-kandidat-help">Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</small>
                    <img id="previewFotoKandidat" class="create-kandidat-preview" alt="Pratinjau foto kandidat">
                </div>
                <div class="create-kandidat-actions">
                    <a href="index.php?halaman=kandidatadmin" class="create-kandidat-btn create-kandidat-btn-cancel"><i class="fas fa-arrow-left"></i>Kembali</a>
                    <button type="submit" name="simpan" class="create-kandidat-btn create-kandidat-btn-save"><i class="fas fa-save"></i>Simpan Kandidat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function(){
    const input=document.getElementById('foto'),preview=document.getElementById('previewFotoKandidat');
    if(!input||!preview)return;
    let urlLama='';
    input.addEventListener('change',function(){
        const file=this.files&&this.files[0];
        if(urlLama){URL.revokeObjectURL(urlLama);urlLama='';}
        if(!file){preview.removeAttribute('src');preview.style.display='none';return;}
        if(!['image/jpeg','image/png','image/webp'].includes(file.type)){alert('Pilih foto berformat JPG, PNG, atau WEBP.');this.value='';preview.style.display='none';return;}
        if(file.size>2*1024*1024){alert('Ukuran foto maksimal 2 MB.');this.value='';preview.style.display='none';return;}
        urlLama=URL.createObjectURL(file);preview.src=urlLama;preview.style.display='block';
    });
})();
</script>
