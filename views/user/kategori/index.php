<?php
if (!isset($koneksi) || !$koneksi) require_once __DIR__ . '/../../../proses/koneksi.php';
if (session_status() === PHP_SESSION_NONE) require_once __DIR__ . '/../../../proses/session.php';

$role = strtolower($_SESSION['role'] ?? '');
if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    echo '<div class="alert alert-danger m-3">Akses ditolak.</div>';
    return;
}

if (!function_exists('indexKategoriEscape')) {
    function indexKategoriEscape($nilai) {
        return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$hasil = mysqli_query($koneksi, "SELECT idkategori, namakategori FROM kategori ORDER BY idkategori ASC");
if (!$hasil) {
    echo '<div class="alert alert-danger m-3">Data kategori gagal dimuat.</div>';
    return;
}

$jumlahKategori = mysqli_num_rows($hasil);
$pesan = $_GET['pesan'] ?? '';
$notifikasi = [
    'tambahberhasil' => ['success', 'Kategori berhasil ditambahkan.'],
    'editberhasil' => ['success', 'Kategori berhasil diperbarui.'],
    'hapusberhasil' => ['success', 'Kategori berhasil dihapus.'],
    'gagal' => ['danger', 'Proses gagal. Periksa kembali data kategori.'],
    'aksesditolak' => ['danger', 'Akses ditolak.']
];
?>

<style>
.kategori-page,.kategori-page *{box-sizing:border-box}
.kategori-page{width:100%;min-width:0;padding:22px 24px;color:#334155;font:14px Arial,Helvetica,sans-serif}
.kategori-card{width:100%;min-width:0;border:1px solid #e2e8f0;border-radius:8px;background:#fff;box-shadow:0 3px 12px #0f172a08;overflow:hidden}
.kategori-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;padding:20px 22px;border-bottom:1px solid #e5eaf0}
.kategori-heading{min-width:0}
.kategori-heading h4{margin:0 0 6px;color:#334155;font-size:22px;font-weight:700;line-height:1.4}
.kategori-heading h4 i{margin-right:8px;color:#0789c9}
.kategori-heading p{margin:0;color:#64748b;font-size:13px;line-height:1.6}
.kategori-add,.kategori-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;border:1px solid transparent;border-radius:5px;font:600 12px Arial,Helvetica,sans-serif;text-decoration:none!important;white-space:nowrap;cursor:pointer;transition:background .2s,border-color .2s}
.kategori-add{min-height:36px;padding:8px 13px;background:#0789c9;border-color:#0789c9;color:#fff!important;font-size:13px}
.kategori-add:hover{background:#0675ad;border-color:#0675ad}
.kategori-notice{margin:14px 18px;padding:10px 13px;border:1px solid transparent;border-radius:5px;font-size:13px;line-height:1.5}
.kategori-notice.success{background:#f0fdf4;border-color:#bbf7d0;color:#166534}
.kategori-notice.danger{background:#fef2f2;border-color:#fecaca;color:#991b1b}
.kategori-table-wrap{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
.kategori-table{width:100%;min-width:600px;margin:0;border-collapse:collapse;background:#fff;font-size:14px}
.kategori-table thead th{padding:13px 17px;border-bottom:1px solid #e2e8f0;background:#f3f6fa;color:#334155;font-weight:700;text-align:left;white-space:nowrap}
.kategori-table tbody td{padding:14px 17px;border-top:1px solid #edf2f7;color:#475569;vertical-align:middle}
.kategori-table tbody tr:hover{background:#f8fcff}
.kategori-table th:first-child,.kategori-table td:first-child{width:75px;text-align:center}
.kategori-table th:last-child,.kategori-table td:last-child{width:255px;text-align:center}
.kategori-id{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:28px;padding:0 7px;border:1px solid #bae6fd;border-radius:5px;background:#e0f2fe;color:#0369a1;font-weight:700}
.kategori-name{color:#334155;font-size:14px;font-weight:600;overflow-wrap:anywhere}
.kategori-actions{display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:6px}
.kategori-actions form{display:inline-flex;margin:0}
.kategori-btn{min-height:32px;padding:6px 9px}
.kategori-detail{background:#e0f2fe;border-color:#bae6fd;color:#0369a1!important}
.kategori-edit{background:#ecfeff;border-color:#a5f3fc;color:#0e7490!important}
.kategori-delete{width:32px;padding:0;background:#fff1f2;border-color:#fecdd3;color:#be123c!important}
.kategori-detail:hover{background:#0284c7;border-color:#0284c7;color:#fff!important}
.kategori-edit:hover{background:#cffafe;border-color:#67e8f9;color:#155e75!important}
.kategori-delete:hover{background:#ffe4e6;border-color:#fda4af;color:#9f1239!important}
.kategori-empty{padding:28px!important;color:#64748b!important;text-align:center;line-height:1.8}
.kategori-foot{padding:11px 17px;border-top:1px solid #e5eaf0;color:#64748b;font-size:12px;line-height:1.6}
.kategori-foot i{margin-right:6px;color:#0789c9}
.kategori-add:focus-visible,.kategori-btn:focus-visible{outline:3px solid #7dd3fc;outline-offset:2px}
@media(max-width:768px){.kategori-page{padding:14px}.kategori-head{padding:16px}.kategori-heading h4{font-size:20px}.kategori-table th,.kategori-table td{padding:12px}}
@media(max-width:480px){.kategori-page{padding:10px}.kategori-head{align-items:flex-start}.kategori-add{width:100%}.kategori-notice{margin:12px}.kategori-foot{padding:10px 12px}}
</style>

<div class="kategori-page">
    <div class="kategori-card">
        <div class="kategori-head">
            <div class="kategori-heading">
                <h4><i class="fas fa-layer-group"></i>Kelola Kategori</h4>
                <p>Kelola kategori Ketua dan Wakil Ketua OSIS.</p>
            </div>
            <a href="index.php?halaman=createkategori" class="kategori-add">
                <i class="fas fa-plus"></i><span>Tambah Kategori</span>
            </a>
        </div>

        <?php if (isset($notifikasi[$pesan])): ?>
            <div class="kategori-notice <?= indexKategoriEscape($notifikasi[$pesan][0]); ?>">
                <i class="fas <?= $notifikasi[$pesan][0] === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                <?= indexKategoriEscape($notifikasi[$pesan][1]); ?>
            </div>
        <?php endif; ?>

        <div class="kategori-table-wrap">
            <table class="kategori-table">
                <thead><tr><th>ID</th><th>Nama Kategori</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if ($jumlahKategori > 0): ?>
                    <?php while ($kategori = mysqli_fetch_assoc($hasil)): ?>
                        <?php $id = (int)$kategori['idkategori']; ?>
                        <tr>
                            <td><span class="kategori-id"><?= $id; ?></span></td>
                            <td><span class="kategori-name"><?= indexKategoriEscape($kategori['namakategori']); ?></span></td>
                            <td>
                                <div class="kategori-actions">
                                    <a href="index.php?halaman=showkategori&id=<?= $id; ?>" class="kategori-btn kategori-detail" title="Detail Kategori">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    <a href="index.php?halaman=editkategori&id=<?= $id; ?>" class="kategori-btn kategori-edit" title="Edit Kategori">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="proses/proseskategori.php?aksi=hapus" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                        <input type="hidden" name="idkategori" value="<?= $id; ?>">
                                        <button type="submit" name="hapus" class="kategori-btn kategori-delete" title="Hapus Kategori" aria-label="Hapus Kategori">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="kategori-empty"><i class="fas fa-folder-open fa-2x"></i><br>Belum ada data kategori.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="kategori-foot"><i class="fas fa-info-circle"></i>Jika layar sempit, geser tabel ke samping untuk melihat semua kolom.</div>
    </div>
</div>
