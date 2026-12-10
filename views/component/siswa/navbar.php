<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$namaUser = $_SESSION['namapelanggan'] ?? 'Siswa';
?>
<nav class="navbar navbar-expand-lg navbar-dark py-3" style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);">
    <div class="container">
        <!-- Logo Kiri -->
        <a class="navbar-brand fw-normal fst-italic fs-4" style="font-family: 'Playfair Display', serif;" href="index.php?halaman=dashboardpemilih">
            osis nurul <span class="fs-6 not-italic fw-light font-monospace">• e-voting</span>
        </a>

        <!-- Status Siswa & Tombol Logout Keluar -->
        <div class="d-flex align-items-center gap-3 ms-auto">
            <span class="text-white small">halo, <strong><?= htmlspecialchars($namaUser); ?></strong> (siswa)</span>
            <a href="proses/proseslogout.php" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?');" class="btn btn-outline-light rounded-pill px-4 py-1 small" style="border-color: rgba(255,255,255,0.8);">Logout</a>
        </div>
    </div>
</nav>