<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($koneksi)) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}

if (!function_exists('cekAdminAtauPetugas')) {
    require_once __DIR__ . '/../../../proses/session.php';
}

$role = strtolower($_SESSION['role'] ?? '');

if (
    !isset($_SESSION['iduser']) ||
    !in_array($role, ['admin', 'petugas'], true)
) {
    http_response_code(403);
    exit('403 - Anda tidak memiliki hak akses ke halaman ini.');
}

/*
|--------------------------------------------------------------------------
| FUNGSI FORMAT WAKTU PEMILIHAN
|--------------------------------------------------------------------------
| DATETIME dari database dianggap sudah menggunakan waktu WIB.
| Tidak ada penambahan atau pengurangan jam.
*/

if (!function_exists('formatWaktuPemilihan')) {
    function formatWaktuPemilihan($waktu)
    {
        $waktu = trim((string) $waktu);

        if ($waktu === '' || $waktu === '0000-00-00 00:00:00') {
            return '-';
        }

        $tanggal = DateTimeImmutable::createFromFormat(
            '!Y-m-d H:i:s',
            $waktu,
            new DateTimeZone('Asia/Jakarta')
        );

        if ($tanggal === false) {
            return $waktu;
        }

        return $tanggal->format('d-m-Y H:i:s');
    }
}

if (!function_exists('escapePemilihan')) {
    function escapePemilihan($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

/*
|--------------------------------------------------------------------------
| QUERY LAPORAN PEMILIHAN
|--------------------------------------------------------------------------
*/

$query = "
    SELECT
        p.idpemilihan,
        p.iduser,
        p.idsiswa,
        p.idguru,
        p.tanggalpemilihan,
        u.namauser,
        s.namasiswa,
        g.namaguru,
        GROUP_CONCAT(
            DISTINCT CONCAT(
                CASE
                    WHEN k.idkategori = 1 THEN 'Ketua'
                    WHEN k.idkategori = 2 THEN 'Wakil Ketua'
                    ELSE 'Kategori'
                END,
                ': ',
                COALESCE(k.nama, 'Kandidat tidak ditemukan')
            )
            ORDER BY k.idkategori
            SEPARATOR '|||'
        ) AS daftar_kandidat
    FROM pemilihan p
    LEFT JOIN user u ON p.iduser = u.iduser
    LEFT JOIN siswa s ON p.idsiswa = s.idsiswa
    LEFT JOIN guru g ON p.idguru = g.idguru
    LEFT JOIN detailpemilihan dp ON p.idpemilihan = dp.idpemilihan
    LEFT JOIN kandidat k ON dp.idkandidat = k.idkandidat
    GROUP BY
        p.idpemilihan,
        p.iduser,
        p.idsiswa,
        p.idguru,
        p.tanggalpemilihan,
        u.namauser,
        s.namasiswa,
        g.namaguru
    ORDER BY p.tanggalpemilihan DESC
";

$data = mysqli_query($koneksi, $query);
$error = $data === false ? mysqli_error($koneksi) : '';
?>

<style>
.pemilihan-page{width:100%;padding:22px 20px;font-family:Arial,Helvetica,sans-serif;color:#263238;box-sizing:border-box}
.pemilihan-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin:0 0 20px}
.pemilihan-head h4{margin:0;font-size:22px;font-weight:700;color:#263238}
.pemilihan-head p{margin:6px 0 0;font-size:13px;color:#718096;line-height:1.6}
.pemilihan-card{width:100%;background:#fff;border:1px solid #e2e8f0;border-radius:10px;box-shadow:0 3px 12px #0f172a0a;overflow:hidden}
.pemilihan-card-head{padding:16px 20px;background:#f8fafc;border-bottom:1px solid #e2e8f0}
.pemilihan-card-head strong{display:block;font-size:15px;color:#334155}
.pemilihan-card-head span{display:block;margin-top:5px;font-size:12px;color:#64748b}
.pemilihan-scroll{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
.pemilihan-table{width:100%;min-width:900px;border-collapse:separate;border-spacing:0;margin:0;font-size:13px}
.pemilihan-table th{padding:15px 16px;background:#f1f7fc;color:#334155;font-size:12px;font-weight:700;white-space:nowrap;text-align:left;border-bottom:1px solid #e2e8f0}
.pemilihan-table td{padding:15px 16px;border-bottom:1px solid #edf2f7;text-align:left;vertical-align:middle;line-height:1.6}
.pemilihan-table tbody tr{transition:background .15s}
.pemilihan-table tbody tr:hover{background:#f8fbff}
.pemilihan-table tbody tr:last-child td{border-bottom:0}
.pemilihan-id{color:#64748b;font-weight:700;white-space:nowrap}
.pemilihan-name{min-width:150px;font-weight:600;color:#334155;overflow-wrap:anywhere}
.pemilihan-date{min-width:170px;white-space:nowrap;color:#64748b}
.pemilihan-candidates{min-width:180px}
.pemilihan-candidate-item{display:flex;flex-direction:column;align-items:flex-start;gap:5px;margin:0 0 10px}
.pemilihan-candidate-item:last-child{margin-bottom:0}
.pemilihan-candidate-label{display:inline-block;padding:4px 9px;border-radius:5px;font-size:10px;font-weight:700}
.pemilihan-label-ketua{background:#dbeafe;color:#1d4ed8}
.pemilihan-label-wakil{background:#d1fae5;color:#047857}
.pemilihan-label-lain{background:#f1f5f9;color:#475569}
.pemilihan-candidate-name{font-size:13px;font-weight:700;color:#334155}
.pemilihan-badge{display:inline-flex;align-items:center;justify-content:center;padding:5px 10px;border-radius:20px;font-size:11px;font-weight:700;white-space:nowrap}
.pemilihan-siswa{background:#e0f2fe;color:#0369a1}
.pemilihan-guru{background:#fef3c7;color:#92400e}
.pemilihan-user{background:#ede9fe;color:#6d28d9}
.pemilihan-btn{display:inline-flex;align-items:center;justify-content:center;min-height:32px;padding:7px 12px;border:0;border-radius:6px;text-decoration:none!important;font:600 12px Arial,sans-serif;cursor:pointer;white-space:nowrap;box-sizing:border-box}
.pemilihan-detail{background:#0891b2;color:#fff!important}
.pemilihan-detail:hover{background:#0e7490}
.pemilihan-delete{background:#fee2e2;color:#b91c1c}
.pemilihan-delete:hover{background:#fecaca}
.pemilihan-actions{display:flex;align-items:center;gap:8px;flex-wrap:nowrap}
.pemilihan-actions form{display:inline-flex;margin:0}
.pemilihan-empty{text-align:center!important;padding:35px 20px!important;color:#64748b;line-height:1.7}
.pemilihan-error{padding:16px 18px;background:#fff1f2;color:#b42318;border:1px solid #fecdd3;border-radius:8px;font-size:13px;line-height:1.7;overflow-wrap:anywhere}
.pemilihan-error strong{display:block;margin-bottom:4px}
.pemilihan-foot{padding:13px 20px;background:#fff;border-top:1px solid #edf2f7;color:#64748b;font-size:12px}
@media(max-width:768px){.pemilihan-page{padding:16px 12px}.pemilihan-head{margin-bottom:15px}.pemilihan-head h4{font-size:19px}.pemilihan-card-head{padding:14px 16px}.pemilihan-table th,.pemilihan-table td{padding:12px}}
@media(max-width:480px){.pemilihan-page{padding:12px 8px}.pemilihan-head h4{font-size:18px}.pemilihan-head p{font-size:12px}}
</style>

<div class="pemilihan-page">
    <div class="pemilihan-head">
        <div>
            <h4>Laporan Pemilihan</h4>
            <p>Kelola dan lihat data suara yang masuk dalam pemilihan OSIS.</p>
        </div>
    </div>

    <?php if ($data === false): ?>
        <div class="pemilihan-error">
            <strong>Data pemilihan gagal dimuat.</strong>
            <?= escapePemilihan($error); ?>
        </div>
    <?php else: ?>
        <section class="pemilihan-card">
            <div class="pemilihan-card-head">
                <strong>Data Suara Masuk</strong>
                <span>Daftar riwayat pemilihan berdasarkan waktu terbaru.</span>
            </div>

            <div class="pemilihan-scroll">
                <table class="pemilihan-table">
                    <thead>
                        <tr>
                            <th style="width:75px">ID</th>
                            <th>Pemilih</th>
                            <th style="width:115px">Role</th>
                            <th>Kandidat Dipilih</th>
                            <th>Waktu Vote (WIB)</th>
                            <th style="width:150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($data) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($data)): ?>
                                <?php
                                if (!empty($row['idsiswa'])) {
                                    $namaPemilih = $row['namasiswa'] ?: 'Nama siswa tidak ditemukan';
                                    $jenisPemilih = 'Siswa';
                                    $kelasBadge = 'pemilihan-siswa';
                                } elseif (!empty($row['idguru'])) {
                                    $namaPemilih = $row['namaguru'] ?: 'Nama guru tidak ditemukan';
                                    $jenisPemilih = 'Guru';
                                    $kelasBadge = 'pemilihan-guru';
                                } elseif (!empty($row['iduser'])) {
                                    $namaPemilih = $row['namauser'] ?: 'Nama user tidak ditemukan';
                                    $jenisPemilih = 'User';
                                    $kelasBadge = 'pemilihan-user';
                                } else {
                                    $namaPemilih = 'Pemilih tidak ditemukan';
                                    $jenisPemilih = 'Tidak diketahui';
                                    $kelasBadge = 'pemilihan-guru';
                                }

                                $daftarKandidat = trim((string) ($row['daftar_kandidat'] ?? ''));
                                $waktuVote = formatWaktuPemilihan(
                                    $row['tanggalpemilihan'] ?? ''
                                );
                                ?>

                                <tr>
                                    <td class="pemilihan-id">
                                        #<?= (int) $row['idpemilihan']; ?>
                                    </td>
                                    <td class="pemilihan-name">
                                        <?= escapePemilihan($namaPemilih); ?>
                                    </td>
                                    <td>
                                        <span class="pemilihan-badge <?= $kelasBadge; ?>">
                                            <?= escapePemilihan($jenisPemilih); ?>
                                        </span>
                                    </td>
                                    <td class="pemilihan-candidates">
                                        <?php if ($daftarKandidat !== ''): ?>
                                            <?php
                                            $barisKandidat = explode('|||', $daftarKandidat);

                                            foreach ($barisKandidat as $kandidat):
                                                $bagian = explode(': ', $kandidat, 2);
                                                $kategoriKandidat = trim($bagian[0] ?? 'Kandidat');
                                                $namaKandidat = trim($bagian[1] ?? 'Kandidat tidak ditemukan');

                                                if ($kategoriKandidat === 'Ketua') {
                                                    $kelasLabel = 'pemilihan-label-ketua';
                                                } elseif ($kategoriKandidat === 'Wakil Ketua') {
                                                    $kelasLabel = 'pemilihan-label-wakil';
                                                } else {
                                                    $kelasLabel = 'pemilihan-label-lain';
                                                }
                                            ?>
                                                <div class="pemilihan-candidate-item">
                                                    <span class="pemilihan-candidate-label <?= $kelasLabel; ?>">
                                                        <?= escapePemilihan($kategoriKandidat); ?>
                                                    </span>
                                                    <span class="pemilihan-candidate-name">
                                                        <?= escapePemilihan($namaKandidat); ?>
                                                    </span>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span style="color:#94a3b8">Data kandidat tidak tersedia</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="pemilihan-date">
                                        <?= escapePemilihan($waktuVote); ?>
                                    </td>
                                    <td>
                                        <div class="pemilihan-actions">
                                            <a
                                                href="index.php?halaman=showpemilihan&id=<?= (int) $row['idpemilihan']; ?>"
                                                class="pemilihan-btn pemilihan-detail"
                                            >Detail</a>

                                            <?php if ($role === 'admin'): ?>
                                                <form
                                                    action="proses/prosespemilihan.php?aksi=hapus"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data pemilihan ini?')"
                                                >
                                                    <input
                                                        type="hidden"
                                                        name="idpemilihan"
                                                        value="<?= (int) $row['idpemilihan']; ?>"
                                                    >
                                                    <button
                                                        type="submit"
                                                        class="pemilihan-btn pemilihan-delete"
                                                    >Hapus</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="pemilihan-empty">
                                    Belum ada data pemilihan atau suara masuk.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="pemilihan-foot">
                Waktu vote ditampilkan sesuai nilai DATETIME yang tersimpan di database (WIB).
                Geser tabel ke samping jika seluruh kolom belum terlihat.
            </div>
        </section>
    <?php endif; ?>
</div>
`