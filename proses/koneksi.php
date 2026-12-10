
<?php
/*
|--------------------------------------------------------------------------
| KONEKSI DATABASE E-VOTING OSIS NURUL
|--------------------------------------------------------------------------
*/

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'pemilihanosisnurul';

/*
|--------------------------------------------------------------------------
| HUBUNGKAN KE DATABASE
|--------------------------------------------------------------------------
*/

$koneksi = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

/*
|--------------------------------------------------------------------------
| PERIKSA KONEKSI
|--------------------------------------------------------------------------
*/

if (!$koneksi) {
    error_log('Koneksi database gagal: ' . mysqli_connect_error());

    die(
        'Koneksi database gagal. ' .
        'Periksa konfigurasi di proses/koneksi.php.'
    );
}

/*
|--------------------------------------------------------------------------
| SET KARAKTER DATABASE
|--------------------------------------------------------------------------
*/

if (!mysqli_set_charset($koneksi, 'utf8mb4')) {
    error_log('Gagal mengatur charset database: ' . mysqli_error($koneksi));

    die('Pengaturan karakter database gagal.');
}
