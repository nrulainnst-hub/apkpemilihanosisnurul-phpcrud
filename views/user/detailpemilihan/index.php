<?php
/*
|--------------------------------------------------------------------------
| E-VOTING OSIS NURUL
| HALAMAN INDEX DETAIL PEMILIHAN
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}

if (!isset($koneksi) || !$koneksi) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}

/* CEK AKSES */
$role = strtolower($_SESSION['role'] ?? '');

if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    exit('403 - Anda tidak memiliki hak akses ke halaman ini.');
}

/* AMBIL DATA DETAIL PEMILIHAN */
$sql = "
    SELECT
        dp.iddetailpemilihan,
        dp.idpemilihan,
        dp.idkandidat,
        p.tanggalpemilihan,
        k.nama AS namakandidat,
        k.nomorurut,
        CASE
            WHEN k.idkategori = 1 THEN 'Ketua'
            WHEN k.idkategori = 2 THEN 'Wakil Ketua'
            ELSE 'Tidak diketahui'
        END AS namakategori
    FROM detailpemilihan dp
    LEFT JOIN pemilihan p ON dp.idpemilihan = p.idpemilihan
    LEFT JOIN kandidat k ON dp.idkandidat = k.idkandidat
    ORDER BY dp.iddetailpemilihan DESC
";

$data = mysqli_query($koneksi, $sql);
$error = $data === false ? mysqli_error($koneksi) : '';
?>

<style>
/* DETAIL PEMILIHAN */
.detail-voting-page{width:100%;max-width:100%;min-width:0;padding:20px 24px 28px;color:#343a40;font-family:Arial,Helvetica,sans-serif;box-sizing:border-box}
.detail-voting-page *{box-sizing:border-box}
.detail-voting-heading{margin:0 0 22px}
.detail-voting-heading h4{margin:0;color:#000!important;font-size:23px;font-weight:600;line-height:1.5}
.detail-voting-heading h4 i{margin-right:8px;color:#2878f0}
.detail-voting-heading p{margin:7px 0 0;color:#718096;font-size:13px;line-height:1.7}
.detail-voting-card{width:100%;min-width:0;background:#fff;border:1px solid #e3eaf2;border-radius:10px;box-shadow:0 2px 8px #1e375a08;overflow:hidden}
.detail-voting-card-header{display:flex;align-items:center;gap:10px;padding:16px 20px;border-bottom:1px solid #e9eef5}
.detail-voting-card-header i{color:#2878f0;font-size:17px}
.detail-voting-card-header h5{margin:0;color:#343a40;font-size:15px;font-weight:600;line-height:1.5}
.detail-voting-table-wrap{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
.detail-voting-table{width:100%;min-width:700px;margin:0;border-collapse:collapse;font-size:13px}
.detail-voting-table thead th{padding:14px 18px;background:#f5f8fc;color:#53657c;border-bottom:1px solid #e4eaf2;text-align:left;font-size:12px;font-weight:700;white-space:nowrap}
.detail-voting-table tbody td{padding:15px 18px;color:#475467;border-bottom:1px solid #edf1f6;vertical-align:middle;line-height:1.7}
.detail-voting-table tbody tr:last-child td{border-bottom:0}
.detail-voting-table tbody tr:hover{background:#f8fbff}
.detail-voting-id{color:#667085!important;font-weight:600;white-space:nowrap}
.detail-voting-badge{display:inline-block;padding:5px 10px;border-radius:6px;font-size:12px;font-weight:600;line-height:1.5}
.detail-voting-badge-ketua{background:#eff8ff;color:#175cd3}
.detail-voting-badge-wakil{background:#ecfdf3;color:#027a48}
.detail-voting-candidate{min-width:170px;color:#344054!important;font-weight:600;overflow-wrap:anywhere}
.detail-voting-time{min-width:150px;color:#667085!important;white-space:nowrap}
.detail-voting-empty{padding:35px 15px!important;text-align:center;color:#667085!important}
.detail-voting-empty i{display:block;margin-bottom:10px;color:#98a8bd;font-size:30px}
.detail-voting-empty strong{display:block;margin-bottom:6px;color:#475467;font-size:14px}
.detail-voting-empty span{display:block;color:#98a2b3;font-size:12px}
.detail-voting-error{padding:15px 18px;background:#fef3f2;color:#b42318;border:1px solid #fecdca;border-radius:8px;font-size:13px;line-height:1.7;overflow-wrap:anywhere}
@media(max-width:768px){.detail-voting-page{padding:16px 12px 22px}.detail-voting-heading{margin-bottom:17px}.detail-voting-heading h4{font-size:20px}.detail-voting-card-header{padding:14px 15px}.detail-voting-table{min-width:680px}.detail-voting-table thead th,.detail-voting-table tbody td{padding:12px 14px}}
@media print{@page{margin:12mm}.detail-voting-page{padding:0}.detail-voting-card{box-shadow:none}.detail-voting-table{min-width:0;font-size:10px}.detail-voting-table th,.detail-voting-table td{padding:8px}}
</style>

<div class="detail-voting-page">

    <div class="detail-voting-heading">
        <h4><i class="fas fa-list-alt"></i>Detail Pemilihan</h4>
        <p>Rincian kandidat yang dipilih dalam setiap transaksi voting.</p>
    </div>

    <?php if ($data === false): ?>

        <div class="detail-voting-error">
            <strong>Data detail pemilihan gagal dimuat.</strong><br>
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </div>

    <?php else: ?>

        <div class="detail-voting-card">

            <div class="detail-voting-card-header">
                <i class="fas fa-table"></i>
                <h5>Daftar Detail Pemilihan</h5>
            </div>

            <div class="detail-voting-table-wrap">
                <table class="detail-voting-table">
                    <thead>
                        <tr>
                            <th>ID Detail</th>
                            <th>ID Pemilihan</th>
                            <th>Kategori</th>
                            <th>Kandidat</th>
                            <th>Waktu Voting</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($data) > 0): ?>

                            <?php while ($row = mysqli_fetch_assoc($data)): ?>
                                <?php
                                $kategori = $row['namakategori'] ?? 'Tidak diketahui';
                                $badgeClass = $kategori === 'Wakil Ketua'
                                    ? 'detail-voting-badge-wakil'
                                    : 'detail-voting-badge-ketua';

                                $namaKandidat = $row['namakandidat'] ?? 'Kandidat tidak ditemukan';
                                $waktuVoting = $row['tanggalpemilihan'] ?? '';
                                ?>

                                <tr>
                                    <td class="detail-voting-id">
                                        #<?= (int) $row['iddetailpemilihan']; ?>
                                    </td>

                                    <td class="detail-voting-id">
                                        #<?= (int) $row['idpemilihan']; ?>
                                    </td>

                                    <td>
                                        <span class="detail-voting-badge <?= $badgeClass; ?>">
                                            <?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8'); ?>
                                        </span>
                                    </td>

                                    <td class="detail-voting-candidate">
                                        <?php if ($row['nomorurut'] !== null): ?>
                                            No. <?= (int) $row['nomorurut']; ?> -
                                        <?php endif; ?>
                                        <?= htmlspecialchars($namaKandidat, ENT_QUOTES, 'UTF-8'); ?>
                                    </td>

                                    <td class="detail-voting-time">
                                        <?php
                                        echo $waktuVoting !== ''
                                            ? htmlspecialchars(date('d-m-Y H:i', strtotime($waktuVoting)), ENT_QUOTES, 'UTF-8')
                                            : '-';
                                        ?>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="detail-voting-empty">
                                    <i class="far fa-folder-open"></i>
                                    <strong>Belum Ada Detail Pemilihan</strong>
                                    <span>Data akan tampil setelah transaksi voting tersedia.</span>
                                </td>
                            </tr>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

    <?php endif; ?>

</div>
