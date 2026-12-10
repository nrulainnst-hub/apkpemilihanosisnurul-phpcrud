<?php
/* =========================================================
   E-VOTING OSIS NURUL - DATA GURU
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
   AMBIL DATA GURU
========================================================= */

$hasil = mysqli_query(
    $koneksi,
    "SELECT idguru, namaguru, nip, statuspemilih
     FROM guru
     ORDER BY namaguru ASC"
);

if (!$hasil) {
    error_log('Gagal mengambil data guru: ' . mysqli_error($koneksi));
    echo '<div class="alert alert-danger m-3">
            Data guru gagal dimuat. Periksa struktur tabel guru.
          </div>';
    return;
}

/* =========================================================
   NOTIFIKASI
========================================================= */

$pesan = $_GET['pesan'] ?? '';

$notifikasi = [
    'tambahberhasil' => ['success', 'Data guru berhasil ditambahkan.'],
    'editberhasil' => ['success', 'Data guru berhasil diperbarui.'],
    'hapusberhasil' => ['success', 'Data guru berhasil dihapus.'],
    'nip sudah digunakan' => ['warning', 'NIP sudah digunakan guru lain.'],
    'memiliki riwayat pemilihan' => ['warning', 'Guru memiliki riwayat pemilihan dan tidak dapat dihapus.'],
    'data tidak valid' => ['warning', 'Data guru tidak valid.'],
    'data terlalu panjang' => ['warning', 'Nama atau NIP melebihi batas karakter.'],
    'gagal' => ['danger', 'Proses gagal. Periksa kembali data dan database.'],
    'aksesditolak' => ['danger', 'Akses ditolak.'],
];

/* =========================================================
   FUNGSI PENGAMAN OUTPUT
========================================================= */

if (!function_exists('guruHtml')) {
    function guruHtml($nilai)
    {
        return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
    }
}
?>

<style>
.guru-list-page,.guru-list-page *{box-sizing:border-box}
.guru-list-page{width:100%;padding:24px;font:14px Arial,Helvetica,sans-serif;color:#334155}
.guru-list-card{width:100%;overflow:hidden;border:1px solid #e2e8f0;border-radius:7px;background:#fff;box-shadow:0 3px 12px #0f172a08}
.guru-list-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:15px;padding:20px 22px;border-bottom:1px solid #e5eaf0}
.guru-list-head h4{margin:0 0 7px;color:#343a40;font-size:22px;font-weight:700}
.guru-list-head h4 i{color:#2878f0}
.guru-list-head p{margin:0;color:#64748b;font-size:13px;line-height:1.6}
.guru-add-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 17px;border:1px solid #0284c7;border-radius:5px;background:#0284c7;color:#fff!important;font-weight:600;text-decoration:none!important;white-space:nowrap;transition:.2s}
.guru-add-btn:hover{background:#0369a1;border-color:#0369a1;box-shadow:0 3px 8px #0284c72b}
.guru-alert{margin:16px 20px;padding:12px 15px;border:1px solid transparent;border-radius:5px;font-size:13px;line-height:1.6}
.guru-alert i{margin-right:7px}
.guru-alert.success{background:#f0fdf4;border-color:#bbf7d0;color:#166534}
.guru-alert.danger{background:#fef2f2;border-color:#fecaca;color:#991b1b}
.guru-alert.warning{background:#fffbeb;border-color:#fde68a;color:#92400e}
.guru-table-scroll{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
.guru-table{width:100%;min-width:760px;margin:0;border-collapse:collapse;background:#fff;font:14px Arial,Helvetica,sans-serif}
.guru-table th{padding:13px 16px;border-bottom:1px solid #dee2e6;background:#f4f6f9;color:#495057;font-weight:700;text-align:left;white-space:nowrap}
.guru-table td{padding:14px 16px;border-top:1px solid #eceff2;color:#495057;vertical-align:middle}
.guru-table tbody tr:hover{background:#f5fbff}
.guru-table th:first-child{width:65px}
.guru-table th:last-child,.guru-table td:last-child{width:220px;min-width:220px}
.guru-table td strong{color:#334155}
.guru-status{display:inline-flex;align-items:center;gap:6px;padding:7px 11px;border:1px solid transparent;border-radius:5px;font-size:12px;font-weight:700;white-space:nowrap}
.guru-status-belum{background:#fef3c7;border-color:#fde68a;color:#92400e}
.guru-status-sudah{background:#dcfce7;border-color:#bbf7d0;color:#166534}
.guru-actions{display:flex;align-items:center;gap:7px;flex-wrap:nowrap;white-space:nowrap}
.guru-actions form{display:flex;margin:0}
.guru-action{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-width:68px;height:35px;padding:0 10px;border:1px solid transparent;border-radius:5px;font:600 12px Arial,Helvetica,sans-serif;text-decoration:none!important;white-space:nowrap;cursor:pointer;transition:background .2s,border-color .2s,color .2s,box-shadow .2s}
.guru-action i{font-size:12px}
.guru-action-view{background:#e0f2fe;border-color:#bae6fd;color:#0369a1!important}
.guru-action-view:hover{background:#0284c7;border-color:#0284c7;color:#fff!important;box-shadow:0 3px 8px #0284c72b}
.guru-action-edit{background:#ecfeff;border-color:#a5f3fc;color:#0e7490!important}
.guru-action-edit:hover{background:#cffafe;border-color:#67e8f9;color:#155e75!important;box-shadow:0 3px 8px #06b6d41f}
.guru-action-delete{width:38px;min-width:38px;padding:0;background:#fff1f2;border-color:#fecdd3;color:#be123c!important}
.guru-action-delete:hover{background:#ffe4e6;border-color:#fda4af;color:#9f1239!important;box-shadow:0 3px 8px #e11d4820}
.guru-action:active,.guru-add-btn:active{transform:scale(.98)}
.guru-action:focus-visible,.guru-add-btn:focus-visible{outline:3px solid #7dd3fc;outline-offset:2px}
.guru-empty{padding:30px!important;color:#64748b!important;text-align:center;line-height:1.8}
.guru-empty i{color:#7dd3fc}
.guru-list-foot{padding:12px 18px;border-top:1px solid #e5eaf0;color:#64748b;font-size:12px;line-height:1.6}
.guru-list-foot i{color:#0284c7}
@media(max-width:768px){.guru-list-page{padding:16px}.guru-list-head{padding:17px}.guru-table th,.guru-table td{padding:12px}}
@media(max-width:600px){.guru-list-page{padding:10px}.guru-list-head{align-items:stretch;flex-direction:column;padding:15px}.guru-list-head h4{font-size:19px}.guru-add-btn{width:100%}.guru-alert{margin:12px}.guru-actions{gap:5px}.guru-action{min-width:62px;height:33px;padding:0 8px;font-size:11px}.guru-action-delete{width:35px;min-width:35px}.guru-list-foot{padding:12px}}
@media(prefers-reduced-motion:reduce){.guru-action,.guru-add-btn{transition:none}}
</style>
<div class="guru-list-page">
    <div class="guru-list-card">

        <!-- HEADER -->
        <div class="guru-list-head">
            <div>
                <h4>
                    <i class="fas fa-chalkboard-teacher mr-2"></i>
                    Data Guru
                </h4>
                <p>Kelola data guru pemilih E-Voting OSIS Nurul.</p>
            </div>

            <a href="index.php?halaman=createguru" class="guru-add-btn">
                <i class="fas fa-plus"></i>
                Tambah Guru
            </a>
        </div>

        <!-- NOTIFIKASI -->
        <?php if (isset($notifikasi[$pesan])): ?>
            <div class="guru-alert <?= guruHtml($notifikasi[$pesan][0]); ?>">
                <i class="fas <?= $notifikasi[$pesan][0] === 'success'
                    ? 'fa-check-circle'
                    : ($notifikasi[$pesan][0] === 'warning'
                        ? 'fa-exclamation-triangle'
                        : 'fa-times-circle'); ?>"></i>

                <?= guruHtml($notifikasi[$pesan][1]); ?>
            </div>
        <?php endif; ?>

        <!-- TABEL -->
        <div class="guru-table-scroll">
            <table class="guru-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Guru</th>
                        <th>NIP</th>
                        <th>Status Memilih</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (mysqli_num_rows($hasil) > 0): ?>
                        <?php $no = 1; ?>

                        <?php while ($guru = mysqli_fetch_assoc($hasil)): ?>
                            <?php
                            $id = (int) $guru['idguru'];
                            $sudahMemilih = strtolower(
                                trim((string) ($guru['statuspemilih'] ?? ''))
                            ) === 'sudah';
                            ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <strong><?= guruHtml($guru['namaguru']); ?></strong>
                                </td>

                                <td><?= guruHtml($guru['nip']); ?></td>

                                <td>
                                    <span class="guru-status <?= $sudahMemilih
                                        ? 'guru-status-sudah'
                                        : 'guru-status-belum'; ?>">
                                        <i class="fas <?= $sudahMemilih
                                            ? 'fa-check-circle'
                                            : 'fa-clock'; ?>"></i>
                                        <?= $sudahMemilih
                                            ? 'Sudah Memilih'
                                            : 'Belum Memilih'; ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="guru-actions">

                                        <!-- DETAIL -->
                                        <a
                                            href="index.php?halaman=showguru&id=<?= $id; ?>"
                                            class="guru-action guru-action-view"
                                            title="Detail Guru">
                                            <i class="fas fa-eye"></i>
                                            <span>Detail</span>
                                        </a>

                                        <!-- EDIT -->
                                        <a
                                            href="index.php?halaman=editguru&id=<?= $id; ?>"
                                            class="guru-action guru-action-edit"
                                            title="Edit Guru">
                                            <i class="fas fa-edit"></i>
                                            <span>Edit</span>
                                        </a>

                                        <!-- HAPUS -->
                                        <form
                                            action="proses/prosesguru.php?aksi=hapus"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data guru ini?');">

                                            <input
                                                type="hidden"
                                                name="idguru"
                                                value="<?= $id; ?>">

                                            <button
                                                type="submit"
                                                class="guru-action guru-action-delete"
                                                title="Hapus Guru"
                                                aria-label="Hapus Guru">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="guru-empty">
                                <i class="fas fa-users fa-2x"></i>
                                <br>
                                Belum ada data guru.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER TABEL -->
        <div class="guru-list-foot">
            <i class="fas fa-info-circle mr-1"></i>
            Jika layar sempit, geser tabel ke samping untuk melihat semua kolom.
        </div>

    </div>
</div>
