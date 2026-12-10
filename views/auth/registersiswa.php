
<?php
$pesan = $_GET['pesan'] ?? '';
?>

<style>
.register-page,.register-page *{box-sizing:border-box}
.register-page{min-height:620px;padding:50px 18px 60px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#f0f9ff,#fff 55%,#ecfeff);font-family:Arial,Helvetica,sans-serif}
.register-container{width:100%;max-width:470px;margin:0 auto}
.register-card{overflow:hidden;background:#fff;border:1px solid #e0f2fe;border-radius:22px;box-shadow:0 18px 50px rgba(2,132,199,.12)}
.register-header{padding:30px 25px 27px;text-align:center;color:#fff;background:linear-gradient(135deg,#0284c7,#06b6d4)}
.register-icon{display:flex;align-items:center;justify-content:center;width:70px;height:70px;margin:0 auto 15px;border:1px solid rgba(255,255,255,.45);border-radius:20px;background:rgba(255,255,255,.18);font-size:32px}
.register-header h2{margin:0 0 9px;color:#fff;font-size:25px;font-weight:800}
.register-header p{margin:0;color:#e0f2fe;font-size:13px;line-height:1.7}
.register-body{padding:30px}
.register-alert{padding:12px 14px;margin-bottom:20px;border-radius:10px;font-size:13px;line-height:1.6}
.register-alert.error{color:#b91c1c;background:#fef2f2;border:1px solid #fecaca}
.register-alert.success{color:#047857;background:#ecfdf5;border:1px solid #a7f3d0}
.register-field{margin-bottom:20px}
.register-label{display:block;margin-bottom:8px;color:#334155;font-size:13px;font-weight:700}
.register-input{display:block;width:100%;height:47px;padding:0 14px;border:1px solid #cbd5e1;border-radius:10px;outline:none;background:#f8fafc;color:#0f172a;font-family:Arial,Helvetica,sans-serif;font-size:14px;transition:border-color .2s,box-shadow .2s,background .2s}
.register-input:focus{border-color:#0284c7;background:#fff;box-shadow:0 0 0 3px rgba(2,132,199,.12)}
select.register-input{appearance:auto;-webkit-appearance:menulist;cursor:pointer;padding:0 12px}
.register-submit{display:block;width:100%;min-height:48px;margin-top:8px;padding:13px 16px;border:0;border-radius:11px;background:linear-gradient(90deg,#0284c7,#06b6d4);color:#fff;font-size:14px;font-weight:700;cursor:pointer;transition:filter .2s,transform .2s}
.register-submit:hover{filter:brightness(.95);transform:translateY(-1px)}
.register-submit:focus-visible{outline:3px solid #7dd3fc;outline-offset:3px}
.register-divider{height:1px;margin:25px 0 20px;background:#e2e8f0}
.register-links{display:flex;flex-direction:column;align-items:center;gap:15px}
.register-link{color:#0284c7;font-size:13px;font-weight:600;text-align:center;text-decoration:none}
.register-link:hover{color:#0369a1;text-decoration:underline}
.register-note{margin-top:23px;padding:12px;border-radius:10px;background:#f0f9ff;color:#64748b;font-size:12px;line-height:1.7;text-align:center}
@media(max-width:480px){.register-page{min-height:auto;padding:32px 14px 40px}.register-header{padding:25px 18px}.register-body{padding:23px 20px}.register-header h2{font-size:22px}}
</style>

<section class="register-page">
    <div class="register-container">
        <div class="register-card">

            <div class="register-header">
                <div class="register-icon">🎓</div>
                <h2>Registrasi Siswa</h2>
                <p>Daftarkan identitasmu untuk mengikuti pemilihan OSIS.</p>
            </div>

            <div class="register-body">

                <?php if ($pesan === 'gagal'): ?>
                    <div class="register-alert error">
                        Registrasi gagal. Periksa kembali data yang kamu masukkan.
                    </div>
                <?php elseif ($pesan === 'duplikat'): ?>
                    <div class="register-alert error">
                        NISN sudah terdaftar. Silakan login menggunakan akunmu.
                    </div>
                <?php elseif ($pesan === 'berhasil'): ?>
                    <div class="register-alert success">
                        Registrasi berhasil. Silakan login sebagai siswa.
                    </div>
                <?php elseif ($pesan === 'kosong'): ?>
                    <div class="register-alert error">
                        Semua kolom wajib diisi.
                    </div>
                <?php endif; ?>

                <form action="proses/prosesregistersiswa.php" method="POST">

                    <div class="register-field">
                        <label for="namasiswa" class="register-label">
                            Nama lengkap siswa
                        </label>
                        <input type="text" id="namasiswa" name="namasiswa" class="register-input" placeholder="Masukkan nama lengkap" maxlength="100" autocomplete="name" required>
                    </div>

                    <div class="register-field">
                        <label for="nisn" class="register-label">
                            NISN
                        </label>
                        <input type="text" id="nisn" name="nisn" class="register-input" placeholder="Masukkan NISN" inputmode="numeric" maxlength="20" autocomplete="off" required>
                    </div>

                    <div class="register-field">
                        <label for="kelas" class="register-label">
                            Pilih Jurusan
                        </label>

                        <select id="kelas" name="kelas" class="register-input" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="APAT">APAT</option>
                            <option value="ATPH">ATPH</option>
                            <option value="ATU">ATU</option>
                            <option value="APHP">APHP</option>
                            <option value="RPL">RPL1</option>
                            <option value="RPL">RPL2</option>
                            <option value="DKV">DKV</option>
                            <option value="APT">APT</option>
                        </select>
                    </div>

                    <button type="submit" class="register-submit">
                        Daftar Sekarang &rarr;
                    </button>
                </form>

                <div class="register-note">
                    Pastikan nama, NISN, dan pilihan jurusan sesuai dengan data sekolah.
                </div>

                <div class="register-divider"></div>

                <div class="register-links">
                    <a href="index.php?halaman=loginsiswa" class="register-link">
                        Sudah punya akun? Login Siswa &rarr;
                    </a>

                    <a href="index.php?halaman=home" class="register-link">
                        &larr; Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>
