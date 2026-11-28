
<?php
$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
$errorList = $errors ?? [];
$data = $data ?? [];
$success = $success ?? '';
$csrfToken = $csrfToken ?? '';

function registerEscape($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#17365d">
<title>Registrasi Guru - EDUMANAGE</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;padding:25px;min-height:100vh;
    font-family:Arial,sans-serif;
    background:linear-gradient(135deg,#102644,#2563eb 65%,#12b8a6);
}
.container{
    width:100%;max-width:760px;margin:20px auto;
    background:white;border-radius:20px;padding:35px;
    box-shadow:0 20px 60px #07172b55;
}
.logo{
    text-align:center;font-size:27px;font-weight:900;
    color:#17365d;margin-bottom:8px;
}
.logo span{color:#0d9488}
.subtitle{
    text-align:center;color:#64748b;
    font-size:14px;margin-bottom:28px;line-height:1.6;
}
h2{color:#17365d;font-size:21px;margin-bottom:22px}
.form-grid{
    display:grid;grid-template-columns:1fr 1fr;gap:17px;
}
.group{margin-bottom:3px}
label{
    display:block;font-size:13px;font-weight:bold;
    color:#334155;margin-bottom:8px;
}
input,select{
    width:100%;padding:13px;border:1px solid #d5dfed;
    border-radius:9px;font-size:14px;background:white;
}
input:focus,select:focus{
    outline:none;border-color:#2563eb;
    box-shadow:0 0 0 3px #2563eb20;
}
.full{grid-column:1/-1}
button{
    width:100%;padding:15px;border:0;border-radius:10px;
    background:linear-gradient(100deg,#2563eb,#0d9488);
    color:white;font-weight:bold;font-size:15px;
    cursor:pointer;margin-top:22px;
}
button:hover{opacity:.93}
.error{
    background:#fee2e2;color:#991b1b;
    padding:13px;border-radius:9px;margin-bottom:20px;
    font-size:13px;line-height:1.6;
}
.success{
    background:#dcfce7;color:#166534;
    padding:16px;border-radius:10px;
    margin-bottom:22px;line-height:1.7;font-size:14px;
}
.info{
    background:#eff6ff;color:#1e40af;
    padding:14px;border-radius:9px;
    font-size:13px;line-height:1.6;margin-top:20px;
}
.footer{
    text-align:center;margin-top:22px;
    font-size:13px;color:#64748b;
}
.footer a{color:#2563eb;text-decoration:none;font-weight:bold}
@media(max-width:600px){
    body{padding:12px}
    .container{padding:23px 18px;margin:10px auto}
    .form-grid{grid-template-columns:1fr}
    .full{grid-column:auto}
}
</style>
</head>

<body>

<div class="container">

    <div class="logo">EDU<span>MANAGE</span></div>

    <p class="subtitle">
        Registrasi Akun Guru<br>
        Bergabung dengan sistem manajemen pendidikan EDUMANAGE.
    </p>

    <h2>Formulir Pendaftaran Guru</h2>

    <?php if (!empty($success)): ?>
        <div class="success">
            <strong>Pendaftaran berhasil!</strong><br>
            <?= registerEscape($success) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errorList)): ?>
        <div class="error">
            <strong>Periksa kembali data pendaftaran:</strong>
            <ul style="padding-left:20px;margin-bottom:0">
                <?php foreach ($errorList as $error): ?>
                    <li><?= registerEscape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (empty($success)): ?>

    <form method="POST"
          action="<?= registerEscape($baseUrl) ?>/index.php?route=register/store">

        <input type="hidden" name="csrf_token"
               value="<?= registerEscape($csrfToken) ?>">

        <div class="form-grid">

            <div class="group full">
                <label>Kode Sekolah *</label>
                <input type="text" name="institution_code"
                       placeholder="Masukkan kode sekolah"
                       value="<?= registerEscape($data['institution_code'] ?? '') ?>"
                       maxlength="30" required>
            </div>

            <div class="group">
                <label>NIP / NUPTK *</label>
                <input type="text" name="employee_number"
                       placeholder="Masukkan NIP/NUPTK"
                       value="<?= registerEscape($data['employee_number'] ?? '') ?>"
                       maxlength="30" required>
            </div>

            <div class="group">
                <label>Nama Lengkap *</label>
                <input type="text" name="name"
                       placeholder="Nama lengkap"
                       value="<?= registerEscape($data['name'] ?? '') ?>"
                       maxlength="100" required>
            </div>

            <div class="group">
                <label>Jenis Kelamin *</label>
                <select name="gender" required>
                    <option value="">Pilih jenis kelamin</option>
                    <option value="L" <?= ($data['gender'] ?? '') === 'L' ? 'selected' : '' ?>>
                        Laki-laki
                    </option>
                    <option value="P" <?= ($data['gender'] ?? '') === 'P' ? 'selected' : '' ?>>
                        Perempuan
                    </option>
                </select>
            </div>

            <div class="group">
                <label>Nomor HP</label>
                <input type="text" name="phone"
                       placeholder="08xxxxxxxxxx"
                       value="<?= registerEscape($data['phone'] ?? '') ?>"
                       maxlength="20">
            </div>

            <div class="group">
                <label>Email</label>
                <input type="email" name="email"
                       placeholder="nama@email.com"
                       value="<?= registerEscape($data['email'] ?? '') ?>"
                       maxlength="100">
            </div>

            <div class="group">
                <label>Jabatan *</label>
                <input type="text" name="position"
                       placeholder="Contoh: Guru Matematika"
                       value="<?= registerEscape($data['position'] ?? '') ?>"
                       maxlength="100" required>
            </div>

            <div class="group">
                <label>Username *</label>
                <input type="text" name="username"
                       placeholder="Buat username"
                       value="<?= registerEscape($data['username'] ?? '') ?>"
                       minlength="4" maxlength="50"
                       autocomplete="username" required>
            </div>

            <div class="group">
                <label>Password *</label>
                <input type="password" name="password"
                       placeholder="Minimal 8 karakter"
                       minlength="8"
                       autocomplete="new-password" required>
            </div>

            <div class="group">
                <label>Konfirmasi Password *</label>
                <input type="password" name="password_confirmation"
                       placeholder="Ulangi password"
                       minlength="8"
                       autocomplete="new-password" required>
            </div>

        </div>

        <div class="info">
            <strong>Informasi pendaftaran:</strong><br>
            Setelah mendaftar, akun akan berstatus menunggu persetujuan Admin Sekolah. Anda belum dapat login sebelum akun disetujui.
        </div>

        <button type="submit">Daftar Akun Guru</button>

    </form>

    <?php endif; ?>

    <div class="footer">
        Sudah memiliki akun?
        <a href="<?= registerEscape($baseUrl) ?>/index.php?route=login">
            Login di sini
        </a>
        <br><br>
        &copy; <?= date('Y') ?> EDUMANAGE
    </div>

</div>

</body>
</html>
