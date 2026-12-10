
<?php
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../../../proses/session.php';
}
?>

<style>
.login-guru-page,.login-guru-page *{box-sizing:border-box}
.login-guru-page{min-height:calc(100vh - 10px);padding:25px 15px;display:flex;flex-direction:column;align-items:center;justify-content:center;background:linear-gradient(120deg,#edf3fc,#fff 55%,#e8f0fc);font-family:Arial,Helvetica,sans-serif;color:#183b60}
.login-guru-card{width:100%;max-width:430px;background:#fff;border:1px solid #dce5f3;border-radius:16px;overflow:hidden;box-shadow:0 10px 28px rgba(15,40,85,.12)}
.login-guru-head{padding:32px 22px 30px;text-align:center;background:linear-gradient(115deg,#102f68,#1e4f91);color:#fff}
.login-guru-icon{width:76px;height:76px;margin:0 auto 22px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.13);border:1px solid rgba(255,255,255,.4);border-radius:23px;font-size:34px}
.login-guru-head h1{margin:0 0 12px;font-size:29px;line-height:1.3;font-weight:800;color:#fff}
.login-guru-head p{margin:0;font-size:14px;line-height:1.7;color:#e5edff}
.login-guru-body{padding:25px 27px 23px}
.login-guru-heading{margin:0 0 7px;font-size:19px;font-weight:700;color:#203e60}
.login-guru-desc{margin:0 0 22px;font-size:13px;line-height:1.7;color:#718096}
.login-guru-label{display:block;margin-bottom:8px;font-size:13px;font-weight:700;color:#203e60}
.login-guru-group{margin-bottom:19px}
.login-guru-input{display:block;width:100%;height:47px;padding:0 13px;border:1px solid #cbd8e8;border-radius:10px;background:#f7f9fb;color:#1e293b;font-size:14px;outline:none;transition:border-color .2s,box-shadow .2s}
.login-guru-input:focus{border-color:#1e4f91;box-shadow:0 0 0 3px rgba(30,79,145,.13);background:#fff}
.login-guru-submit{display:block;width:100%;height:49px;border:0;border-radius:10px;background:linear-gradient(110deg,#102f68,#2860a5);color:#fff;font-size:14px;font-weight:700;cursor:pointer;transition:filter .2s,transform .2s}
.login-guru-submit:hover{filter:brightness(1.08);transform:translateY(-1px)}
.login-guru-register-prompt{margin-top:20px;padding:13px 10px;border-radius:10px;background:#edf3fc;color:#526b91;font-size:12px;line-height:1.7;text-align:center}
.login-guru-register-prompt a{color:#204f91;font-weight:700;text-decoration:none}
.login-guru-register-prompt a:hover{color:#102f68;text-decoration:underline}
.login-guru-back{text-align:center;margin-top:15px;padding-top:15px;border-top:1px solid #edf2f7}
.login-guru-back a{font-size:12px;font-weight:600;color:#204f91;text-decoration:none}
.login-guru-back a:hover{text-decoration:underline}
.login-guru-note{margin-top:22px;padding:12px;border-radius:10px;background:#edf3fc;text-align:center;color:#526b91;font-size:11px;line-height:1.7}
.login-guru-footer{width:100%;max-width:430px;padding:16px 10px;text-align:center;color:#526c85;font-size:11px;line-height:1.8}
.login-guru-footer strong{color:#204f91}
.login-guru-alert{margin-bottom:18px;padding:10px 12px;border-radius:8px;background:#fff1f2;border:1px solid #fecdd3;color:#be123c;font-size:12px;line-height:1.6}
@media(max-width:480px){
.login-guru-page{padding:20px 12px}
.login-guru-card{max-width:370px}
.login-guru-head{padding:27px 18px 25px}
.login-guru-icon{width:65px;height:65px;font-size:29px;margin-bottom:18px;border-radius:20px}
.login-guru-head h1{font-size:25px}
.login-guru-head p{font-size:13px}
.login-guru-body{padding:22px 20px}
.login-guru-note{margin-top:18px}
}
</style>

<div class="login-guru-page">
    <main class="login-guru-card">

        <header class="login-guru-head">
            <div class="login-guru-icon">👨‍🏫</div>
            <h1>Login Guru</h1>
            <p>Gunakan NIP Anda untuk mengikuti pemilihan OSIS.</p>
        </header>

        <div class="login-guru-body">
            <h2 class="login-guru-heading">Bilik Pemilih Guru</h2>
            <p class="login-guru-desc">Masuk menggunakan NIP untuk memberikan suara.</p>

            <?php if (isset($_GET['pesan']) && $_GET['pesan'] !== ''): ?>
                <div class="login-guru-alert">
                    <?= htmlspecialchars($_GET['pesan'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form action="proses/prosesloginguru.php" method="POST">
                <div class="login-guru-group">
                    <label class="login-guru-label" for="nip">NIP Guru</label>
                    <input
                        type="text"
                        id="nip"
                        name="nip"
                        class="login-guru-input"
                        placeholder="Contoh: 19850101..."
                        autocomplete="username"
                        required
                    >
                </div>

                <button type="submit" class="login-guru-submit">
                    Masuk Bilik Suara →
                </button>
            </form>

            <div class="login-guru-register-prompt">
                Sudah memiliki akun atau belum?
                Kalau belum, ayo daftar sekarang.
                <br>
                <a href="index.php?halaman=registerguru">Daftar Guru →</a>
            </div>

            <div class="login-guru-back">
                <a href="index.php?halaman=home">← Kembali ke Beranda</a>
            </div>

            <div class="login-guru-note">
                Pastikan NIP Anda sesuai dengan data guru yang terdaftar.
            </div>
        </div>
    </main>

    <footer class="login-guru-footer">
        Copyright © <?= date('Y') ?> <strong>E-Voting OSIS Nurul</strong>
    </footer>
</div>
