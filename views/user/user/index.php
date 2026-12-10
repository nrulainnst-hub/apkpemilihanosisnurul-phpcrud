<?php
/* =========================================================
   E-VOTING OSIS NURUL - DATA ADMIN/PETUGAS
========================================================= */

if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}

if (!isset($koneksi) || !$koneksi) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}

if (
    !isset($_SESSION['iduser']) ||
    strtolower($_SESSION['role'] ?? '') !== 'admin'
) {
    http_response_code(403);
    echo '<div class="alert alert-danger m-3">Akses hanya untuk administrator.</div>';
    return;
}

/* AMBIL DATA */
$queryUser = mysqli_query(
    $koneksi,
    "SELECT iduser, namauser, username, role, alamat, nohp, foto
     FROM `user`
     ORDER BY iduser ASC"
);

if (!$queryUser) {
    error_log('Gagal mengambil data user: ' . mysqli_error($koneksi));
    echo '<div class="alert alert-danger m-3">Data admin/petugas gagal dimuat. Periksa struktur tabel user.</div>';
    return;
}

/* NOTIFIKASI */
$pesan = $_GET['pesan'] ?? '';

$daftarPesan = [
    'berhasil' => ['success', 'Data berhasil disimpan.'],
    'berhasilhapus' => ['success', 'Data admin/petugas berhasil dihapus.'],
    'gagal' => ['danger', 'Proses gagal. Periksa kembali data dan database.'],
    'gagalhapus' => ['danger', 'Data gagal dihapus. Data mungkin masih digunakan tabel lain.'],
    'username sudah digunakan' => ['warning', 'Username sudah digunakan akun lain.'],
    'tidak bisa menghapus akun sendiri' => ['warning', 'Kamu tidak bisa menghapus akun yang sedang digunakan.'],
    'data tidak valid' => ['warning', 'Data yang dipilih tidak valid.'],
    'aksesditolak' => ['danger', 'Akses tidak diizinkan.']
];

/* PENGAMAN OUTPUT */
if (!function_exists('userHtml')) {
    function userHtml($nilai)
    {
        return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
    }
}
?>

<style>
.user-list-page,.user-list-page *{box-sizing:border-box}
.user-list-page{width:100%;padding:24px;font:14px Arial,Helvetica,sans-serif;color:#334155}
.user-list-card{width:100%;overflow:hidden;border:1px solid #e2e8f0;border-radius:7px;background:#fff;box-shadow:0 3px 12px #0f172a08}
.user-list-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:15px;padding:20px 22px;border-bottom:1px solid #e5eaf0}
.user-list-head h4{margin:0 0 7px;color:#343a40;font-size:22px;font-weight:700}
.user-list-head h4 i{color:#2878f0}
.user-list-head p{margin:0;color:#64748b;font-size:13px;line-height:1.6}
.user-add-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 17px;border:1px solid #0284c7;border-radius:5px;background:#0284c7;color:#fff!important;font-weight:600;text-decoration:none!important;white-space:nowrap;transition:.2s}
.user-add-btn:hover{background:#0369a1;border-color:#0369a1;box-shadow:0 3px 8px #0284c72b}
.user-list-alert{margin:16px 20px;padding:12px 15px;border:1px solid transparent;border-radius:5px;font-size:13px;line-height:1.6}
.user-list-alert i{margin-right:7px}
.user-list-alert.success{background:#f0fdf4;border-color:#bbf7d0;color:#166534}
.user-list-alert.danger{background:#fef2f2;border-color:#fecaca;color:#991b1b}
.user-list-alert.warning{background:#fffbeb;border-color:#fde68a;color:#92400e}
.user-table-scroll{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
.user-list-table{width:100%;min-width:1050px;margin:0;border-collapse:collapse;background:#fff;font:14px Arial,Helvetica,sans-serif}
.user-list-table th{padding:13px 15px;border-bottom:1px solid #dee2e6;background:#f4f6f9;color:#495057;font-weight:700;text-align:left;white-space:nowrap}
.user-list-table td{padding:13px 15px;border-top:1px solid #eceff2;color:#495057;vertical-align:middle}
.user-list-table tbody tr:hover{background:#f5fbff}
.user-list-table th:first-child{width:60px}
.user-list-table th:last-child,.user-list-table td:last-child{width:260px;min-width:260px}
.user-profile{display:flex;align-items:center;gap:10px;min-width:180px}
.user-avatar{display:flex;flex-shrink:0;align-items:center;justify-content:center;width:40px;height:40px;overflow:hidden;border:1px solid #bae6fd;border-radius:50%;background:#e0f2fe;color:#0369a1;font-size:15px;font-weight:700}
.user-avatar img{display:block;width:100%;height:100%;object-fit:cover}
.user-profile-info{min-width:0}
.user-name{color:#334155;font-weight:700;overflow-wrap:anywhere}
.user-role{display:inline-flex;align-items:center;gap:6px;padding:7px 10px;border:1px solid transparent;border-radius:5px;font-size:12px;font-weight:700;white-space:nowrap}
.user-role-admin{background:#fff1f2;border-color:#fecdd3;color:#be123c}
.user-role-petugas{background:#ecfeff;border-color:#a5f3fc;color:#0e7490}
.user-address{min-width:140px;max-width:230px;line-height:1.6;overflow-wrap:anywhere}
.user-phone{white-space:nowrap}
.user-actions{display:flex;align-items:center;gap:7px;flex-wrap:nowrap;white-space:nowrap}
.user-actions form{display:flex;margin:0}
.user-action{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-width:68px;height:35px;padding:0 10px;border:1px solid transparent;border-radius:5px;font:600 12px Arial,Helvetica,sans-serif;text-decoration:none!important;white-space:nowrap;cursor:pointer;transition:background .2s,border-color .2s,color .2s,box-shadow .2s}
.user-action i{font-size:12px}
.user-action-detail{background:#e0f2fe;border-color:#bae6fd;color:#0369a1!important}
.user-action-detail:hover{background:#0284c7;border-color:#0284c7;color:#fff!important;box-shadow:0 3px 8px #0284c72b}
.user-action-edit{background:#ecfeff;border-color:#a5f3fc;color:#0e7490!important}
.user-action-edit:hover{background:#cffafe;border-color:#67e8f9;color:#155e75!important;box-shadow:0 3px 8px #06b6d41f}
.user-action-delete{width:38px;min-width:38px;padding:0;background:#fff1f2;border-color:#fecdd3;color:#be123c!important}
.user-action-delete:hover{background:#ffe4e6;border-color:#fda4af;color:#9f1239!important;box-shadow:0 3px 8px #e11d4820}
.user-action:active,.user-add-btn:active{transform:scale(.98)}
.user-action:focus-visible,.user-add-btn:focus-visible{outline:3px solid #7dd3fc;outline-offset:2px}
.user-list-empty{padding:30px!important;color:#64748b!important;text-align:center;line-height:1.8}
.user-list-empty i{color:#7dd3fc}
.user-list-foot{padding:12px 18px;border-top:1px solid #e5eaf0;color:#64748b;font-size:12px;line-height:1.6}
.user-list-foot i{color:#0284c7}
.user-active-label{color:#94a3b8;font-size:11px;white-space:nowrap}
@media(max-width:768px){.user-list-page{padding:16px}.user-list-head{padding:17px}.user-list-table th,.user-list-table td{padding:12px}}
@media(max-width:600px){.user-list-page{padding:10px}.user-list-head{align-items:stretch;flex-direction:column;padding:15px}.user-list-head h4{font-size:19px}.user-add-btn{width:100%}.user-list-alert{margin:12px}.user-actions{gap:5px}.user-action{min-width:62px;height:33px;padding:0 8px;font-size:11px}.user-action-delete{width:35px;min-width:35px}.user-list-foot{padding:12px}}
@media(prefers-reduced-motion:reduce){.user-action,.user-add-btn{transition:none}}
</style>

<div class="user-list-page">
    <div class="user-list-card">

        <!-- HEADER -->
        <div class="user-list-head">
            <div>
                <h4><i class="fas fa-users-cog mr-2"></i>Data Admin/Petugas</h4>
                <p>Kelola akun administrator dan petugas E-Voting OSIS Nurul.</p>
            </div>

            <a href="index.php?halaman=createuser" class="user-add-btn">
                <i class="fas fa-plus"></i> Tambah Admin/Petugas
            </a>
        </div>

        <!-- NOTIFIKASI -->
        <?php if (isset($daftarPesan[$pesan])): ?>
            <div class="user-list-alert <?= userHtml($daftarPesan[$pesan][0]); ?>">
                <i class="fas <?= $daftarPesan[$pesan][0] === 'success'
                    ? 'fa-check-circle'
                    : ($daftarPesan[$pesan][0] === 'warning'
                        ? 'fa-exclamation-triangle'
                        : 'fa-times-circle'); ?>"></i>
                <?= userHtml($daftarPesan[$pesan][1]); ?>
            </div>
        <?php endif; ?>

        <!-- TABEL -->
        <div class="user-table-scroll">
            <table class="user-list-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Admin/Petugas</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Alamat</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (mysqli_num_rows($queryUser) > 0): ?>
                        <?php $no = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($queryUser)): ?>
                            <?php
                            $id = (int) $row['iduser'];
                            $nama = (string) ($row['namauser'] ?? '');
                            $username = (string) ($row['username'] ?? '');
                            $roleUser = strtolower(trim((string) ($row['role'] ?? '')));
                            $foto = basename((string) ($row['foto'] ?? ''));
                            $fotoPath = __DIR__ . '/../../../assets/images/user/' . $foto;
                            $fotoAda = $foto !== ''
                                && $foto !== 'default.png'
                                && is_file($fotoPath);

                            $inisial = function_exists('mb_substr')
                                ? mb_strtoupper(mb_substr($nama, 0, 1, 'UTF-8'), 'UTF-8')
                                : strtoupper(substr($nama, 0, 1));
                            ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <div class="user-profile">
                                        <div class="user-avatar">
                                            <?php if ($fotoAda): ?>
                                                <img
                                                    src="assets/images/user/<?= rawurlencode($foto); ?>"
                                                    alt="Foto profil"
                                                    onerror="this.style.display='none'">
                                            <?php else: ?>
                                                <?= userHtml($inisial); ?>
                                            <?php endif; ?>
                                        </div>

                                        <div class="user-profile-info">
                                            <div class="user-name"><?= userHtml($nama); ?></div>
                                        </div>
                                    </div>
                                </td>

                                <td><?= userHtml($username); ?></td>

                                <td>
                                    <span class="user-role <?= $roleUser === 'admin'
                                        ? 'user-role-admin'
                                        : 'user-role-petugas'; ?>">
                                        <i class="fas <?= $roleUser === 'admin'
                                            ? 'fa-user-shield'
                                            : 'fa-user-check'; ?>"></i>
                                        <?= userHtml(ucfirst($roleUser)); ?>
                                    </span>
                                </td>

                                <td class="user-address">
                                    <?= trim((string) ($row['alamat'] ?? '')) !== ''
                                        ? userHtml($row['alamat'])
                                        : '<span style="color:#94a3b8">Belum diisi</span>'; ?>
                                </td>

                                <td class="user-phone">
                                    <?= trim((string) ($row['nohp'] ?? '')) !== ''
                                        ? userHtml($row['nohp'])
                                        : '<span style="color:#94a3b8">-</span>'; ?>
                                </td>

                                <!-- AKSI: DETAIL, EDIT, HAPUS -->
                                <td>
                                    <div class="user-actions">

                                        <a
                                            href="index.php?halaman=showuser&id=<?= $id; ?>"
                                            class="user-action user-action-detail"
                                            title="Detail Admin/Petugas">
                                            <i class="fas fa-eye"></i>
                                            <span>Detail</span>
                                        </a>

                                        <a
                                            href="index.php?halaman=edituser&id=<?= $id; ?>"
                                            class="user-action user-action-edit"
                                            title="Edit Admin/Petugas">
                                            <i class="fas fa-edit"></i>
                                            <span>Edit</span>
                                        </a>

                                        <?php if ($id !== (int) ($_SESSION['iduser'] ?? 0)): ?>
                                            <form
                                                action="proses/prosesuser.php?aksi=hapus"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus akun ini?');">

                                                <input type="hidden" name="iduser" value="<?= $id; ?>">

                                                <button
                                                    type="submit"
                                                    class="user-action user-action-delete"
                                                    title="Hapus Admin/Petugas"
                                                    aria-label="Hapus Admin/Petugas">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="user-active-label">Akun aktif</span>
                                        <?php endif; ?>

                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="user-list-empty">
                                <i class="fas fa-users fa-2x"></i><br>
                                Belum ada data admin atau petugas.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <div class="user-list-foot">
            <i class="fas fa-info-circle mr-1"></i>
            Jika layar sempit, geser tabel ke samping untuk melihat semua kolom.
        </div>

    </div>
</div>
