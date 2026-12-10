
<?php
if (!isset($koneksi) || !$koneksi) {
    require_once __DIR__ . '/../../../proses/koneksi.php';
}

if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}

require_once __DIR__ . '/../../../proses/prosesvisimisi.php';

/* =========================================================
   VALIDASI AKSES
========================================================= */
$role = strtolower($_SESSION['role'] ?? '');

if (!isset($_SESSION['iduser']) || !in_array($role, ['admin', 'petugas'], true)) {
    http_response_code(403);
    echo '<div class="alert alert-danger m-3">Akses ditolak. Silakan login sebagai admin atau petugas.</div>';
    return;
}

if (!function_exists('editKandidatEscape')) {
    function editKandidatEscape($nilai) {
        return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

/* =========================================================
   VALIDASI ID KANDIDAT
========================================================= */
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    echo '<div class="alert alert-warning m-3">ID kandidat tidak valid. <a href="index.php?halaman=kandidatadmin">Kembali</a></div>';
    return;
}

/* =========================================================
   AMBIL DATA KANDIDAT
   VISI DAN MISI DIAMBIL DARI FILE PHP
========================================================= */
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT idkandidat,idkategori,nomorurut,nama,foto
     FROM kandidat
     WHERE idkandidat=?
     LIMIT 1"
);

if (!$stmt) {
    echo '<div class="alert alert-danger m-3">Data kandidat gagal diproses.</div>';
    return;
}

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$kandidat = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$kandidat) {
    echo '<div class="alert alert-warning m-3">Data kandidat tidak ditemukan. <a href="index.php?halaman=kandidatadmin">Kembali</a></div>';
    return;
}

/* =========================================================
   DATA VISI DAN MISI DARI PROSES VISI MISI
========================================================= */
$visiKandidat = $dataVisiMisi[$id]['visi'] ?? '';
$misiKandidat = $dataVisiMisi[$id]['misi'] ?? [];

if (!is_array($misiKandidat)) {
    $misiKandidat = [];
}

/* =========================================================
   AMBIL DATA KATEGORI
========================================================= */
$hasilKategori = mysqli_query(
    $koneksi,
    "SELECT idkategori,namakategori FROM kategori ORDER BY idkategori ASC"
);

if (!$hasilKategori) {
    echo '<div class="alert alert-danger m-3">Data kategori gagal dimuat.</div>';
    return;
}

$daftarKategori = [];

while ($baris = mysqli_fetch_assoc($hasilKategori)) {
    $daftarKategori[] = $baris;
}

/* =========================================================
   PROSES UPDATE DATA KANDIDAT
   YANG DIEDIT: KATEGORI, NOMOR, NAMA, FOTO
========================================================= */
$pesanError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idkategori = filter_input(INPUT_POST, 'idkategori', FILTER_VALIDATE_INT);
    $nomorurut = filter_input(INPUT_POST, 'nomorurut', FILTER_VALIDATE_INT);
    $nama = trim($_POST['nama'] ?? '');

    $fotoLama = basename((string)($kandidat['foto'] ?? ''));
    $fotoBaru = $fotoLama;
    $fileFotoBaru = null;

    if (!$idkategori || $idkategori < 1) {
        $pesanError = 'Silakan pilih kategori kandidat.';
    } elseif (!$nomorurut || $nomorurut < 1) {
        $pesanError = 'Nomor urut harus berupa angka positif.';
    } elseif ($nama === '') {
        $pesanError = 'Nama kandidat wajib diisi.';
    } elseif (mb_strlen($nama) > 50) {
        $pesanError = 'Nama kandidat maksimal 50 karakter.';
    }

    /* Periksa apakah kategori tersedia */
    if ($pesanError === '') {
        $cekKategori = mysqli_prepare(
            $koneksi,
            "SELECT idkategori FROM kategori WHERE idkategori=? LIMIT 1"
        );

        if (!$cekKategori) {
            $pesanError = 'Kategori gagal diperiksa.';
        } else {
            mysqli_stmt_bind_param($cekKategori, 'i', $idkategori);
            mysqli_stmt_execute($cekKategori);
            $kategoriValid = mysqli_stmt_get_result($cekKategori);

            if (!mysqli_fetch_assoc($kategoriValid)) {
                $pesanError = 'Kategori yang dipilih tidak tersedia.';
            }

            mysqli_stmt_close($cekKategori);
        }
    }

    /* Proses upload foto jika foto baru dipilih */
    if (
        $pesanError === '' &&
        isset($_FILES['foto']) &&
        $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            $pesanError = 'Foto gagal diunggah. Silakan coba kembali.';
        } elseif ($_FILES['foto']['size'] > 3 * 1024 * 1024) {
            $pesanError = 'Ukuran foto maksimal 3 MB.';
        } else {
            $tmpFoto = $_FILES['foto']['tmp_name'];
            $infoFoto = @getimagesize($tmpFoto);

            $ekstensiFoto = [
                IMAGETYPE_JPEG => 'jpg',
                IMAGETYPE_PNG  => 'png',
                IMAGETYPE_WEBP => 'webp'
            ];

            $tipeFoto = $infoFoto[2] ?? 0;

            if (!$infoFoto || !isset($ekstensiFoto[$tipeFoto])) {
                $pesanError = 'Foto harus berformat JPG, PNG, atau WEBP.';
            } else {
                $folderFoto = __DIR__ . '/../../../assets/images/kandidat/';

                if (!is_dir($folderFoto) || !is_writable($folderFoto)) {
                    $pesanError = 'Folder foto kandidat tidak tersedia atau tidak dapat ditulisi.';
                } else {
                    try {
                        $fotoBaru = 'kandidat_' . bin2hex(random_bytes(8)) . '.' . $ekstensiFoto[$tipeFoto];
                        $fileFotoBaru = $folderFoto . $fotoBaru;

                        if (!move_uploaded_file($tmpFoto, $fileFotoBaru)) {
                            $pesanError = 'Foto baru gagal disimpan.';
                            $fileFotoBaru = null;
                            $fotoBaru = $fotoLama;
                        }
                    } catch (Throwable $e) {
                        $pesanError = 'Foto gagal diproses. Silakan coba kembali.';
                    }
                }
            }
        }
    }

    /* Simpan data tanpa mengubah visi dan misi */
    if ($pesanError === '') {
        $update = mysqli_prepare(
            $koneksi,
            "UPDATE kandidat
             SET idkategori=?,nomorurut=?,nama=?,foto=?
             WHERE idkandidat=?"
        );

        if (!$update) {
            $pesanError = 'Data gagal diproses oleh database.';
        } else {
            mysqli_stmt_bind_param(
                $update,
                'iissi',
                $idkategori,
                $nomorurut,
                $nama,
                $fotoBaru,
                $id
            );

            if (mysqli_stmt_execute($update)) {
                mysqli_stmt_close($update);

                if (
                    $fileFotoBaru !== null &&
                    $fotoLama !== '' &&
                    $fotoLama !== $fotoBaru
                ) {
                    $pathFotoLama = __DIR__ . '/../../../assets/images/kandidat/' . $fotoLama;

                    if (is_file($pathFotoLama)) {
                        @unlink($pathFotoLama);
                    }
                }

                header('Location: index.php?halaman=kandidatadmin&pesan=editberhasil');
                exit;
            }

            $pesanError = 'Data kandidat gagal diperbarui. Periksa kembali data dan nomor urut.';
            mysqli_stmt_close($update);

            if ($fileFotoBaru !== null && is_file($fileFotoBaru)) {
                @unlink($fileFotoBaru);
            }
        }
    }
}

/* =========================================================
   FOTO KANDIDAT
========================================================= */
$fotoTampil = basename((string)($kandidat['foto'] ?? ''));
$pathFotoTampil = __DIR__ . '/../../../assets/images/kandidat/' . $fotoTampil;
?>

<style>
.edit-kandidat-page,.edit-kandidat-page *{box-sizing:border-box}
.edit-kandidat-page{width:100%;padding:24px;font:14px Arial,Helvetica,sans-serif;color:#334155}
.edit-kandidat-card{width:100%;max-width:760px;margin:0 auto;overflow:hidden;border:1px solid #e2e8f0;border-radius:8px;background:#fff;box-shadow:0 3px 12px #0f172a08}
.edit-kandidat-header{padding:22px;text-align:center;color:#fff;background:linear-gradient(120deg,#0284c7,#06b6d4)}
.edit-kandidat-header h4{margin:0 0 7px;font-size:21px;font-weight:700}
.edit-kandidat-header p{margin:0;color:#e0f2fe;font-size:13px;line-height:1.6}
.edit-kandidat-body{padding:26px 30px}
.edit-kandidat-form .form-group{margin-bottom:18px}
.edit-kandidat-form label{display:block;margin-bottom:7px;color:#334155;font-size:13px;font-weight:600}
.edit-kandidat-form .form-control{display:block;width:100%;min-height:41px;padding:10px 12px;border:1px solid #cbd5e1;border-radius:5px;background:#fff;color:#334155;font:14px Arial,Helvetica,sans-serif;box-shadow:none}
.edit-kandidat-form .form-control:focus{border-color:#0284c7;outline:0;box-shadow:0 0 0 3px #0284c71a}
.edit-kandidat-form textarea.form-control{min-height:115px;resize:vertical;line-height:1.6}
.edit-kandidat-form input[type=file].form-control{height:auto;padding:9px;background:#f8fafc}
.edit-kandidat-form .form-text{display:block;margin-top:7px;color:#64748b;font-size:12px;line-height:1.6}
.edit-kandidat-foto{display:block;width:120px;height:145px;margin:0 auto 15px;object-fit:cover;border:1px solid #e2e8f0;border-radius:5px;background:#f8fafc}
.edit-kandidat-body .alert{margin-bottom:20px;border-radius:5px;font-size:13px;line-height:1.6}
.edit-kandidat-visi-misi{padding:14px 15px;border:1px solid #dbeafe;border-radius:6px;background:#f8fbff;color:#475569;font-size:13px;line-height:1.8;overflow-wrap:anywhere;white-space:normal}
.edit-kandidat-visi-misi strong{display:block;margin-bottom:6px;color:#075985;font-size:13px}
.edit-kandidat-visi-misi p{margin:0;white-space:pre-line}
.edit-kandidat-visi-misi ol{margin:0;padding-left:22px}
.edit-kandidat-visi-misi li{margin-bottom:7px}
.edit-kandidat-visi-misi li:last-child{margin-bottom:0}
.edit-kandidat-note{margin-top:8px;color:#64748b;font-size:12px;line-height:1.6}
.edit-kandidat-actions{display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:10px;margin-top:25px;padding-top:20px;border-top:1px solid #edf2f7}
.edit-kandidat-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:150px;min-height:40px;padding:10px 16px;border:1px solid transparent;border-radius:5px;font:600 13px Arial,Helvetica,sans-serif;text-align:center;text-decoration:none!important;white-space:nowrap;cursor:pointer}
.edit-kandidat-btn-back{background:#f1f5f9;border-color:#e2e8f0;color:#475569!important}
.edit-kandidat-btn-save{background:#0284c7;border-color:#0284c7;color:#fff!important}
.edit-kandidat-btn-back:hover{background:#e2e8f0}
.edit-kandidat-btn-save:hover{background:#0369a1}
.edit-kandidat-btn:focus-visible{outline:3px solid #7dd3fc;outline-offset:2px}
@media(max-width:600px){.edit-kandidat-page{padding:12px}.edit-kandidat-header{padding:19px 14px}.edit-kandidat-body{padding:20px 15px}.edit-kandidat-actions{align-items:stretch;flex-direction:column}.edit-kandidat-btn{width:100%}}
</style>

<div class="edit-kandidat-page">
    <div class="edit-kandidat-card">
        <div class="edit-kandidat-header">
            <h4><i class="fas fa-user-edit mr-2"></i>Edit Data Kandidat</h4>
            <p>Perbarui informasi kandidat E-Voting OSIS Nurul.</p>
        </div>

        <div class="edit-kandidat-body">
            <?php if ($pesanError !== ''): ?>
                <div class="alert alert-danger"><?= editKandidatEscape($pesanError); ?></div>
            <?php endif; ?>

            <form action="index.php?halaman=editkandidat&id=<?= (int)$id; ?>" method="POST" enctype="multipart/form-data" class="edit-kandidat-form">

                <div class="form-group">
                    <label for="idkategori">Kategori Kandidat</label>
                    <select name="idkategori" id="idkategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($daftarKategori as $kategori): ?>
                            <option value="<?= (int)$kategori['idkategori']; ?>" <?= (int)($_POST['idkategori'] ?? $kandidat['idkategori']) === (int)$kategori['idkategori'] ? 'selected' : ''; ?>>
                                <?= editKandidatEscape($kategori['namakategori']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nomorurut">Nomor Urut</label>
                    <input type="number" name="nomorurut" id="nomorurut" class="form-control" min="1" required value="<?= editKandidatEscape($_POST['nomorurut'] ?? $kandidat['nomorurut']); ?>">
                </div>

                <div class="form-group">
                    <label for="nama">Nama Kandidat</label>
                    <input type="text" name="nama" id="nama" class="form-control" maxlength="50" required value="<?= editKandidatEscape($_POST['nama'] ?? $kandidat['nama']); ?>">
                </div>

                <div class="form-group">
                    <label>Visi Kandidat</label>
                    <div class="edit-kandidat-visi-misi">
                        <p><?= editKandidatEscape($visiKandidat !== '' ? $visiKandidat : 'Visi belum tersedia.'); ?></p>
                    </div>
                    <div class="edit-kandidat-note">Visi diambil dari file prosesvisimisi.php dan tidak diedit melalui formulir ini.</div>
                </div>

                <div class="form-group">
                    <label>Misi Kandidat</label>
                    <div class="edit-kandidat-visi-misi">
                        <?php if (!empty($misiKandidat)): ?>
                            <ol>
                                <?php foreach ($misiKandidat as $isiMisi): ?>
                                    <li><?= editKandidatEscape($isiMisi); ?></li>
                                <?php endforeach; ?>
                            </ol>
                        <?php else: ?>
                            <p>Misi belum tersedia.</p>
                        <?php endif; ?>
                    </div>
                    <div class="edit-kandidat-note">Misi diambil dari file prosesvisimisi.php dan tidak diedit melalui formulir ini.</div>
                </div>

                <div class="form-group">
                    <label>Foto Kandidat Saat Ini</label>

                    <?php if ($fotoTampil !== '' && is_file($pathFotoTampil)): ?>
                        <img src="<?= editKandidatEscape('assets/images/kandidat/' . rawurlencode($fotoTampil)); ?>" alt="Foto kandidat" class="edit-kandidat-foto">
                    <?php else: ?>
                        <div class="alert alert-light border">Foto kandidat belum tersedia.</div>
                    <?php endif; ?>

                    <label for="foto">Ganti Foto (Opsional)</label>
                    <input type="file" name="foto" id="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <small class="form-text">Format JPG, PNG, atau WEBP. Maksimal 3 MB. Kosongkan jika tidak ingin mengganti foto.</small>
                </div>

                <div class="edit-kandidat-actions">
                    <a href="index.php?halaman=kandidatadmin" class="edit-kandidat-btn edit-kandidat-btn-back">
                        <i class="fas fa-arrow-left"></i>Kembali
                    </a>
                    <button type="submit" class="edit-kandidat-btn edit-kandidat-btn-save">
                        <i class="fas fa-save"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
