<?php
/*
|--------------------------------------------------------------------------
| E-VOTING OSIS NURUL
| PROSES PEMILIHAN
|--------------------------------------------------------------------------
*/

date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/helper.php';

/*
|--------------------------------------------------------------------------
| ATUR ZONA WAKTU MYSQL
|--------------------------------------------------------------------------
*/

if (!isset($koneksi) || !($koneksi instanceof mysqli)) {
    error_log('Koneksi database tidak tersedia pada proses pemilihan.');
    exit('Koneksi database bermasalah. Silakan hubungi administrator.');
}

mysqli_query($koneksi, "SET time_zone = '+07:00'");

/*
|--------------------------------------------------------------------------
| FUNGSI REDIRECT
|--------------------------------------------------------------------------
*/

if (!function_exists('kembaliKe')) {
    function kembaliKe($halaman, $pesan)
    {
        header(
            'Location: ../index.php?halaman=' .
                urlencode($halaman) .
                '&pesan=' . urlencode($pesan)
        );
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| PEMERIKSAAN AKSES ADMIN
|--------------------------------------------------------------------------
*/

function wajibAdminPemilihan()
{
    $role = strtolower($_SESSION['role'] ?? '');

    if (!isset($_SESSION['iduser']) || $role !== 'admin') {
        http_response_code(403);
        exit('403 - Anda tidak memiliki hak akses untuk tindakan ini.');
    }
}

/*
|--------------------------------------------------------------------------
| AKSI
|--------------------------------------------------------------------------
*/

$aksi = $_GET['aksi'] ?? '';

/*
|--------------------------------------------------------------------------
| 1. PROSES VOTING SISWA / GURU
|--------------------------------------------------------------------------
*/

if ($aksi === 'voting') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        kembaliKe('home', 'aksesditolak');
    }

    $idsiswa = (int) ($_SESSION['idsiswa'] ?? 0);
    $idguru  = (int) ($_SESSION['idguru'] ?? 0);

    if (
        ($idsiswa > 0 && $idguru > 0) ||
        ($idsiswa <= 0 && $idguru <= 0)
    ) {
        kembaliKe('loginpemilih', 'sesiinvalid');
    }

    $jenisPemilih = $idsiswa > 0 ? 'siswa' : 'guru';
    $idPemilih = $idsiswa > 0 ? $idsiswa : $idguru;

    $idKetua = (int) ($_POST['idkandidat_ketua'] ?? 0);
    $idWakil = (int) ($_POST['idkandidat_wakil'] ?? 0);

    if (
        $idKetua <= 0 ||
        $idWakil <= 0 ||
        $idKetua === $idWakil
    ) {
        kembaliKe('dashboardpemilih', 'pilihkandidat');
    }

    if (!mysqli_begin_transaction($koneksi)) {
        error_log('Gagal memulai transaksi voting: ' . mysqli_error($koneksi));
        kembaliKe('dashboardpemilih', 'votinggagal');
    }

    try {

        /*
        |--------------------------------------------------------------------------
        | PERIKSA STATUS PEMILIH
        |--------------------------------------------------------------------------
        */

        if ($jenisPemilih === 'siswa') {
            $sqlStatus = '
                SELECT statuspemilih
                FROM siswa
                WHERE idsiswa = ?
                FOR UPDATE
            ';
        } else {
            $sqlStatus = '
                SELECT statuspemilih
                FROM guru
                WHERE idguru = ?
                FOR UPDATE
            ';
        }

        $stmt = mysqli_prepare($koneksi, $sqlStatus);

        if (!$stmt) {
            throw new Exception('Gagal memeriksa status pemilih.');
        }

        mysqli_stmt_bind_param($stmt, 'i', $idPemilih);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $dataPemilih = mysqli_fetch_assoc($hasil);

        mysqli_stmt_close($stmt);

        if (!$dataPemilih) {
            throw new Exception('Data pemilih tidak ditemukan.');
        }

        if (
            strtolower(trim($dataPemilih['statuspemilih'] ?? '')) !== 'belum'
        ) {
            throw new Exception('SUDAH_MEMILIH');
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KANDIDAT KETUA
        |--------------------------------------------------------------------------
        */

        $kategoriKetua = 1;

        $stmt = mysqli_prepare(
            $koneksi,
            'SELECT idkandidat
             FROM kandidat
             WHERE idkandidat = ?
               AND idkategori = ?
             LIMIT 1'
        );

        if (!$stmt) {
            throw new Exception('Gagal memeriksa kandidat Ketua.');
        }

        mysqli_stmt_bind_param($stmt, 'ii', $idKetua, $kategoriKetua);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $dataKetua = mysqli_fetch_assoc($hasil);

        mysqli_stmt_close($stmt);

        if (!$dataKetua) {
            throw new Exception('Pilihan Ketua tidak valid.');
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KANDIDAT WAKIL KETUA
        |--------------------------------------------------------------------------
        */

        $kategoriWakil = 2;

        $stmt = mysqli_prepare(
            $koneksi,
            'SELECT idkandidat
             FROM kandidat
             WHERE idkandidat = ?
               AND idkategori = ?
             LIMIT 1'
        );

        if (!$stmt) {
            throw new Exception('Gagal memeriksa kandidat Wakil Ketua.');
        }

        mysqli_stmt_bind_param($stmt, 'ii', $idWakil, $kategoriWakil);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $dataWakil = mysqli_fetch_assoc($hasil);

        mysqli_stmt_close($stmt);

        if (!$dataWakil) {
            throw new Exception('Pilihan Wakil Ketua tidak valid.');
        }

        /*
        |--------------------------------------------------------------------------
        | PERIKSA RIWAYAT PEMILIHAN
        |--------------------------------------------------------------------------
        */

        if ($jenisPemilih === 'siswa') {
            $sqlRiwayat = '
                SELECT idpemilihan
                FROM pemilihan
                WHERE idsiswa = ?
                LIMIT 1
            ';
        } else {
            $sqlRiwayat = '
                SELECT idpemilihan
                FROM pemilihan
                WHERE idguru = ?
                LIMIT 1
            ';
        }

        $stmt = mysqli_prepare($koneksi, $sqlRiwayat);

        if (!$stmt) {
            throw new Exception('Gagal memeriksa riwayat pemilihan.');
        }

        mysqli_stmt_bind_param($stmt, 'i', $idPemilih);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $riwayat = mysqli_fetch_assoc($hasil);

        mysqli_stmt_close($stmt);

        if ($riwayat) {
            throw new Exception('SUDAH_MEMILIH');
        }

        /*
      |--------------------------------------------------------------------------
      | SIMPAN DATA UTAMA PEMILIHAN
      |--------------------------------------------------------------------------
      | Waktu diambil langsung dari MySQL menggunakan NOW().
      | Zona waktu koneksi sudah diatur ke UTC+07:00.
        */

        if ($jenisPemilih === 'siswa') {
            $sqlInsert = '
        INSERT INTO pemilihan
            (iduser, idsiswa, idguru, idkandidat, tanggalpemilihan)
        VALUES
            (NULL, ?, NULL, NULL, NOW())
    ';
        } else {
            $sqlInsert = '
        INSERT INTO pemilihan
            (iduser, idsiswa, idguru, idkandidat, tanggalpemilihan)
        VALUES
            (NULL, NULL, ?, NULL, NOW())
    ';
        }

        $stmt = mysqli_prepare($koneksi, $sqlInsert);

        if (!$stmt) {
            throw new Exception('Gagal menyiapkan data pemilihan.');
        }

        mysqli_stmt_bind_param($stmt, 'i', $idPemilih);

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            throw new Exception('Gagal menyimpan data pemilihan.');
        }

        $idPemilihanBaru = mysqli_insert_id($koneksi);

        mysqli_stmt_close($stmt);


        /*
        |--------------------------------------------------------------------------
        | SIMPAN DETAIL KANDIDAT KETUA DAN WAKIL KETUA
        |--------------------------------------------------------------------------
        */

        $stmt = mysqli_prepare(
            $koneksi,
            'INSERT INTO detailpemilihan
                (idpemilihan, idkandidat)
             VALUES (?, ?)'
        );

        if (!$stmt) {
            throw new Exception('Gagal menyiapkan detail pemilihan.');
        }

        mysqli_stmt_bind_param($stmt, 'ii', $idPemilihanBaru, $idKetua);

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            throw new Exception('Gagal menyimpan pilihan Ketua.');
        }

        mysqli_stmt_bind_param($stmt, 'ii', $idPemilihanBaru, $idWakil);

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            throw new Exception('Gagal menyimpan pilihan Wakil Ketua.');
        }

        mysqli_stmt_close($stmt);

        /*
        |--------------------------------------------------------------------------
        | PERBARUI STATUS PEMILIH
        |--------------------------------------------------------------------------
        */

        if ($jenisPemilih === 'siswa') {
            $sqlUpdate = "
                UPDATE siswa
                SET statuspemilih = 'Sudah'
                WHERE idsiswa = ?
                  AND LOWER(TRIM(statuspemilih)) = 'belum'
            ";
        } else {
            $sqlUpdate = "
                UPDATE guru
                SET statuspemilih = 'Sudah'
                WHERE idguru = ?
                  AND LOWER(TRIM(statuspemilih)) = 'belum'
            ";
        }

        $stmt = mysqli_prepare($koneksi, $sqlUpdate);

        if (!$stmt) {
            throw new Exception('Gagal menyiapkan pembaruan status pemilih.');
        }

        mysqli_stmt_bind_param($stmt, 'i', $idPemilih);

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            throw new Exception('Gagal memperbarui status pemilih.');
        }

        if (mysqli_stmt_affected_rows($stmt) !== 1) {
            mysqli_stmt_close($stmt);
            throw new Exception('Status pemilih gagal diperbarui.');
        }

        mysqli_stmt_close($stmt);

        /*
        |--------------------------------------------------------------------------
        | SELESAIKAN TRANSAKSI
        |--------------------------------------------------------------------------
        */

        if (!mysqli_commit($koneksi)) {
            throw new Exception('Gagal menyelesaikan transaksi voting.');
        }

        kembaliKe('dashboardpemilih', 'votingberhasil');
    } catch (Throwable $e) {

        mysqli_rollback($koneksi);

        if ($e->getMessage() === 'SUDAH_MEMILIH') {
            kembaliKe('dashboardpemilih', 'sudahmemilih');
        }

        error_log('Proses voting gagal: ' . $e->getMessage());

        kembaliKe('dashboardpemilih', 'votinggagal');
    }
}

/*
|--------------------------------------------------------------------------
| 2. TOLAK ENTRI PEMILIHAN MANUAL
|--------------------------------------------------------------------------
*/

if (
    $aksi === 'tambah' ||
    isset($_POST['simpan']) ||
    $aksi === 'create'
) {
    kembaliKe('pemilihan', 'aksitidakdiizinkan');
}

/*
|--------------------------------------------------------------------------
| 3. HAPUS DATA PEMILIHAN - ADMIN SAJA
|--------------------------------------------------------------------------
*/

if ($aksi === 'hapus') {

    wajibAdminPemilihan();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        kembaliKe('pemilihan', 'aksesditolak');
    }

    $idpemilihan = (int) ($_POST['idpemilihan'] ?? 0);

    if ($idpemilihan <= 0) {
        kembaliKe('pemilihan', 'idtidakvalid');
    }

    if (!mysqli_begin_transaction($koneksi)) {
        error_log('Gagal memulai transaksi hapus: ' . mysqli_error($koneksi));
        kembaliKe('pemilihan', 'gagalhapus');
    }

    try {

        $stmt = mysqli_prepare(
            $koneksi,
            'DELETE FROM detailpemilihan
             WHERE idpemilihan = ?'
        );

        if (!$stmt) {
            throw new Exception('Gagal menyiapkan penghapusan detail.');
        }

        mysqli_stmt_bind_param($stmt, 'i', $idpemilihan);

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            throw new Exception('Gagal menghapus detail pemilihan.');
        }

        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare(
            $koneksi,
            'DELETE FROM pemilihan
             WHERE idpemilihan = ?'
        );

        if (!$stmt) {
            throw new Exception('Gagal menyiapkan penghapusan pemilihan.');
        }

        mysqli_stmt_bind_param($stmt, 'i', $idpemilihan);

        if (!mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            throw new Exception('Gagal menghapus pemilihan.');
        }

        $jumlahDihapus = mysqli_stmt_affected_rows($stmt);

        mysqli_stmt_close($stmt);

        if ($jumlahDihapus !== 1) {
            throw new Exception('Data pemilihan tidak ditemukan.');
        }

        if (!mysqli_commit($koneksi)) {
            throw new Exception('Gagal menyelesaikan penghapusan.');
        }

        kembaliKe('pemilihan', 'berhasilhapus');
    } catch (Throwable $e) {

        mysqli_rollback($koneksi);

        error_log('Hapus pemilihan gagal: ' . $e->getMessage());

        kembaliKe('pemilihan', 'gagalhapus');
    }
}

/*
|--------------------------------------------------------------------------
| 4. TOLAK AKSI YANG TIDAK DIIZINKAN
|--------------------------------------------------------------------------
*/

if (in_array($aksi, ['edit', 'ubah', 'update'], true)) {
    kembaliKe('pemilihan', 'aksitidakdiizinkan');
}

kembaliKe('pemilihan', 'aksitidakdikenal');
