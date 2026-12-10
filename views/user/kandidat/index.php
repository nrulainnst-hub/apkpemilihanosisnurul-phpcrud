
<?php
if (!isset($koneksi) || !$koneksi) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}

if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}

/* =========================================================
   VALIDASI AKSES
========================================================= */
$role = strtolower($_SESSION['role'] ?? '');

if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    echo '<div class="alert alert-danger m-3">Akses ditolak.</div>';
    return;
}

/* =========================================================
   DATA VISI DAN MISI DARI FILE PHP
========================================================= */
require_once __DIR__ . '/../../../proses/prosesvisimisi.php';

if (!function_exists('kandidatIndexEscape')) {
    function kandidatIndexEscape($nilai)
    {
        return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

/* =========================================================
   AMBIL DATA KANDIDAT TANPA KOLOM VISI DAN MISI DATABASE
========================================================= */
$sql = "SELECT k.idkandidat, k.idkategori, k.nomorurut, k.nama, k.foto, ka.namakategori
        FROM kandidat k
        LEFT JOIN kategori ka ON k.idkategori = ka.idkategori
        ORDER BY k.idkategori ASC, k.nomorurut ASC";

$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    error_log('Gagal mengambil kandidat: ' . mysqli_error($koneksi));
    echo '<div class="alert alert-danger m-3">Data kandidat gagal dimuat.</div>';
    return;
}

$jumlahKandidat = mysqli_num_rows($hasil);
$pesan = $_GET['pesan'] ?? '';

$notifikasi = [
    'tambahberhasil' => ['success', 'Data kandidat berhasil ditambahkan.'],
    'editberhasil'   => ['success', 'Data kandidat berhasil diperbarui.'],
    'hapusberhasil'  => ['success', 'Data kandidat berhasil dihapus.'],
    'gagal'          => ['danger', 'Proses gagal. Periksa kembali data kandidat.'],
    'aksesditolak'   => ['danger', 'Akses ditolak.']
];
?>

<style>
.kandidat-list-page,.kandidat-list-page *{box-sizing:border-box}
.kandidat-list-page{width:100%;padding:20px;color:#334155;font:14px Arial,Helvetica,sans-serif}
.kandidat-list-card{width:100%;overflow:hidden;border:1px solid #e2e8f0;border-radius:8px;background:#fff;box-shadow:0 3px 12px #0f172a08}
.kandidat-list-head{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;padding:18px 20px;border-bottom:1px solid #e5eaf0}
.kandidat-heading h4{margin:0 0 6px;color:#334155;font-size:21px;font-weight:700}
.kandidat-heading h4 i{color:#0789c9}
.kandidat-heading p{margin:0;color:#64748b;font-size:13px;line-height:1.5}
.kandidat-header{display:flex;align-items:center;justify-content:flex-end;margin-left:auto;padding:0;background:transparent;border:0}
.btn-tambah-kandidat{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:9px 15px;border:1px solid #0789c9;border-radius:6px;background:#0789c9;color:#fff!important;font-size:14px;font-weight:600;text-decoration:none!important;white-space:nowrap;transition:background .2s,border-color .2s}
.btn-tambah-kandidat:hover{background:#0675ad;border-color:#0675ad}
.kandidat-alert{margin:14px 18px;padding:11px 14px;border:1px solid transparent;border-radius:5px;font-size:13px;line-height:1.5}
.kandidat-alert i{margin-right:7px}
.kandidat-alert.success{background:#f0fdf4;border-color:#bbf7d0;color:#166534}
.kandidat-alert.danger{background:#fef2f2;border-color:#fecaca;color:#991b1b}
.kandidat-table-scroll{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
.kandidat-table{width:100%;min-width:800px;margin:0;border-collapse:collapse;background:#fff;font:14px Arial,Helvetica,sans-serif}
.kandidat-table th{padding:12px 14px;border-bottom:1px solid #dbe5ef;background:#f0f9ff;color:#334155;font-weight:700;text-align:left;white-space:nowrap}
.kandidat-table td{padding:13px 14px;border-top:1px solid #edf2f7;color:#475569;vertical-align:middle}
.kandidat-table tbody tr:hover{background:#f8fcff}
.kandidat-table th:first-child,.kandidat-table td:first-child{width:155px;text-align:center}
.kandidat-table th:nth-child(2),.kandidat-table td:nth-child(2){width:170px}
.kandidat-table th:nth-child(4),.kandidat-table td:nth-child(4){width:150px;text-align:center}
.kandidat-photo-area{display:flex;align-items:center;justify-content:center;gap:8px}
.kandidat-number{display:inline-flex;align-items:center;justify-content:center;min-width:28px;height:28px;padding:0 6px;border:1px solid #bae6fd;border-radius:5px;background:#e0f2fe;color:#0369a1;font-weight:700}
.kandidat-photo,.kandidat-photo-empty{display:flex;align-items:center;justify-content:center;width:65px;height:76px;border:1px solid #e2e8f0;border-radius:5px;background:#f8fafc}
.kandidat-photo{object-fit:cover;object-position:center}
.kandidat-photo-empty{padding:5px;color:#64748b;font-size:10px;text-align:center}
.kandidat-photo-category{margin-top:8px;text-align:center}
.kandidat-category{display:inline-block;padding:4px 8px;border:1px solid #bae6fd;border-radius:5px;background:#e0f2fe;color:#0369a1;font-size:11px;font-weight:700}
.kandidat-name{color:#334155;font-size:14px;font-weight:700;overflow-wrap:anywhere}
.kandidat-vm{max-width:390px;font-size:13px;line-height:1.55;overflow-wrap:anywhere}
.kandidat-vm strong{display:block;margin-bottom:3px;color:#0f172a;font-size:13px}
.kandidat-vm-text{white-space:pre-line;overflow-wrap:anywhere}
.kandidat-vm-misi{margin-top:7px}
.kandidat-vm ol{margin:0;padding-left:20px}
.kandidat-vm li{margin-bottom:5px}
.kandidat-vm li:last-child{margin-bottom:0}
.kandidat-actions{display:flex;align-items:center;justify-content:center;gap:5px;white-space:nowrap}
.kandidat-actions form{display:flex;margin:0}
.kandidat-action{display:inline-flex;align-items:center;justify-content:center;gap:5px;height:32px;min-width:34px;padding:0 8px;border:1px solid transparent;border-radius:5px;font:600 12px Arial,Helvetica,sans-serif;text-decoration:none!important;cursor:pointer;transition:background .2s}
.kandidat-action-view{background:#e0f2fe;border-color:#bae6fd;color:#0369a1!important}
.kandidat-action-edit{background:#ecfeff;border-color:#a5f3fc;color:#0e7490!important}
.kandidat-action-delete{width:34px;padding:0;background:#fff1f2;border-color:#fecdd3;color:#be123c!important}
.kandidat-action-view:hover{background:#0284c7;border-color:#0284c7;color:#fff!important}
.kandidat-action-edit:hover{background:#cffafe;border-color:#67e8f9;color:#155e75!important}
.kandidat-action-delete:hover{background:#ffe4e6;border-color:#fda4af;color:#9f1239!important}
.kandidat-empty{padding:28px!important;color:#64748b!important;text-align:center;line-height:1.8}
.kandidat-list-foot{padding:11px 16px;border-top:1px solid #e5eaf0;color:#64748b;font-size:12px;line-height:1.5}
.kandidat-list-foot i{color:#0789c9}
.btn-tambah-kandidat:focus-visible,.kandidat-action:focus-visible{outline:3px solid #7dd3fc;outline-offset:2px}
@media(max-width:768px){.kandidat-list-page{padding:14px}.kandidat-list-head{padding:15px}.kandidat-table th,.kandidat-table td{padding:11px}}
@media(max-width:520px){.kandidat-list-page{padding:9px}.kandidat-list-head{align-items:flex-start}.kandidat-heading h4{font-size:19px}.kandidat-header{width:100%;margin-left:0;justify-content:flex-start}.btn-tambah-kandidat{padding:8px 12px;font-size:13px}.kandidat-alert{margin:12px;padding:10px}.kandidat-list-foot{padding:10px}}
</style>

<div class="kandidat-list-page">
    <div class="kandidat-list-card">
        <div class="kandidat-list-head">
            <div class="kandidat-heading">
                <h4><i class="fas fa-users mr-2"></i>Kelola Kandidat</h4>
                <p>Kelola data calon Ketua dan Wakil Ketua OSIS.</p>
            </div>
            <div class="kandidat-header">
                <a href="index.php?halaman=createkandidat" class="btn-tambah-kandidat">
                    <i class="fas fa-plus"></i><span>Tambah Kandidat</span>
                </a>
            </div>
        </div>

        <?php if (isset($notifikasi[$pesan])): ?>
            <div class="kandidat-alert <?= kandidatIndexEscape($notifikasi[$pesan][0]); ?>">
                <i class="fas <?= $notifikasi[$pesan][0] === 'success' ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                <?= kandidatIndexEscape($notifikasi[$pesan][1]); ?>
            </div>
        <?php endif; ?>

        <div class="kandidat-table-scroll">
            <table class="kandidat-table">
                <thead>
                    <tr>
                        <th>Foto Kandidat</th>
                        <th>Nama Kandidat</th>
                        <th>Visi dan Misi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($jumlahKandidat > 0): ?>
                        <?php while ($kandidat = mysqli_fetch_assoc($hasil)): ?>
                            <?php
                            $id = (int)$kandidat['idkandidat'];
                            $foto = basename((string)($kandidat['foto'] ?? ''));
                            $lokasiFoto = __DIR__ . '/../../../assets/images/kandidat/' . $foto;
                            $urlFoto = 'assets/images/kandidat/' . rawurlencode($foto);

                            $visiKandidat = $dataVisiMisi[$id]['visi'] ?? '';
                            $misiKandidat = $dataVisiMisi[$id]['misi'] ?? [];
                            ?>
                            <tr>
                                <td>
                                    <div class="kandidat-photo-area">
                                        <span class="kandidat-number"><?= (int)$kandidat['nomorurut']; ?></span>
                                        <?php if ($foto !== '' && is_file($lokasiFoto)): ?>
                                            <img src="<?= kandidatIndexEscape($urlFoto); ?>" class="kandidat-photo" alt="Foto <?= kandidatIndexEscape($kandidat['nama']); ?>" loading="lazy">
                                        <?php else: ?>
                                            <div class="kandidat-photo-empty">Foto tidak tersedia</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="kandidat-photo-category">
                                        <span class="kandidat-category"><?= kandidatIndexEscape($kandidat['namakategori'] ?? 'Tidak ada kategori'); ?></span>
                                    </div>
                                </td>

                                <td>
                                    <strong class="kandidat-name"><?= kandidatIndexEscape($kandidat['nama']); ?></strong>
                                </td>

                                <td>
                                    <div class="kandidat-vm">
                                        <strong>Visi</strong>
                                        <div class="kandidat-vm-text"><?= kandidatIndexEscape($visiKandidat !== '' ? $visiKandidat : 'Visi belum tersedia.'); ?></div>

                                        <strong class="kandidat-vm-misi">Misi</strong>
                                        <?php if (is_array($misiKandidat) && !empty($misiKandidat)): ?>
                                            <ol>
                                                <?php foreach ($misiKandidat as $isiMisi): ?>
                                                    <li><?= kandidatIndexEscape($isiMisi); ?></li>
                                                <?php endforeach; ?>
                                            </ol>
                                        <?php else: ?>
                                            <div class="kandidat-vm-text">Misi belum tersedia.</div>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="kandidat-actions">
                                        <a href="index.php?halaman=showkandidat&id=<?= $id; ?>" class="kandidat-action kandidat-action-view" title="Detail Kandidat" aria-label="Detail Kandidat">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="index.php?halaman=editkandidat&id=<?= $id; ?>" class="kandidat-action kandidat-action-edit" title="Edit Kandidat">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <form action="proses/proseskandidat.php?aksi=hapus" method="POST" onsubmit="return confirm('Yakin ingin menghapus kandidat ini?');">
                                            <input type="hidden" name="idkandidat" value="<?= $id; ?>">
                                            <button type="submit" name="hapus" class="kandidat-action kandidat-action-delete" title="Hapus Kandidat" aria-label="Hapus Kandidat">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="kandidat-empty">
                                <i class="fas fa-users fa-2x mb-2"></i><br>
                                Belum ada data kandidat.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="kandidat-list-foot">
            <i class="fas fa-info-circle mr-1"></i>
            Jika layar sempit, geser tabel ke samping untuk melihat semua kolom.
        </div>
    </div>
</div>
