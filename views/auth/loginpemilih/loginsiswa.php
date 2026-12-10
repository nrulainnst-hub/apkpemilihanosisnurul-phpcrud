
<?php
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}
?>

<style>
.login-siswa-page,.login-siswa-page *{box-sizing:border-box}
.login-siswa-page{min-height:calc(100vh - 10px);padding:25px 15px;display:flex;flex-direction:column;align-items:center;justify-content:center;background:linear-gradient(120deg,#f1faff,#fff 55%,#effcff);font-family:Arial,Helvetica,sans-serif;color:#183b60}
.login-siswa-card{width:100%;max-width:430px;background:#fff;border:1px solid #dceefa;border-radius:16px;overflow:hidden;box-shadow:0 10px 28px rgba(2,132,199,.10)}
.login-siswa-head{padding:32px 22px 30px;text-align:center;background:linear-gradient(115deg,#078dc8,#08b8ce);color:#fff}
.login-siswa-icon{width:76px;height:76px;margin:0 auto 22px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.4);border-radius:23px;font-size:34px}
.login-siswa-head h1{margin:0 0 12px;font-size:29px;line-height:1.3;font-weight:800;color:#fff}
.login-siswa-head p{margin:0;font-size:14px;line-height:1.7;color:#eafaff}
.login-siswa-body{padding:25px 27px 23px}
.login-siswa-heading{margin:0 0 7px;font-size:19px;font-weight:700;color:#203e60}
.login-siswa-desc{margin:0 0 22px;font-size:13px;line-height:1.7;color:#718096}
.login-siswa-label{display:block;margin-bottom:8px;font-size:13px;font-weight:700;color:#203e60}
.login-siswa-group{margin-bottom:19px}
.login-siswa-input{display:block;width:100%;height:47px;padding:0 13px;border:1px solid #cbd8e8;border-radius:10px;background:#f7f9fb;color:#1e293b;font-size:14px;outline:none;transition:border-color .2s,box-shadow .2s}
.login-siswa-input:focus{border-color:#079fce;box-shadow:0 0 0 3px rgba(8,164,207,.12);background:#fff}
.login-siswa-submit{display:block;width:100%;height:49px;border:0;border-radius:10px;background:linear-gradient(110deg,#078dcc,#08b8ce);color:#fff;font-size:14px;font-weight:700;cursor:pointer;transition:filter .2s,transform .2s}
.login-siswa-submit:hover{filter:brightness(1.05);transform:translateY(-1px)}
.login-siswa-links{display:flex;justify-content:center;align-items:center;flex-wrap:wrap;gap:10px 20px;margin-top:20px}
.login-siswa-links a,.login-siswa-back a{font-size:12px;font-weight:600;color:#078fc4;text-decoration:none}
.login-siswa-links a:hover,.login-siswa-back a:hover{text-decoration:underline}
.login-siswa-back{text-align:center;margin-top:15px;padding-top:15px;border-top:1px solid #edf2f7}
.login-siswa-note{margin-top:22px;padding:12px;border-radius:10px;background:#eff8ff;text-align:center;color:#587695;font-size:11px;line-height:1.7}
.login-siswa-footer{width:100%;max-width:430px;padding:16px 10px;text-align:center;color:#526c85;font-size:11px;line-height:1.8}
.login-siswa-footer strong{color:#078fc4}
.login-siswa-alert{margin-bottom:18px;padding:10px 12px;border-radius:8px;background:#fff1f2;border:1px solid #fecdd3;color:#be123c;font-size:12px;line-height:1.6}
@media(max-width:480px){
.login-siswa-page{padding:20px 12px}
.login-siswa-card{max-width:370px}
.login-siswa-head{padding:27px 18px 25px}
.login-siswa-icon{width:65px;height:65px;font-size:29px;margin-bottom:18px;border-radius:20px}
.login-siswa-head h1{font-size:25px}
.login-siswa-head p{font-size:13px}
.login-siswa-body{padding:22px 20px}
.login-siswa-note{margin-top:18px}
}
</style>

<div class="login-siswa-page">
    <main class="login-siswa-card">

        <header class="login-siswa-head">
            <div class="login-siswa-icon">🎓</div>
            <h1>Login Siswa</h1>
            <p>Gunakan NISN anda untuk melanjutkan login.</p>
        </header>

        <div class="login-siswa-body">
            <h2 class="login-siswa-heading">Bilik Pemilih Siswa</h2>
            <p class="login-siswa-desc">Masuk menggunakan NISN untuk memberikan suara anda.</p>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] !== ''): ?>
                <div class="login-siswa-alert">
                    <?= htmlspecialchars($_GET['pesan'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form action="proses/prosesloginsiswa.php" method="POST">
                <div class="login-siswa-group">
                    <label class="login-siswa-label" for="nisn">NISN Siswa</label>
                    <input
                        type="text"
                        id="nisn"
                        name="nisn"
                        class="login-siswa-input"
                        placeholder="Contoh: 0012345678"
                        inputmode="numeric"
                        autocomplete="username"
                        required
                    >
                </div>

                <button type="submit" class="login-siswa-submit">
                    Masuk Bilik Suara →
                </button>
            </form>

            <div class="login-siswa-links">
                <a href="index.php?halaman=loginguru">Login Guru</a>
                <a href="index.php?halaman=registersiswa">Daftar Siswa</a>
            </div>

            <div class="login-siswa-back">
                <a href="index.php?halaman=home">← Kembali ke Beranda</a>
            </div>

            <div class="login-siswa-note">
                Pastikan NISN Anda sesuai dengan data siswa yang terdaftar.
            </div>
        </div>
    </main>

    <footer class="login-siswa-footer">
        Copyright © <?= date('Y') ?> <strong>E-Voting OSIS Nurul</strong>
    </footer>
</div>
