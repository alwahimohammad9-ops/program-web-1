
<?php
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$error = $error ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login EDUMANAGE</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;min-height:100vh;font-family:Arial,sans-serif;
    background:linear-gradient(135deg,#102644,#1d4ed8 65%,#12b8a6);
    display:flex;align-items:center;justify-content:center;padding:20px;
}
.wrapper{
    width:100%;max-width:980px;background:white;border-radius:25px;
    overflow:hidden;display:grid;grid-template-columns:1.05fr .95fr;
    box-shadow:0 25px 70px #07172b66;
}
.visual{
    padding:55px 42px;background:linear-gradient(145deg,#142d50,#2563eb);
    color:white;display:flex;flex-direction:column;justify-content:space-between;
    min-height:570px;
}
.logo{font-size:29px;font-weight:900;letter-spacing:1px}
.logo span{color:#5eead4}
.visual h1{font-size:35px;line-height:1.2;margin:35px 0 15px}
.visual p{color:#dbeafe;line-height:1.8}
.visual-art{font-size:85px;text-align:center;margin:25px 0}
.visual-foot{font-size:12px;color:#bfdbfe}
.login-panel{padding:48px 42px;display:flex;flex-direction:column;justify-content:center}
.login-panel h2{font-size:27px;margin:0 0 8px;color:#142d50}
.subtitle{color:#64748b;margin:0 0 28px;line-height:1.6}
.roles{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:23px}
.role{
    border:1px solid #dbe4f0;border-radius:11px;padding:13px 5px;
    background:#f8fafc;text-align:center;cursor:pointer;color:#475569;
    font-size:13px;font-weight:bold;
}
.role input{display:none}
.role:has(input:checked){
    background:#eff6ff;border:2px solid #3478f6;color:#1d4ed8;
    padding:12px 4px;
}
.group{margin-bottom:18px}
label{display:block;font-weight:bold;font-size:13px;margin-bottom:8px;color:#334155}
input[type=text],input[type=password]{
    width:100%;padding:14px;border:1px solid #d5dfed;
    border-radius:10px;font-size:14px;outline:none;
}
input:focus{border-color:#3478f6;box-shadow:0 0 0 3px #3478f61c}
button{
    width:100%;padding:15px;border:0;border-radius:10px;
    background:linear-gradient(100deg,#2563eb,#12b8a6);
    color:white;font-size:15px;font-weight:bold;cursor:pointer;
}
button:hover{opacity:.92}
.error{
    background:#fee2e2;color:#991b1b;padding:13px;
    border-radius:9px;margin-bottom:18px;font-size:13px;
}
.register-box{
    margin-top:22px;padding:17px;text-align:center;
    background:#f1f5f9;border-radius:12px;
    color:#475569;font-size:13px;line-height:1.7;
}
.register-link{
    display:block;margin-top:9px;padding:12px;
    background:#e0f2fe;color:#075985;
    border:1px solid #bae6fd;border-radius:9px;
    font-weight:bold;text-decoration:none;
}
.register-link:hover{background:#bae6fd}
.note{font-size:12px;color:#94a3b8;text-align:center;margin-top:22px}
@media(max-width:700px){
    .wrapper{grid-template-columns:1fr;max-width:430px}
    .visual{min-height:auto;padding:25px 28px}
    .visual h1{font-size:25px;margin:20px 0 8px}
    .visual-art{font-size:55px;margin:10px}
    .visual-foot{display:none}
    .login-panel{padding:30px 25px}
}
</style>
</head>

<body>
<div class="wrapper">

    <section class="visual">
        <div>
            <div class="logo">EDU<span>MANAGE</span></div>
            <h1>Satu Platform,<br>Semua Kebutuhan Pendidikan.</h1>
            <p>Kelola aktivitas pendidikan, akademik, dan administrasi dalam satu sistem yang terintegrasi.</p>
        </div>

        <div class="visual-art">🎓 📚 🏫</div>

        <div class="visual-foot">
            Integrated Education Management System
        </div>
    </section>

    <section class="login-panel">
        <h2>Selamat Datang!</h2>
        <p class="subtitle">Silakan masuk menggunakan akun EDUMANAGE Anda.</p>

        <?php if ($error !== ''): ?>
            <div class="error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=login/authenticate"
              method="POST">

            <label>Pilih jenis akun</label>

            <div class="roles">
                <label class="role">
                    <input type="radio" name="login_role" value="admin" checked>
                    <div>🛡️</div>
                    Admin
                </label>

                <label class="role">
                    <input type="radio" name="login_role" value="teacher">
                    <div>👩‍🏫</div>
                    Guru
                </label>

                <label class="role">
                    <input type="radio" name="login_role" value="lecturer">
                    <div>🎓</div>
                    Dosen
                </label>
            </div>

            <div class="group">
                <label>Username</label>
                <input type="text" name="username"
                       placeholder="Masukkan username" required
                       autocomplete="username">
            </div>

            <div class="group">
                <label>Password</label>
                <input type="password" name="password"
                       placeholder="Masukkan password" required
                       autocomplete="current-password">
            </div>

            <button type="submit">Masuk ke EDUMANAGE →</button>
        </form>

        <div class="register-box">
            Belum memiliki akun Guru?

            <a class="register-link"
               href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/index.php?route=register">
                Daftar Akun Guru Sekarang
            </a>
        </div>

        <div class="note">
            &copy; <?= date('Y') ?> EDUMANAGE · Integrated Education Platform
        </div>
    </section>

</div>
</body>
</html>
