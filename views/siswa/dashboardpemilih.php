
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =========================================================
   KONEKSI DAN DATA VISI MISI
========================================================= */
if (!isset($koneksi) || !($koneksi instanceof mysqli)) {
    require_once __DIR__ . '/../../proses/koneksi.php';
}

require_once __DIR__ . '/../../proses/prosesvisimisi.php';
if (!function_exists('escapeDashboardPemilih')) {
    function escapeDashboardPemilih($teks) {
        return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
    }
}

/* =========================================================
   VALIDASI LOGIN PEMILIH
========================================================= */
$rolePemilih = strtolower($_SESSION['role_pemilih'] ?? '');
$idPemilih = (int)($_SESSION['idpemilih'] ?? 0);
$namaPemilih = $_SESSION['namapelanggan']
    ?? $_SESSION['namasiswa']
    ?? $_SESSION['namaguru']
    ?? 'Pemilih';

if (!in_array($rolePemilih, ['siswa', 'guru'], true) || $idPemilih <= 0) {
    header('Location: /5APKPEMILIHANOSISNURUL/index.php?halaman=loginpemilih');
    exit;
}

/* =========================================================
   CEK STATUS PEMILIH
========================================================= */
$statusPemilih = 'belum';

if ($rolePemilih === 'siswa') {
    $stmtStatus = mysqli_prepare(
        $koneksi,
        "SELECT statuspemilih FROM siswa WHERE idsiswa = ? LIMIT 1"
    );
} else {
    $stmtStatus = mysqli_prepare(
        $koneksi,
        "SELECT statuspemilih FROM guru WHERE idguru = ? LIMIT 1"
    );
}

if ($stmtStatus) {
    mysqli_stmt_bind_param($stmtStatus, 'i', $idPemilih);
    mysqli_stmt_execute($stmtStatus);
    $hasilStatus = mysqli_stmt_get_result($stmtStatus);

    if ($dataStatus = mysqli_fetch_assoc($hasilStatus)) {
        $statusPemilih = strtolower(trim($dataStatus['statuspemilih'] ?? 'belum'));
    } else {
        mysqli_stmt_close($stmtStatus);
        http_response_code(403);
        exit('Data pemilih tidak ditemukan.');
    }

    mysqli_stmt_close($stmtStatus);
}

$sudahMemilih = ($statusPemilih === 'sudah');

/* =========================================================
   AMBIL DATA KANDIDAT
   VISI DAN MISI TIDAK DIAMBIL DARI DATABASE
========================================================= */
$sqlKandidat = "SELECT k.idkandidat, k.idkategori, k.nomorurut, k.nama, k.foto
                FROM kandidat k
                INNER JOIN kategori kat ON kat.idkategori = k.idkategori
                WHERE k.idkategori IN (1, 2)
                ORDER BY k.idkategori ASC, k.nomorurut ASC";

$queryKandidat = mysqli_query($koneksi, $sqlKandidat);

if (!$queryKandidat) {
    die('Gagal mengambil data kandidat: ' . escapeDashboardPemilih(mysqli_error($koneksi)));
}

$daftarKandidat = [
    1 => [],
    2 => []
];

while ($kandidat = mysqli_fetch_assoc($queryKandidat)) {
    $idKategoriKandidat = (int)$kandidat['idkategori'];

    if (isset($daftarKandidat[$idKategoriKandidat])) {
        $daftarKandidat[$idKategoriKandidat][] = $kandidat;
    }
}

$baseUrl = '/5APKPEMILIHANOSISNURUL';
?>

<style>
.nav-pemilih{position:sticky;top:0;z-index:1000;background:linear-gradient(110deg,#087fbd,#06b6d4);color:#fff;padding:15px 24px;display:flex;align-items:center;justify-content:space-between;gap:15px;box-shadow:0 4px 16px #07598520}
.nav-pemilih h2{font-size:20px;margin:0;font-weight:800;letter-spacing:.3px}
.nav-pemilih small{display:block;font-size:12px;margin-top:4px;opacity:.9}
.info-pemilih{display:flex;align-items:center;justify-content:flex-end;gap:12px;flex-wrap:wrap}
.badge-role{background:#ffffff26;border:1px solid #ffffff50;border-radius:20px;padding:7px 12px;font-size:12px;font-weight:700}
.btn-logout{background:#fff;color:#087fbd;text-decoration:none;padding:9px 14px;border-radius:9px;font-size:13px;font-weight:700}
.dashboard-pemilih{width:100%;max-width:1500px;margin:auto;padding:24px}
.judul-halaman{margin-bottom:22px}
.judul-halaman h2{margin:0 0 8px;font-size:25px;color:#075985}
.judul-halaman p{margin:0;color:#64748b;font-size:14px;line-height:1.6}
.notifikasi-pemilih{padding:13px 16px;border-radius:11px;margin:0 0 22px;font-size:14px;line-height:1.6}
.notifikasi-sudah{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
.notifikasi-belum{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe}
.kategori-kandidat{margin-bottom:30px}
.judul-kategori{display:flex;align-items:center;gap:10px;margin-bottom:16px;color:#075985;font-size:19px;font-weight:800}
.judul-kategori:after{content:"";height:2px;background:#dbeafe;flex:1}
.grid-kandidat{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.kartu-kandidat{background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;box-shadow:0 5px 18px #0f172a09;transition:transform .2s,box-shadow .2s;min-width:0}
.kartu-kandidat:hover{transform:translateY(-3px);box-shadow:0 10px 24px #0f172a12}
.foto-kandidat{height:245px;background:linear-gradient(135deg,#e0f2fe,#cffafe);display:flex;align-items:center;justify-content:center;overflow:hidden}
.foto-kandidat img{width:100%;height:100%;object-fit:contain;object-position:center top}
.foto-kosong{color:#64748b;font-size:13px;text-align:center;padding:15px}
.isi-kandidat{padding:17px}
.nomor-kandidat{display:inline-block;background:#e0f2fe;color:#0369a1;border-radius:7px;padding:5px 9px;font-size:12px;font-weight:800;margin-bottom:10px}
.nama-kandidat{font-size:17px;font-weight:800;color:#0f172a;margin:0 0 13px;overflow-wrap:anywhere}
.btn-detail{width:100%;border:1px solid #bae6fd;background:#f0f9ff;color:#0369a1;border-radius:9px;padding:10px 12px;font-size:13px;font-weight:700;cursor:pointer}
.btn-detail:hover{background:#e0f2fe}
.detail-kandidat{display:none;margin-top:13px;padding:14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;color:#334155;font-size:13px;line-height:1.7;overflow-wrap:anywhere}
.detail-kandidat.aktif{display:block}
.detail-kandidat p{margin:0 0 13px}
.detail-kandidat p:last-child{margin-bottom:0}
.detail-kandidat strong{display:block;color:#075985;margin-bottom:5px}
.detail-kandidat ol{margin:0;padding-left:21px}
.detail-kandidat li{margin-bottom:7px}
.detail-kandidat li:last-child{margin-bottom:0}
.pilih-kandidat{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:15px;padding:11px;background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;color:#075985;font-size:13px;font-weight:700;cursor:pointer}
.pilih-kandidat input{width:17px;height:17px;accent-color:#0284c7}
.pilih-kandidat:has(input:checked){background:#dbeafe;border-color:#0284c7}
.pilih-kandidat input:disabled{cursor:not-allowed}
.panel-submit{position:sticky;bottom:12px;z-index:20;background:#fff;border:1px solid #dbeafe;box-shadow:0 8px 28px #0f172a15;border-radius:14px;padding:16px 18px;display:flex;align-items:center;justify-content:space-between;gap:15px;margin-top:25px}
.panel-submit p{font-size:13px;color:#64748b;margin:4px 0 0}
.btn-submit{border:0;background:linear-gradient(100deg,#0284c7,#06b6d4);color:#fff;border-radius:10px;padding:12px 20px;font-size:14px;font-weight:800;cursor:pointer}
.btn-submit:hover{filter:brightness(.96)}
.btn-submit:disabled{background:#94a3b8;cursor:not-allowed}
.kandidat-kosong{padding:22px;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:12px;color:#64748b;text-align:center;font-size:14px}
@media(max-width:900px){.grid-kandidat{grid-template-columns:repeat(2,minmax(0,1fr))}.dashboard-pemilih{padding:18px}}
@media(max-width:560px){.nav-pemilih{padding:13px 15px;align-items:flex-start}.nav-pemilih h2{font-size:16px}.nav-pemilih small{font-size:10px}.info-pemilih{gap:7px}.badge-role{font-size:10px;padding:6px 8px}.btn-logout{font-size:11px;padding:8px}.dashboard-pemilih{padding:15px}.judul-halaman h2{font-size:21px}.grid-kandidat{grid-template-columns:1fr}.foto-kandidat{height:270px}.panel-submit{align-items:stretch;flex-direction:column}.btn-submit{width:100%}}
</style>

<nav class="nav-pemilih">
    <div>
        <h2>OSIS NURUL</h2>
        <small>E-VOTING DIGITAL</small>
    </div>
    <div class="info-pemilih">
        <span class="badge-role">
            <?= escapeDashboardPemilih(ucfirst($rolePemilih)) ?>:
            <?= escapeDashboardPemilih($namaPemilih) ?>
        </span>
        <a class="btn-logout" href="<?= $baseUrl ?>/index.php?halaman=logout">Keluar</a>
    </div>
</nav>

<main class="dashboard-pemilih">
    <div class="judul-halaman">
        <h2>Pemilihan Ketua dan Wakil Ketua OSIS</h2>
        <p>Pilih satu kandidat untuk Ketua OSIS dan satu kandidat untuk Wakil Ketua OSIS. Periksa visi dan misi kandidat sebelum menentukan pilihan.</p>
    </div>

    <?php if ($sudahMemilih): ?>
        <div class="notifikasi-pemilih notifikasi-sudah">
            <strong>Terima kasih!</strong> Kamu sudah menggunakan hak pilih. Pilihan tidak dapat diubah melalui halaman ini.
        </div>
    <?php else: ?>
        <div class="notifikasi-pemilih notifikasi-belum">
            <strong>Perhatian:</strong> Pilih satu kandidat pada setiap kategori sebelum menekan tombol Kirim Pilihan.
        </div>
    <?php endif; ?>

    <form id="formPemilihan" action="<?= $baseUrl ?>/proses/prosespemilihan.php?aksi=voting" method="POST">
        <?php
        $kategoriTampilan = [
            1 => 'Kandidat Ketua OSIS',
            2 => 'Kandidat Wakil Ketua OSIS'
        ];
        ?>

        <?php foreach ($kategoriTampilan as $idKategoriTampilan => $judulKategori): ?>
            <section class="kategori-kandidat">
                <div class="judul-kategori">
                    <?= escapeDashboardPemilih($judulKategori) ?>
                </div>

                <?php if (empty($daftarKandidat[$idKategoriTampilan])): ?>
                    <div class="kandidat-kosong">Belum ada kandidat pada kategori ini.</div>
                <?php else: ?>
                    <div class="grid-kandidat">
                        <?php foreach ($daftarKandidat[$idKategoriTampilan] as $k): ?>
                            <?php
                            $idKandidat = (int)$k['idkandidat'];
                            $idDetail = 'detail-kandidat-' . $idKandidat;
                            $visiKandidat = $dataVisiMisi[$idKandidat]['visi'] ?? '';
                            $misiKandidat = $dataVisiMisi[$idKandidat]['misi'] ?? [];

                            $namaFoto = trim((string)($k['foto'] ?? ''));
                            $pathFoto = '';

                            if ($namaFoto !== '') {
                                if (preg_match('~^https?://~i', $namaFoto)) {
                                    $pathFoto = $namaFoto;
                                } elseif (strpos($namaFoto, '/') !== false || strpos($namaFoto, '\\') !== false) {
                                    $pathFoto = $baseUrl . '/' . ltrim(str_replace('\\', '/', $namaFoto), '/');
                                } else {
                                    $pathFoto = $baseUrl . '/assets/images/kandidat/' . rawurlencode($namaFoto);
                                }
                            }
                            ?>

                            <article class="kartu-kandidat">
                                <div class="foto-kandidat">
                                    <?php if ($pathFoto !== ''): ?>
                                        <img
                                            src="<?= escapeDashboardPemilih($pathFoto) ?>"
                                            alt="Foto <?= escapeDashboardPemilih($k['nama']) ?>"
                                            onerror="this.style.display='none';this.nextElementSibling.style.display='block';"
                                        >
                                        <div class="foto-kosong" style="display:none">Foto tidak tersedia</div>
                                    <?php else: ?>
                                        <div class="foto-kosong">Foto tidak tersedia</div>
                                    <?php endif; ?>
                                </div>

                                <div class="isi-kandidat">
                                    <span class="nomor-kandidat">
                                        Nomor Urut <?= escapeDashboardPemilih($k['nomorurut']) ?>
                                    </span>

                                    <h3 class="nama-kandidat">
                                        <?= escapeDashboardPemilih($k['nama']) ?>
                                    </h3>

                                    <button
                                        type="button"
                                        class="btn-detail"
                                        aria-expanded="false"
                                        aria-controls="<?= escapeDashboardPemilih($idDetail) ?>"
                                        onclick="toggleDetailKandidat(this, '<?= escapeDashboardPemilih($idDetail) ?>')"
                                    >
                                        <i class="fas fa-eye"></i> Lihat Detail Kandidat
                                    </button>

                                    <div class="detail-kandidat" id="<?= escapeDashboardPemilih($idDetail) ?>">
                                        <p>
                                            <strong><i class="fas fa-bullseye"></i> Visi</strong>
                                            <?= escapeDashboardPemilih($visiKandidat !== '' ? $visiKandidat : 'Visi belum tersedia.') ?>
                                        </p>

                                        <div>
                                            <strong><i class="fas fa-list-ul"></i> Misi</strong>
                                            <?php if (!empty($misiKandidat) && is_array($misiKandidat)): ?>
                                                <ol>
                                                    <?php foreach ($misiKandidat as $isiMisi): ?>
                                                        <li><?= escapeDashboardPemilih($isiMisi) ?></li>
                                                    <?php endforeach; ?>
                                                </ol>
                                            <?php else: ?>
                                                <p>Misi belum tersedia.</p>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <label class="pilih-kandidat">
                                        <input
                                            type="radio"
                                            name="<?= $idKategoriTampilan === 1 ? 'idkandidat_ketua' : 'idkandidat_wakil' ?>"
                                            value="<?= $idKandidat ?>"
                                            required
                                            <?= $sudahMemilih ? 'disabled' : '' ?>
                                        >
                                        <span>Pilih kandidat ini</span>
                                    </label>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>

        <div class="panel-submit">
            <div>
                <strong style="color:#075985">Konfirmasi Pilihan</strong>
                <p>Pastikan pilihan Ketua dan Wakil Ketua sudah benar sebelum dikirim.</p>
            </div>
            <button type="submit" class="btn-submit" <?= $sudahMemilih ? 'disabled' : '' ?>>
                <i class="fas fa-vote-yea"></i> Kirim Pilihan
            </button>
        </div>
    </form>
</main>

<script>
function toggleDetailKandidat(tombol, id) {
    const detail = document.getElementById(id);
    if (!detail) return;

    const sedangTerbuka = detail.classList.toggle('aktif');
    tombol.setAttribute('aria-expanded', sedangTerbuka ? 'true' : 'false');
    tombol.innerHTML = sedangTerbuka
        ? '<i class="fas fa-eye-slash"></i> Tutup Detail Kandidat'
        : '<i class="fas fa-eye"></i> Lihat Detail Kandidat';
}

document.getElementById('formPemilihan')?.addEventListener('submit', function(e) {
    const ketua = this.querySelector('input[name="idkandidat_ketua"]:checked');
    const wakil = this.querySelector('input[name="idkandidat_wakil"]:checked');

    if (!ketua || !wakil) {
        e.preventDefault();
        alert('Silakan pilih satu kandidat Ketua dan satu kandidat Wakil Ketua OSIS.');
        return;
    }

    if (ketua.value === wakil.value) {
        e.preventDefault();
        alert('Pastikan pilihan Ketua dan Wakil Ketua sesuai kategori.');
        return;
    }

    if (!confirm('Apakah kamu yakin dengan pilihanmu? Setelah dikirim, pilihan tidak dapat diubah.')) {
        e.preventDefault();
    }
});
</script>
