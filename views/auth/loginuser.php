
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['iduser'])) {
    $tujuan = ($_SESSION['role'] ?? '') === 'admin' ? 'dashboardadmin' : 'dashboardpetugas';
    header('Location: index.php?halaman=' . $tujuan);
    exit;
}

$pesan = $_GET['pesan'] ?? '';
?>

<style>
.login-user-page,.login-user-page *{box-sizing:border-box}
.login-user-page{width:100%;min-height:calc(100vh - 70px);padding:42px 18px;background:linear-gradient(135deg,#eff8ff 0%,#fff 52%,#ecfeff 100%);font-family:Arial,Helvetica,sans-serif;display:flex;align-items:center;justify-content:center}
.login-user-card{width:100%;max-width:420px;background:#fff;border:1px solid #dceef9;border-radius:18px;overflow:hidden;box-shadow:0 18px 48px rgba(2,132,199,.12)}
.login-user-top{position:relative;padding:28px 25px 25px;text-align:center;background:linear-gradient(125deg,#0284c7 0%,#089fce 55%,#06b6d4 100%);color:#fff}
.login-user-top:after{content:"";position:absolute;width:160px;height:160px;border:1px solid rgba(255,255,255,.12);border-radius:50%;right:-75px;top:-85px;pointer-events:none}
.login-user-icon{width:58px;height:58px;margin:0 auto 15px;border:1px solid rgba(255,255,255,.4);border-radius:17px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:27px}
.login-user-top h2{margin:0 0 9px;color:#fff;font-size:24px;font-weight:700;font-style:italic;line-height:1.3;letter-spacing:-.4px}
.login-user-top p{margin:0;color:#e8faff;font-size:13px;line-height:1.7}
.login-user-body{padding:27px 28px 23px}
.login-user-alert{margin:0 0 18px;padding:11px 13px;border-radius:9px;font-size:12px;line-height:1.6}
.login-user-alert.error{background:#fff1f2;border:1px solid #fecdd3;color:#be123c}
.login-user-alert.success{background:#ecfdf5;border:1px solid #a7f3d0;color:#047857}
.login-user-field{margin-bottom:18px}
.login-user-label{display:block;margin:0 0 8px;color:#334155;font-size:13px;font-weight:700}
.login-user-input-wrap{position:relative}
.login-user-input{display:block;width:100%;height:48px;padding:0 14px;border:1px solid #d4e0eb;border-radius:10px;background:#f9fbfd;color:#0f172a;font-family:inherit;font-size:14px;outline:none;transition:border-color .2s,box-shadow .2s,background .2s}
.login-user-input::placeholder{color:#94a3b8}
.login-user-input:focus{border-color:#0ea5e9;background:#fff;box-shadow:0 0 0 3px rgba(14,165,233,.13)}
.password-wrapper .login-user-input{padding-right:48px}
.toggle-password{position:absolute;top:50%;right:7px;transform:translateY(-50%);width:34px;height:34px;border:0;border-radius:8px;background:transparent;color:#0284c7;font-size:17px;display:flex;align-items:center;justify-content:center;cursor:pointer}
.toggle-password:hover{background:#e0f2fe}
.toggle-password:focus-visible{outline:2px solid #0284c7;outline-offset:2px}
.login-user-submit{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;min-height:48px;margin-top:5px;padding:12px 16px;border:0;border-radius:10px;background:linear-gradient(100deg,#0284c7,#06b6d4);color:#fff;font-family:inherit;font-size:14px;font-weight:700;cursor:pointer;box-shadow:0 5px 12px rgba(2,132,199,.13);transition:filter .2s,transform .2s,box-shadow .2s}
.login-user-submit:hover{filter:brightness(.96);transform:translateY(-1px);box-shadow:0 8px 17px rgba(2,132,199,.18)}
.login-user-submit:focus-visible{outline:3px solid #7dd3fc;outline-offset:3px}
.login-user-note{margin:18px 0 0;padding:11px 12px;border:1px solid #e0f2fe;border-radius:9px;background:#f3faff;color:#526579;font-size:11px;text-align:center;line-height:1.7}
.login-user-back{display:flex;align-items:center;justify-content:center;gap:7px;margin-top:19px;color:#0284c7;font-size:13px;font-weight:700;text-decoration:none;transition:color .2s}
.login-user-back:hover{color:#0369a1;text-decoration:underline}
.login-user-footer{margin-top:17px;color:#94a3b8;font-size:10px;text-align:center;line-height:1.6}
@media(min-height:850px){.login-user-page{padding-top:55px;padding-bottom:55px}}
@media(max-width:480px){.login-user-page{min-height:calc(100vh - 50px);padding:25px 13px}.login-user-card{max-width:390px;border-radius:15px}.login-user-top{padding:24px 17px 22px}.login-user-top h2{font-size:22px}.login-user-icon{width:54px;height:54px}.login-user-body{padding:23px 19px 21px}}
@media(prefers-reduced-motion:reduce){.login-user-input,.login-user-submit,.login-user-back{transition:none}}
</style>

<section class="login-user-page">
    <div class="login-user-card">
        <header class="login-user-top">
            <div class="login-user-icon" aria-hidden="true">🔐</div>
            <h2>login admin / petugas</h2>
            <p>masuk ke panel pengelolaan e-voting osis nurul</p>
        </header>

        <div class="login-user-body">
            <?php if ($pesan === 'gagal'): ?>
                <div class="login-user-alert error" role="alert">
                    username atau password salah. silakan periksa kembali.
                </div>
            <?php elseif ($pesan === 'kosong'): ?>
                <div class="login-user-alert error" role="alert">
                    username dan password wajib diisi.
                </div>
            <?php elseif ($pesan === 'akses'): ?>
                <div class="login-user-alert error" role="alert">
                    akun kamu tidak memiliki hak akses untuk masuk.
                </div>
            <?php elseif ($pesan === 'logout'): ?>
                <div class="login-user-alert success" role="status">
                    kamu berhasil keluar dari sistem.
                </div>
            <?php elseif ($pesan === 'sesi'): ?>
                <div class="login-user-alert error" role="alert">
                    sesi login berakhir. silakan login kembali.
                </div>
            <?php elseif ($pesan === 'error'): ?>
                <div class="login-user-alert error" role="alert">
                    terjadi kesalahan pada sistem. silakan coba kembali.
                </div>
            <?php endif; ?>

            <form action="proses/prosesloginuser.php" method="POST">
                <div class="login-user-field">
                    <label for="username" class="login-user-label">username</label>
                    <div class="login-user-input-wrap">
                        <input type="text" id="username" name="username" class="login-user-input" placeholder="masukkan username" maxlength="50" autocomplete="username" required autofocus>
                    </div>
                </div>

                <div class="login-user-field">
                    <label for="password" class="login-user-label">password</label>
                    <div class="login-user-input-wrap password-wrapper">
                        <input type="password" id="password" name="password" class="login-user-input" placeholder="masukkan password" autocomplete="current-password" required>
                        <button type="button" id="togglePassword" class="toggle-password" aria-label="lihat password" aria-pressed="false" title="lihat password">👁</button>
                    </div>
                </div>

                <button type="submit" class="login-user-submit">
                    <span>masuk ke sistem</span><span aria-hidden="true">→</span>
                </button>
            </form>

            <div class="login-user-note">
                halaman khusus akun administrator dan petugas yang terdaftar.
            </div>

            <a href="index.php?halaman=home" class="login-user-back">
                <span aria-hidden="true">←</span><span>kembali ke beranda</span>
            </a>

            <div class="login-user-footer">
                e-voting osis nurul · sistem informasi pemilihan osis
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const inputPassword = document.getElementById('password');
    const tombolPassword = document.getElementById('togglePassword');

    if (!inputPassword || !tombolPassword) return;

    tombolPassword.addEventListener('click', function () {
        const tampilkan = inputPassword.type === 'password';
        inputPassword.type = tampilkan ? 'text' : 'password';
        tombolPassword.textContent = tampilkan ? '🙈' : '👁';
        tombolPassword.setAttribute('aria-label', tampilkan ? 'sembunyikan password' : 'lihat password');
        tombolPassword.setAttribute('title', tampilkan ? 'sembunyikan password' : 'lihat password');
        tombolPassword.setAttribute('aria-pressed', String(tampilkan));
    });
})();
</script>
