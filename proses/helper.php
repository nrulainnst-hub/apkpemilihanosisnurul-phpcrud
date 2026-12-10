
<?php
/*
|--------------------------------------------------------------------------
| HELPER E-VOTING OSIS NURUL
|--------------------------------------------------------------------------
| Fungsi umum untuk routing, autentikasi, dan pengolahan data.
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| REDIRECT
|--------------------------------------------------------------------------
*/

if (!function_exists('redirect')) {
    function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| PENGAMANAN TEKS OUTPUT
|--------------------------------------------------------------------------
*/

if (!function_exists('aman')) {
    function aman($teks)
    {
        return htmlspecialchars(
            (string) $teks,
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

/*
|--------------------------------------------------------------------------
| PENGAMANAN INPUT DATABASE
|--------------------------------------------------------------------------
| Gunakan untuk nilai input yang akan dimasukkan ke query MySQL.
| Untuk query baru, tetap utamakan prepared statement.
|--------------------------------------------------------------------------
*/

if (!function_exists('bersih')) {
    function bersih($koneksi, $teks)
    {
        return mysqli_real_escape_string(
            $koneksi,
            trim((string) $teks)
        );
    }
}

/*
|--------------------------------------------------------------------------
| FORMAT ANGKA
|--------------------------------------------------------------------------
*/

if (!function_exists('angka')) {
    function angka($nilai)
    {
        return number_format(
            (float) $nilai,
            0,
            ',',
            '.'
        );
    }
}

/*
|--------------------------------------------------------------------------
| FORMAT TANGGAL INDONESIA
|--------------------------------------------------------------------------
*/

if (!function_exists('tanggalIndonesia')) {
    function tanggalIndonesia($tanggal)
    {
        if (empty($tanggal)) {
            return '-';
        }

        $waktu = strtotime($tanggal);

        if ($waktu === false) {
            return '-';
        }

        $bulan = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $hari = date('j', $waktu);
        $namaBulan = $bulan[(int) date('n', $waktu)];
        $tahun = date('Y', $waktu);

        return $hari . ' ' . $namaBulan . ' ' . $tahun;
    }
}

/*
|--------------------------------------------------------------------------
| PEMERIKSAAN LOGIN USER
|--------------------------------------------------------------------------
*/

if (!function_exists('cekLoginUser')) {
    function cekLoginUser()
    {
        if (!isset($_SESSION['iduser'])) {
            redirect('index.php?halaman=loginuser');
        }
    }
}

/*
|--------------------------------------------------------------------------
| PEMERIKSAAN ADMIN
|--------------------------------------------------------------------------
| Hanya role admin yang boleh mengakses fitur khusus admin.
|--------------------------------------------------------------------------
*/

if (!function_exists('cekAdmin')) {
    function cekAdmin()
    {
        cekLoginUser();

        if (($_SESSION['role'] ?? '') !== 'admin') {
            http_response_code(403);

            include __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }
}

/*
|--------------------------------------------------------------------------
| PEMERIKSAAN PETUGAS
|--------------------------------------------------------------------------
| Fungsi ini memeriksa role petugas.
| Fungsi ini bukan pengganti pemeriksaan khusus untuk tiga akun
| yang berwenang melihat hasil dan status pemilih.
|--------------------------------------------------------------------------
*/

if (!function_exists('cekPetugas')) {
    function cekPetugas()
    {
        cekLoginUser();

        if (($_SESSION['role'] ?? '') !== 'petugas') {
            http_response_code(403);

            include __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }
}

/*
|--------------------------------------------------------------------------
| PEMERIKSAAN LOGIN SISWA
|--------------------------------------------------------------------------
*/

if (!function_exists('cekLoginSiswa')) {
    function cekLoginSiswa()
    {
        if (!isset($_SESSION['idsiswa'])) {
            redirect('index.php?halaman=loginsiswa');
        }
    }
}

/*
|--------------------------------------------------------------------------
| PEMERIKSAAN LOGIN GURU PEMILIH
|--------------------------------------------------------------------------
*/

if (!function_exists('cekLoginGuru')) {
    function cekLoginGuru()
    {
        if (!isset($_SESSION['idguru'])) {
            redirect('index.php?halaman=loginguru');
        }
    }
}

/*
|--------------------------------------------------------------------------
| PEMERIKSAAN LOGIN PEMILIH
|--------------------------------------------------------------------------
| Bisa digunakan oleh halaman yang menerima siswa maupun guru.
|--------------------------------------------------------------------------
*/

if (!function_exists('cekLoginPemilih')) {
    function cekLoginPemilih()
    {
        if (
            !isset($_SESSION['idsiswa']) &&
            !isset($_SESSION['idguru'])
        ) {
            redirect('index.php?halaman=loginpemilih');
        }
    }
}

/*
|--------------------------------------------------------------------------
| MENU AKTIF
|--------------------------------------------------------------------------
*/

if (!function_exists('menuAktif')) {
    function menuAktif($halaman, $daftarHalaman)
    {
        return in_array($halaman, $daftarHalaman, true)
            ? 'active'
            : '';
    }
}

/*
|--------------------------------------------------------------------------
| BADGE STATUS PEMILIH
|--------------------------------------------------------------------------
| Fungsi ini hanya menghasilkan label tampilan.
| Hak untuk melihat status tetap harus diperiksa secara terpisah.
|--------------------------------------------------------------------------
*/

if (!function_exists('badgeStatusPemilih')) {
    function badgeStatusPemilih($status)
    {
        $statusNormal = strtolower(trim((string) $status));

        if (in_array($statusNormal, ['sudah', 'aktif'], true)) {
            $kelas = 'success';
        } elseif (in_array($statusNormal, ['belum', 'nonaktif'], true)) {
            $kelas = 'warning';
        } else {
            $kelas = 'secondary';
        }

        return '<span class="badge badge-' . $kelas . '">'
            . aman(ucfirst($statusNormal))
            . '</span>';
    }
}

/*
|--------------------------------------------------------------------------
| HITUNG TOTAL DATA
|--------------------------------------------------------------------------
| Nama tabel dibatasi agar nama tabel tidak dapat diisi bebas
| melalui parameter dari pengguna.
|--------------------------------------------------------------------------
*/

if (!function_exists('totalData')) {
    function totalData($koneksi, $tabel)
    {
        $daftarTabel = [
            'user',
            'siswa',
            'guru',
            'kandidat',
            'kategori',
            'pemilihan',
            'detailpemilihan'
        ];

        if (!in_array($tabel, $daftarTabel, true)) {
            return 0;
        }

        $query = "SELECT COUNT(*) AS total FROM `$tabel`";
        $hasil = mysqli_query($koneksi, $query);

        if (!$hasil) {
            return 0;
        }

        $data = mysqli_fetch_assoc($hasil);

        return (int) ($data['total'] ?? 0);
    }
}

/*
|--------------------------------------------------------------------------
| GENERATE KODE SEDERHANA
|--------------------------------------------------------------------------
| Menghasilkan kode acak untuk kebutuhan non-kritis.
| Untuk ID utama, gunakan AUTO_INCREMENT pada database.
|--------------------------------------------------------------------------
*/

if (!function_exists('generateKode')) {
    function generateKode($awalan = 'EV')
    {
        return $awalan . date('YmdHis') .
            strtoupper(bin2hex(random_bytes(2)));
    }
}
