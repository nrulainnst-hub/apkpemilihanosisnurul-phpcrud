<?php
/* =========================================================
   E-VOTING OSIS NURUL - DATA SISWA
========================================================= */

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

if (
    !isset($_SESSION['iduser']) ||
    !in_array($role, ['admin', 'petugas'], true)
) {
    http_response_code(403);
    echo '<div class="alert alert-danger m-3">Akses ditolak.</div>';
    return;
}

/* =========================================================
   AMBIL DATA SISWA
========================================================= */

$hasil = mysqli_query(
    $koneksi,
    "SELECT idsiswa, namasiswa, nisn, kelas, statuspemilih
     FROM siswa
     ORDER BY namasiswa ASC"
);

if (!$hasil) {
    error_log('Gagal mengambil data siswa: ' . mysqli_error($koneksi));
    echo '<div class="alert alert-danger m-3">
            Data siswa gagal dimuat. Periksa struktur tabel siswa.
          </div>';
    return;
}

/* =========================================================
   NOTIFIKASI
========================================================= */

$pesan = $_GET['pesan'] ?? '';

$notifikasi = [
    'tambahberhasil' => ['success', 'Data siswa berhasil ditambahkan.'],
    'editberhasil' => ['success', 'Data siswa berhasil diperbarui.'],
    'hapusberhasil' => ['success', 'Data siswa berhasil dihapus.'],
    'nisn sudah digunakan' => ['warning', 'NISN sudah digunakan siswa lain.'],
    'memiliki riwayat pemilihan' => ['warning', 'Siswa memiliki riwayat pemilihan dan tidak dapat dihapus.'],
    'data tidak valid' => ['warning', 'Data siswa tidak valid.'],
    'data terlalu panjang' => ['warning', 'Nama, NISN, atau kelas melebihi batas karakter.'],
    'gagal' => ['danger', 'Proses gagal. Periksa kembali data dan database.'],
    'aksesditolak' => ['danger', 'Akses ditolak.'],
];

/* =========================================================
   FUNGSI PENGAMAN OUTPUT
========================================================= */

if (!function_exists('siswaHtml')) {
    function siswaHtml($nilai)
    {
        return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
    }
}
?>

<style>
.siswa-list-page,.siswa-list-page *{box-sizing:border-box}
.siswa-list-page{width:100%;padding:24px;font:14px Arial,Helvetica,sans-serif;color:#334155}
.siswa-list-card{width:100%;overflow:hidden;border:1px solid #e2e8f0;border-radius:7px;background:#fff;box-shadow:0 3px 12px #0f172a08}
.siswa-list-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:15px;padding:20px 22px;border-bottom:1px solid #e5eaf0}
.siswa-list-head h4{margin:0 0 7px;color:#343a40;font-size:22px;font-weight:700}
.siswa-list-head h4 i{color:#2878f0}
.siswa-list-head p{margin:0;color:#64748b;font-size:13px;line-height:1.6}
.siswa-add-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 17px;border:1px solid #0284c7;border-radius:5px;background:#0284c7;color:#fff!important;font-weight:600;text-decoration:none!important;white-space:nowrap;transition:.2s}
.siswa-add-btn:hover{background:#0369a1;border-color:#0369a1;box-shadow:0 3px 8px #0284c72b}
.siswa-list-alert{margin:16px 20px;padding:12px 15px;border:1px solid transparent;border-radius:5px;font-size:13px;line-height:1.6}
.siswa-list-alert i{margin-right:7px}
.siswa-list-alert.success{background:#f0fdf4;border-color:#bbf7d0;color:#166534}
.siswa-list-alert.danger{background:#fef2f2;border-color:#fecaca;color:#991b1b}
.siswa-list-alert.warning{background:#fffbeb;border-color:#fde68a;color:#92400e}
.siswa-table-scroll{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
.siswa-list-table{width:100%;min-width:900px;margin:0;border-collapse:collapse;background:#fff;font:14px Arial,Helvetica,sans-serif}
.siswa-list-table th{padding:13px 16px;border-bottom:1px solid #dee2e6;background:#f4f6f9;color:#495057;font-weight:700;text-align:left;white-space:nowrap}
.siswa-list-table td{padding:14px 16px;border-top:1px solid #eceff2;color:#495057;vertical-align:middle}
.siswa-list-table tbody tr:hover{background:#f5fbff}
.siswa-list-table th:first-child{width:65px}
.siswa-list-table th:last-child,.siswa-list-table td:last-child{width:240px;min-width:240px}
.siswa-list-table td strong{color:#334155}
.siswa-list-table .siswa-nisn,.siswa-list-table .siswa-kelas{white-space:nowrap}
.siswa-list-table .siswa-nama{min-width:150px}
.siswa-status{display:inline-flex;align-items:center;gap:6px;padding:7px 11px;border:1px solid transparent;border-radius:5px;font-size:12px;font-weight:700;white-space:nowrap}
.siswa-status-belum{background:#fef3c7;border-color:#fde68a;color:#92400e}
.siswa-status-sudah{background:#dcfce7;border-color:#bbf7d0;color:#166534}
.siswa-actions{display:flex;align-items:center;gap:7px;flex-wrap:nowrap;white-space:nowrap}
.siswa-actions form{display:flex;margin:0}
.siswa-action{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-width:68px;height:35px;padding:0 10px;border:1px solid transparent;border-radius:5px;font:600 12px Arial,Helvetica,sans-serif;text-decoration:none!important;white-space:nowrap;cursor:pointer;transition:background .2s,border-color .2s,color .2s,box-shadow .2s}
.siswa-action i{font-size:12px}
.siswa-action-detail{background:#e0f2fe;border-color:#bae6fd;color:#0369a1!important}
.siswa-action-detail:hover{background:#0284c7;border-color:#0284c7;color:#fff!important;box-shadow:0 3px 8px #0284c72b}
.siswa-action-edit{background:#ecfeff;border-color:#a5f3fc;color:#0e7490!important}
.siswa-action-edit:hover{background:#cffafe;border-color:#67e8f9;color:#155e75!important;box-shadow:0 3px 8px #06b6d41f}
.siswa-action-delete{width:38px;min-width:38px;padding:0;background:#fff1f2;border-color:#fecdd3;color:#be123c!important}
.siswa-action-delete:hover{background:#ffe4e6;border-color:#fda4af;color:#9f1239!important;box-shadow:0 3px 8px #e11d4820}
.siswa-action:active,.siswa-add-btn:active{transform:scale(.98)}
.siswa-action:focus-visible,.siswa-add-btn:focus-visible{outline:3px solid #7dd3fc;outline-offset:2px}
.siswa-list-empty{padding:30px!important;color:#64748b!important;text-align:center;line-height:1.8}
.siswa-list-empty i{color:#7dd3fc}
.siswa-list-foot{padding:12px 18px;border-top:1px solid #e5eaf0;color:#64748b;font-size:12px;line-height:1.6}
.siswa-list-foot i{color:#0284c7}
@media(max-width:768px){.siswa-list-page{padding:16px}.siswa-list-head{padding:17px}.siswa-list-table th,.siswa-list-table td{padding:12px}}
@media(max-width:600px){.siswa-list-page{padding:10px}.siswa-list-head{align-items:stretch;flex-direction:column;padding:15px}.siswa-list-head h4{font-size:19px}.siswa-add-btn{width:100%}.siswa-list-alert{margin:12px}.siswa-actions{gap:5px}.siswa-action{min-width:62px;height:33px;padding:0 8px;font-size:11px}.siswa-action-delete{width:35px;min-width:35px}.siswa-list-foot{padding:12px}}
@media(prefers-reduced-motion:reduce){.siswa-action,.siswa-add-btn{transition:none}}
</style>

<div class="siswa-list-page">
    <div class="siswa-list-card">

        <!-- HEADER -->
        <div class="siswa-list-head">
            <div>
                <h4>
                    <i class="fas fa-user-graduate mr-2"></i>
                    Data Siswa
                </h4>
                <p>Kelola data siswa pemilih E-Voting OSIS Nurul.</p>
            </div>

            <a href="index.php?halaman=createsiswa" class="siswa-add-btn">
                <i class="fas fa-plus"></i>
                Tambah Siswa
            </a>
        </div>

        <!-- NOTIFIKASI -->
        <?php if (isset($notifikasi[$pesan])): ?>
            <div class="siswa-list-alert <?= siswaHtml($notifikasi[$pesan][0]); ?>">
                <i class="fas <?= $notifikasi[$pesan][0] === 'success'
                    ? 'fa-check-circle'
                    : ($notifikasi[$pesan][0] === 'warning'
                        ? 'fa-exclamation-triangle'
                        : 'fa-times-circle'); ?>"></i>

                <?= siswaHtml($notifikasi[$pesan][1]); ?>
            </div>
        <?php endif; ?>

        <!-- TABEL -->
        <div class="siswa-table-scroll">
            <table class="siswa-list-table">
                <thead>
                    <tr>
                        <th style="width:65px">No.</th>
                        <th>Nama Siswa</th>
                        <th>NISN</th>
                        <th>Kelas</th>
                        <th>Status Memilih</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (mysqli_num_rows($hasil) > 0): ?>
                        <?php $no = 1; ?>

                        <?php while ($siswa = mysqli_fetch_assoc($hasil)): ?>
                            <?php
                            $id = (int) $siswa['idsiswa'];
                            $sudahMemilih = strtolower(
                                trim((string) ($siswa['statuspemilih'] ?? ''))
                            ) === 'sudah';
                            ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td class="siswa-nama">
                                    <strong><?= siswaHtml($siswa['namasiswa']); ?></strong>
                                </td>

                                <td class="siswa-nisn">
                                    <?= siswaHtml($siswa['nisn']); ?>
                                </td>

                                <td class="siswa-kelas">
                                    <?= siswaHtml($siswa['kelas']); ?>
                                </td>

                                <td>
                                    <span class="siswa-status <?= $sudahMemilih
                                        ? 'siswa-status-sudah'
                                        : 'siswa-status-belum'; ?>">
                                        <i class="fas <?= $sudahMemilih
                                            ? 'fa-check-circle'
                                            : 'fa-clock'; ?>"></i>
                                        <?= $sudahMemilih
                                            ? 'Sudah Memilih'
                                            : 'Belum Memilih'; ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="siswa-actions">

                                        <!-- DETAIL -->
                                        <a
                                            href="index.php?halaman=showsiswa&id=<?= $id; ?>"
                                            class="siswa-action siswa-action-detail"
                                            title="Detail Siswa">
                                            <i class="fas fa-eye"></i>
                                            <span>Detail</span>
                                        </a>

                                        <!-- EDIT -->
                                        <a
                                            href="index.php?halaman=editsiswa&id=<?= $id; ?>"
                                            class="siswa-action siswa-action-edit"
                                            title="Edit Siswa">
                                            <i class="fas fa-edit"></i>
                                            <span>Edit</span>
                                        </a>

                                        <!-- HAPUS -->
                                        <form
                                            action="proses/prosessiswa.php?aksi=hapus"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data siswa ini?');">

                                            <input
                                                type="hidden"
                                                name="idsiswa"
                                                value="<?= $id; ?>">

                                            <button
                                                type="submit"
                                                class="siswa-action siswa-action-delete"
                                                title="Hapus Siswa"
                                                aria-label="Hapus Siswa">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="siswa-list-empty">
                                <i class="fas fa-users fa-2x"></i>
                                <br>
                                Belum ada data siswa.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER TABEL -->
        <div class="siswa-list-foot">
            <i class="fas fa-info-circle mr-1"></i>
            Jika layar sempit, geser tabel ke samping untuk melihat semua kolom.
        </div>

    </div>
</div>
